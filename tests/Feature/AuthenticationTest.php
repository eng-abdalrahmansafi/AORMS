<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FR-01 تسجيل الدخول – FR-02 تسجيل الخروج */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function credentials(User $user, string $password = 'Password123'): array
    {
        return ['email' => $user->email, 'password' => $password];
    }

    /** TC-01 */
    public function test_login_page_is_displayed_to_guests(): void
    {
        $this->get('/login')->assertOk()->assertSee('نظام إدارة الموارد');
    }

    /** TC-02 */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/login', $this->credentials($user))->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /** TC-03 */
    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', $this->credentials($user, 'WrongPass999'))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /** TC-04 */
    public function test_inactive_account_cannot_login(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', $this->credentials($user))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /** TC-05 */
    public function test_self_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.test', 'password' => 'Password123'])->assertNotFound();
    }

    /** TC-06 */
    public function test_login_is_throttled_after_five_failures(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', $this->credentials($user, 'WrongPass999'));
        }

        // المحاولة السادسة مرفوضة حتى لو كانت كلمة المرور صحيحة
        $this->post('/login', $this->credentials($user))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /** TC-07 */
    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    /** TC-08 */
    public function test_successful_login_updates_last_login_and_writes_audit(): void
    {
        $user = User::factory()->create();

        $this->post('/login', $this->credentials($user));

        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('audit_logs', ['user_id' => $user->id, 'action' => 'auth.login']);
    }

    /** TC-09 */
    public function test_logout_ends_the_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /** TC-10 */
    public function test_logout_requires_post_method(): void
    {
        $this->actingAs(User::factory()->create())->get('/logout')->assertStatus(405);
    }

    /** يدعم TC-06: محاولة الدخول الفاشلة تُسجَّل في سجل التدقيق */
    public function test_failed_login_is_audited(): void
    {
        $user = User::factory()->create();

        $this->post('/login', $this->credentials($user, 'WrongPass999'));

        $this->assertSame(1, AuditLog::where('action', 'auth.login_failed')->count());
    }
}
