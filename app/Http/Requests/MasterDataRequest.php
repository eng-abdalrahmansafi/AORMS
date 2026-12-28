<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

abstract class MasterDataRequest extends FormRequest
{
    /** حقول تُقص وتُحول لأحرف كبيرة قبل التحقق (BR-14) */
    protected array $upper = ['code'];

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach ($this->upper as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => Str::upper(trim($this->input($field)))]);
            }
        }
    }

    protected function uniqueActive(string $table, string $column): Unique
    {
        return Rule::unique($table, $column)->whereNull('deleted_at')->ignore($this->route('id'));
    }

    public function messages(): array
    {
        return [
            'required' => 'هذا الحقل مطلوب.',
            'unique'   => 'القيمة مستخدمة مسبقاً.',
            'exists'   => 'القيمة المختارة غير موجودة.',
            'in'       => 'القيمة المختارة غير معتمدة.',
            'integer'  => 'يجب إدخال عدد صحيح.',
            'min'      => 'يجب أن تكون القيمة أكبر من صفر.',
            'max'      => 'القيمة أطول أو أكبر من المسموح.',
            'string'   => 'القيمة غير صالحة.',
        ];
    }
}
