<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** TC-34: أساس سجل التدقيق (FR-12 – جزء التسجيل) */
class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_entry_records_actor_ip_and_never_stores_passwords(): void
    {
        $admin = User::factory()->admin()->create();
        $roleId = Role::firstOrCreate(['name' => Role::GATE], ['display_name' => Role::LABELS[Role::GATE]])->id;

        $this->actingAs($admin)->post('/users', [
            'name' => 'موظف', 'email' => 'audit@aorms.test', 'role_id' => $roleId,
            'password' => 'Password123', 'password_confirmation' => 'Password123',
        ]);

        $log = AuditLog::where('action', 'user.created')->firstOrFail();

        $this->assertSame($admin->id, $log->user_id);
        $this->assertNotNull($log->ip_address);
        $this->assertArrayNotHasKey('password', $log->new_values);
        $this->assertSame('audit@aorms.test', $log->new_values['email']);
    }
}
