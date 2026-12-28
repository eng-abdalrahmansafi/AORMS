<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessRuleException;
use App\Http\Requests\MasterDataRequest;
use App\Services\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** العمليات المشتركة لشاشات البيانات الأساسية (SCR-07 .. SCR-10). */
abstract class MasterDataController extends Controller
{
    protected string $type;
    protected string $title;

    /** اسم الحقل => ['label' => .., 'type' => text|number|select, 'options' => [..]] */
    abstract protected function fields(): array;

    public function __construct(protected readonly MasterDataService $service)
    {
    }

    public function index(Request $request): View
    {
        [$class, , $columns] = MasterDataService::TYPES[$this->type];
        $term = $request->string('q')->trim()->value();
        $fields = $this->fields();

        $query = $class::query()->when($term, fn ($q) => $q->where(function ($w) use ($columns, $term) {
            foreach ($columns as $column) {
                $w->orWhereLike($column, "%{$term}%");
            }
        }));

        // التصفية بحقول القوائم (الحالة، الشركة)
        foreach ($fields as $name => $field) {
            if ($field['type'] === 'select' && array_key_exists($request->string($name)->value(), $field['options'])) {
                $query->where($name, $request->string($name)->value());
            }
        }

        return view('master.index', [
            'items'  => $query->orderBy($class::UNIQUE)->paginate(10)->withQueryString(),
            'fields' => $fields,
            'type'   => $this->type,
            'title'  => $this->title,
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(int $id): View
    {
        return $this->form($this->find($id));
    }

    public function show(int $id): View
    {
        return view('master.show', [
            'item'   => $this->find($id),
            'fields' => $this->fields(),
            'type'   => $this->type,
            'title'  => $this->title,
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->service->delete($this->find($id));
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route("{$this->type}.index")->with('status', 'تم الحذف بنجاح.');
    }

    protected function persist(MasterDataRequest $request, ?int $id = null): RedirectResponse
    {
        if ($id === null) {
            $this->service->create(MasterDataService::TYPES[$this->type][0], $request->validated());
            $message = 'تمت الإضافة بنجاح.';
        } else {
            $changed = $this->service->update($this->find($id), $request->validated());
            $message = $changed ? 'تم حفظ التعديلات.' : 'لا تغيير.';
        }

        return redirect()->route("{$this->type}.index")->with('status', $message);
    }

    private function find(int $id)
    {
        return MasterDataService::TYPES[$this->type][0]::findOrFail($id);
    }

    private function form($item): View
    {
        return view('master.form', [
            'item'   => $item,
            'fields' => $this->fields(),
            'type'   => $this->type,
            'title'  => $this->title,
        ]);
    }
}
