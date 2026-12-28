<?php

namespace App\Http\Controllers;

use App\Http\Requests\AircraftRequest;
use App\Models\Airline;
use App\Models\MasterModel;
use Illuminate\Http\RedirectResponse;

class AircraftController extends MasterDataController
{
    protected string $type = 'aircraft';
    protected string $title = 'الطائرات';

    protected function fields(): array
    {
        return [
            'airline_id' => ['label' => 'شركة الطيران', 'type' => 'select', 'options' => Airline::orderBy('name')->pluck('name', 'id')->all()],
            'registration_number' => ['label' => 'رقم التسجيل', 'type' => 'text'],
            'model' => ['label' => 'الطراز', 'type' => 'text'],
            'capacity' => ['label' => 'السعة', 'type' => 'number'],
            'status' => ['label' => 'الحالة', 'type' => 'select', 'options' => MasterModel::STATUSES],
        ];
    }

    public function store(AircraftRequest $request): RedirectResponse
    {
        return $this->persist($request);
    }

    public function update(AircraftRequest $request, int $id): RedirectResponse
    {
        return $this->persist($request, $id);
    }
}
