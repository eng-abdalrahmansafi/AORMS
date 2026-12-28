<?php

namespace App\Http\Controllers;

use App\Http\Requests\AirlineRequest;
use Illuminate\Http\RedirectResponse;

class AirlineController extends MasterDataController
{
    protected string $type = 'airlines';
    protected string $title = 'شركات الطيران';

    protected function fields(): array
    {
        return [
            'name' => ['label' => 'الاسم', 'type' => 'text'],
            'code' => ['label' => 'الرمز', 'type' => 'text'],
        ];
    }

    public function store(AirlineRequest $request): RedirectResponse
    {
        return $this->persist($request);
    }

    public function update(AirlineRequest $request, int $id): RedirectResponse
    {
        return $this->persist($request, $id);
    }
}
