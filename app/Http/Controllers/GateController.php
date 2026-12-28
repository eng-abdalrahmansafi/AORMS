<?php

namespace App\Http\Controllers;

use App\Http\Requests\GateRequest;
use App\Models\MasterModel;
use Illuminate\Http\RedirectResponse;

class GateController extends MasterDataController
{
    protected string $type = 'gates';
    protected string $title = 'البوابات';

    protected function fields(): array
    {
        return [
            'code' => ['label' => 'الرمز', 'type' => 'text'],
            'terminal' => ['label' => 'المبنى', 'type' => 'text'],
            'status' => ['label' => 'الحالة', 'type' => 'select', 'options' => MasterModel::STATUSES],
        ];
    }

    public function store(GateRequest $request): RedirectResponse
    {
        return $this->persist($request);
    }

    public function update(GateRequest $request, int $id): RedirectResponse
    {
        return $this->persist($request, $id);
    }
}
