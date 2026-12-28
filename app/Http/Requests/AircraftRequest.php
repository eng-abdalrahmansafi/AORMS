<?php

namespace App\Http\Requests;

use App\Models\MasterModel;
use Illuminate\Validation\Rule;

class AircraftRequest extends MasterDataRequest
{
    protected array $upper = ['registration_number'];

    public function rules(): array
    {
        return [
            'airline_id' => ['bail', 'required', 'integer', Rule::exists('airlines', 'id')->whereNull('deleted_at')],
            'registration_number' => ['required', 'string', 'max:20', $this->uniqueActive('aircraft', 'registration_number')],
            'model' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(MasterModel::STATUSES))],
        ];
    }
}
