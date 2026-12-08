<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** FR-03 الملف الشخصي */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public static function allRoles(): array
    {
        return array_map(fn ($r) => [$r], array_keys(Role::LABELS));
    }

    /** TC-11 */
    #[DataProvider('allRoles')]
    public function test_profile_page_is_available_to_every_role(string $role): void
    {
        $user = User::factory()->withRole($role)->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee($user->email);
    }

    /** TC-12 */
    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', ['name' => 'اسم جديد', 'email' => 'NEW@aorms.test'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'اسم جديد', 'email' => 'new@aorms.test']);
    }

    /** TC-13 */
    public function test_duplicate_email_is_rejected(): void
    {
        $other = User::factory()->create(['email' => 'taken@aorms.test']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', ['name' => $user->name, 'email' => $other->email])
            ->assertSessionHasErrors('email');
    }

    /** TC-14 */
    public function test_user_can_change_password_with_correct_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile/password', [
            'current_password'      => 'Password123',
            'password'              => 'NewPass456',
            'password_confirmation' => 'NewPass456',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewPass456', $user->fresh()->password));
    }

    /** TC-15 */
    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile/password', [
            'current_password'      => 'Incorrect000',
            'password'              => 'NewPass456',
            'password_confirmation' => 'NewPass456',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('Password123', $user->fresh()->password));
    }

    /** TC-16 */
    public function test_weak_new_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile/password', [
            'current_password'      => 'Password123',
            'password'              => 'abc',
            'password_confirmation' => 'abc',
        ])->assertSessionHasErrors('password');
    }

    /** TC-17 */
    public function test_user_cannot_change_own_role_or_status_through_profile(): void
    {
        $user = User::factory()->withRole(Role::CHECKIN)->create();
        $adminRoleId = Role::firstOrCreate(['name' => Role::ADMIN], ['display_name' => Role::LABELS[Role::ADMIN]])->id;

        $this->actingAs($user)->patch('/profile', [
            'name'      => $user->name,
            'email'     => $user->email,
            'role_id'   => $adminRoleId,
            'is_active' => false,
        ]);

        $fresh = $user->fresh();
        $this->assertSame($user->role_id, $fresh->role_id);
        $this->assertTrue($fresh->is_active);
    }
}
