<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class PasswordUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required'         => 'كلمة المرور الحالية مطلوبة.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.required'                 => 'كلمة المرور الجديدة مطلوبة.',
            'password.confirmed'                => 'تأكيد كلمة المرور غير مطابق.',
            'password.min'                      => 'يجب ألا تقل كلمة المرور عن 8 محارف.',
            'password.letters'                  => 'يجب أن تحتوي كلمة المرور على حرف واحد على الأقل.',
            'password.numbers'                  => 'يجب أن تحتوي كلمة المرور على رقم واحد على الأقل.',
        ];
    }
}
