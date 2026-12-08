<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/** حسابات تجريبية (للتطوير فقط): مستخدم لكل دور، كلمة المرور: Password123 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $demo = [
            Role::ADMIN       => ['مدير النظام',          'admin@aorms.test'],
            Role::COORDINATOR => ['منسق العمليات',        'coordinator@aorms.test'],
            Role::CHECKIN     => ['موظف Check-in',        'checkin@aorms.test'],
            Role::GATE        => ['موظف البوابة',         'gate@aorms.test'],
            Role::HR          => ['مدير الموارد البشرية', 'hr@aorms.test'],
        ];

        foreach ($demo as $roleName => [$name, $email]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name'      => $name,
                    'password'  => 'Password123',
                    'role_id'   => Role::where('name', $roleName)->value('id'),
                    'is_active' => true,
                ]
            );
        }
    }
}
