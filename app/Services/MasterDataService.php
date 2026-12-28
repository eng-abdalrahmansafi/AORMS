<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\Gate;
use App\Models\MasterModel;
use App\Models\Runway;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterDataService
{
    /** النوع => [الصنف، العنوان، أعمدة البحث] */
    public const TYPES = [
        'airlines' => [Airline::class, 'شركة طيران', ['name', 'code']],
        'aircraft' => [Aircraft::class, 'طائرة', ['registration_number', 'model']],
        'gates'    => [Gate::class, 'بوابة', ['code', 'terminal']],
        'runways'  => [Runway::class, 'مدرج', ['code']],
    ];

    public function __construct(private readonly AuditService $audit)
    {
    }

    /** @param class-string<MasterModel> $class */
    public function create(string $class, array $data): MasterModel
    {
        return DB::transaction(function () use ($class, $data) {
            $this->lockAirline($class, $data);
            $model = $class::create($data);
            $this->record($model, 'created', [], $data);

            return $model;
        });
    }

    /** يُرجع false إن لم يتغير شيء. */
    public function update(MasterModel $model, array $data): bool
    {
        $model->fill($data);
        $dirty = $model->getDirty();

        if ($dirty === []) {
            return false;
        }

        $old = Arr::only($model->getOriginal(), array_keys($dirty));

        DB::transaction(function () use ($model, $data, $old, $dirty) {
            $this->lockAirline($model::class, $data);
            $model->save();
            $this->record($model, 'updated', $old, $dirty);
        });

        return true;
    }

    public function delete(MasterModel $model): void
    {
        DB::transaction(function () use ($model) {
            $model = $model::query()->lockForUpdate()->findOrFail($model->getKey());

            // BR-19
            if ($model instanceof Airline && $model->aircraft()->exists()) {
                throw new BusinessRuleException('لا يمكن حذف شركة طيران لها طائرات غير محذوفة.');
            }

            $old = Arr::only($model->getAttributes(), $model->getFillable());
            $model->delete();
            $this->record($model, 'deleted', $old);
        });
    }

    public function restore(string $type, int $id): void
    {
        [$class] = self::TYPES[$type];

        DB::transaction(function () use ($class, $id) {
            $model = $class::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $column = $class::UNIQUE;

            // BR-22
            if ($class::where($column, $model->{$column})->exists()) {
                throw new BusinessRuleException("تعذر الاسترجاع: القيمة {$model->{$column}} مستخدمة في سجل آخر غير محذوف.");
            }

            // BR-23
            if ($model instanceof Aircraft && ! Airline::whereKey($model->airline_id)->lockForUpdate()->first()) {
                throw new BusinessRuleException('تعذر الاسترجاع: استرجع شركة الطيران المالكة أولاً.');
            }

            $model->timestamps = false;   // BR-24: لا يتغير إلا deleted_at
            $model->restore();
            $this->record($model, 'restored');
        });
    }

    public function listDeleted(?string $type, ?string $term): Collection
    {
        return collect(self::TYPES)
            ->when($type, fn ($types) => $types->only($type))
            ->flatMap(function (array $config, string $key) use ($term) {
                [$class, $label, $columns] = $config;

                return $class::onlyTrashed()
                    ->when($term, fn ($q) => $q->where(function ($w) use ($columns, $term) {
                        foreach ($columns as $column) {
                            $w->orWhereLike($column, "%{$term}%");
                        }
                    }))
                    ->get()
                    ->map(fn ($m) => [
                        'type'       => $key,
                        'label'      => $label,
                        'id'         => $m->getKey(),
                        'title'      => $m->{$class::UNIQUE},
                        'deleted_at' => $m->deleted_at,
                    ]);
            })
            ->sortByDesc('deleted_at')
            ->values();
    }

    private function lockAirline(string $class, array $data): void
    {
        if ($class === Aircraft::class && isset($data['airline_id'])) {
            Airline::query()->lockForUpdate()->findOrFail($data['airline_id']);
        }
    }

    private function record(MasterModel $model, string $event, array $old = [], array $new = []): void
    {
        $this->audit->record(Str::snake(class_basename($model)).'.'.$event, $model, $old, $new);
    }
}
