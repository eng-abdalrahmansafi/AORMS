<?php

namespace App\Http\Controllers;

use App\Http\Requests\RunwayRequest;
use App\Models\MasterModel;
use Illuminate\Http\RedirectResponse;

class RunwayController extends MasterDataController
{
    protected string $type = 'runways';
    protected string $title = 'المدرجات';

    protected function fields(): array
    {
        return [
            'code' => ['label' => 'الرمز', 'type' => 'text'],
            'status' => ['label' => 'الحالة', 'type' => 'select', 'options' => MasterModel::STATUSES],
        ];
    }

    public function store(RunwayRequest $request): RedirectResponse
    {
        return $this->persist($request);
    }

    public function update(RunwayRequest $request, int $id): RedirectResponse
    {
        return $this->persist($request, $id);
    }
}
