<?php

namespace App\Http\Requests;

use App\Models\MasterModel;
use Illuminate\Validation\Rule;

class GateRequest extends MasterDataRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', $this->uniqueActive('gates', 'code')],
            'terminal' => ['required', 'string', 'max:50'],
            'status' => ['required', Rule::in(array_keys(MasterModel::STATUSES))],
        ];
    }
}
