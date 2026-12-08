<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = [
            Role::ADMIN       => 'إدارة الحسابات والأدوار والبيانات الأساسية وسجل التدقيق',
            Role::COORDINATOR => 'متابعة العمليات وعرض البيانات الأساسية',
            Role::CHECKIN     => 'تسجيل المسافرين والأمتعة (مرحلة تخرج 1)',
            Role::GATE        => 'الصعود عند البوابة (مرحلة تخرج 1)',
            Role::HR          => 'إدارة الكادر والمناوبات (مرحلة تخرج 2)',
        ];

        foreach (Role::LABELS as $name => $label) {
            Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $label, 'description' => $descriptions[$name]]
            );
        }
    }
}
