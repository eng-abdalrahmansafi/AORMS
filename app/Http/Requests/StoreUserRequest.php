<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;   // طبقة دفاع ثانية بجانب role:admin
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role_id'  => ['required', 'integer', 'exists:roles,id'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'الاسم مطلوب.',
            'email.required'     => 'البريد الإلكتروني مطلوب.',
            'email.email'        => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique'       => 'هذا البريد الإلكتروني مستخدم مسبقاً.',
            'role_id.required'   => 'يجب تحديد دور المستخدم.',
            'role_id.exists'     => 'الدور المحدد غير موجود.',
            'password.required'  => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'password.min'       => 'يجب ألا تقل كلمة المرور عن 8 محارف.',
            'password.letters'   => 'يجب أن تحتوي كلمة المرور على حرف واحد على الأقل.',
            'password.numbers'   => 'يجب أن تحتوي كلمة المرور على رقم واحد على الأقل.',
        ];
    }
}
