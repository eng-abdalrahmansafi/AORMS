<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** php artisan migrate:fresh --seed  ← أمر واحد لتحميل البيانات التجريبية */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            MasterDataSeeder::class,
        ]);
    }
}
