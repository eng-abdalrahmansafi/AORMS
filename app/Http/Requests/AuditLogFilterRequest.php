<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuditLogFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'action'  => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer'],
            'from'    => ['nullable', 'date'],
            'to'      => $this->filled('from') ? ['nullable', 'date', 'after_or_equal:from'] : ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'date'              => 'تاريخ غير صالح.',
            'integer'           => 'قيمة غير صالحة.',
            'to.after_or_equal' => 'يجب أن يكون تاريخ النهاية بعد تاريخ البداية.',
        ];
    }
}
