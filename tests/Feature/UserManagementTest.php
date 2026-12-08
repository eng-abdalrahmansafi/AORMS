<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** FR-04 إنشاء الحسابات – FR-05 إدارة المستخدمين – FR-06 الأدوار والصلاحيات */
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public static function nonAdminRoles(): array
    {
        return [[Role::COORDINATOR], [Role::CHECKIN], [Role::GATE], [Role::HR]];
    }

    private function admin(): User
    {
        return User::factory()->admin()->create(['name' => 'Admin Root']);
    }

    private function roleId(string $name): int
    {
        return Role::firstOrCreate(['name' => $name], ['display_name' => Role::LABELS[$name]])->id;
    }

    private function newUserPayload(array $override = []): array
    {
        return array_merge([
            'name'                  => 'موظف جديد',
            'email'                 => 'new.user@aorms.test',
            'role_id'               => $this->roleId(Role::GATE),
            'password'              => 'Password123',
            'password_confirmation' => 'Password123',
        ], $override);
    }

    /** TC-18 */
    public function test_admin_can_create_account_with_a_role(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/users', $this->newUserPayload())->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email'     => 'new.user@aorms.test',
            'role_id'   => $this->roleId(Role::GATE),
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('audit_logs', ['user_id' => $admin->id, 'action' => 'user.created']);
    }

    /** TC-19 */
    #[DataProvider('nonAdminRoles')]
    public function test_non_admin_cannot_create_account(string $role): void
    {
        $user = User::factory()->withRole($role)->create();

        $this->actingAs($user)->post('/users', $this->newUserPayload())->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'new.user@aorms.test']);
    }

    /** TC-20 */
    public function test_duplicate_email_is_rejected_on_create(): void
    {
        User::factory()->create(['email' => 'new.user@aorms.test']);

        $this->actingAs($this->admin())->post('/users', $this->newUserPayload())->assertSessionHasErrors('email');
    }

    /** TC-21 */
    public function test_invalid_role_is_rejected_on_create(): void
    {
        $this->actingAs($this->admin())
            ->post('/users', $this->newUserPayload(['role_id' => 99999]))
            ->assertSessionHasErrors('role_id');

        $this->assertDatabaseMissing('users', ['email' => 'new.user@aorms.test']);
    }

    /** TC-22 (NFR-02) */
    public function test_password_is_stored_hashed(): void
    {
        $this->actingAs($this->admin())->post('/users', $this->newUserPayload());

        $stored = User::where('email', 'new.user@aorms.test')->value('password');

        $this->assertNotSame('Password123', $stored);
        $this->assertTrue(Hash::check('Password123', $stored));
    }

    /** TC-23 */
    public function test_admin_can_list_and_search_users(): void
    {
        User::factory()->create(['name' => 'Alpha Tester']);
        User::factory()->create(['name' => 'Beta Tester']);

        $this->actingAs($this->admin())->get('/users?q=Alpha')
            ->assertOk()
            ->assertSee('Alpha Tester')
            ->assertDontSee('Beta Tester');
    }

    /** TC-24 */
    public function test_admin_can_edit_user_data_and_old_new_values_are_audited(): void
    {
        $admin = $this->admin();
        $target = User::factory()->create(['name' => 'Old Name', 'email' => 'old@aorms.test']);

        $this->actingAs($admin)
            ->put(route('users.update', $target), ['name' => 'New Name', 'email' => 'old@aorms.test'])
            ->assertSessionHasNoErrors();

        $this->assertSame('New Name', $target->fresh()->name);

        $log = AuditLog::where('action', 'user.updated')->latest('id')->first();
        $this->assertSame('Old Name', $log->old_values['name']);
        $this->assertSame('New Name', $log->new_values['name']);
    }

    /** TC-25 */
    public function test_admin_can_deactivate_user_and_sessions_are_terminated(): void
    {
        $admin = $this->admin();
        $target = User::factory()->create();

        DB::table('sessions')->insert([
            'id' => 'sess-1', 'user_id' => $target->id, 'payload' => 'x', 'last_activity' => time(),
        ]);

        $this->actingAs($admin)->patch(route('users.toggle-active', $target));

        $this->assertFalse($target->fresh()->is_active);
        $this->assertSame(0, DB::table('sessions')->where('user_id', $target->id)->count());
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.deactivated', 'auditable_id' => $target->id]);
    }

    /** TC-26 */
    public function test_admin_can_reactivate_user_who_can_then_login(): void
    {
        $admin = $this->admin();
        $target = User::factory()->inactive()->create();

        $this->actingAs($admin)->patch(route('users.toggle-active', $target));

        $this->assertTrue($target->fresh()->is_active);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.activated', 'auditable_id' => $target->id]);

        $this->post('/logout');
        $this->post('/login', ['email' => $target->email, 'password' => 'Password123'])
            ->assertRedirect(route('dashboard'));
    }

    /** TC-27 */
    public function test_admin_cannot_deactivate_own_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('users.toggle-active', $admin))->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
        $this->assertDatabaseMissing('audit_logs', ['action' => 'user.deactivated']);
    }

    /** TC-28 */
    public function test_deactivated_user_with_open_session_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get('/dashboard')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /** TC-29 */
    public function test_admin_can_change_role_and_change_is_audited(): void
    {
        $admin = $this->admin();
        $target = User::factory()->withRole(Role::CHECKIN)->create();

        $this->actingAs($admin)
            ->patch(route('users.change-role', $target), ['role_id' => $this->roleId(Role::COORDINATOR)])
            ->assertSessionHasNoErrors();

        $this->assertSame($this->roleId(Role::COORDINATOR), $target->fresh()->role_id);

        $log = AuditLog::where('action', 'user.role_changed')->latest('id')->first();
        $this->assertSame(Role::CHECKIN, $log->old_values['role']);
        $this->assertSame(Role::COORDINATOR, $log->new_values['role']);
    }

    /** TC-30 */
    public function test_admin_cannot_change_own_role(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch(route('users.change-role', $admin), ['role_id' => $this->roleId(Role::HR)])
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->hasRole(Role::ADMIN));
    }

    /** TC-32 */
    #[DataProvider('nonAdminRoles')]
    public function test_non_admin_cannot_escalate_privileges_by_changing_role(string $role): void
    {
        $attacker = User::factory()->withRole($role)->create();
        $target = User::factory()->withRole(Role::CHECKIN)->create();
        $before = $target->role_id;

        $this->actingAs($attacker)
            ->patch(route('users.change-role', $target), ['role_id' => $this->roleId(Role::ADMIN)])
            ->assertForbidden();

        $this->assertSame($before, $target->fresh()->role_id);
    }
}
