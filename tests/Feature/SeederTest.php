<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** TC-33: تحميل البيانات التجريبية بأمر واحد */
class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_five_roles_and_a_demo_user_per_role(): void
    {
        $this->seed();

        $this->assertSame(5, Role::count());
        $this->assertSame(5, User::count());

        foreach (array_keys(Role::LABELS) as $roleName) {
            $this->assertTrue(
                User::whereHas('role', fn ($q) => $q->where('name', $roleName))->exists(),
                "لا يوجد مستخدم تجريبي للدور $roleName"
            );
        }
    }

    public function test_seeding_twice_does_not_duplicate_data(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(5, Role::count());
        $this->assertSame(5, User::count());
    }
}
