<?php

namespace App\Http\Requests;

use App\Models\MasterModel;
use Illuminate\Validation\Rule;

class AirlineRequest extends MasterDataRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:10', $this->uniqueActive('airlines', 'code')],
        ];
    }
}
