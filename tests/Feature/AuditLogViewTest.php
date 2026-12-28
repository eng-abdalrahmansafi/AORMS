<?php

namespace Tests\Feature;

use App\Models\AuditLog;

/** TC-84 .. TC-93 */
class AuditLogViewTest extends MasterDataTestCase
{
    private function log(string $action, string $at, array $new = []): void
    {
        AuditLog::create(['action' => $action, 'new_values' => $new ?: null, 'ip_address' => '10.0.0.1', 'created_at' => $at]);
    }

    public function test_listing_order_values_and_filters(): void
    {
        $this->log('gate.created', '2026-01-01 10:00', ['code' => 'OLDGATE']);
        $this->log('runway.created', '2026-02-01 10:00', ['code' => 'NEWRUN']);

        $this->as()->get('/audit-logs')->assertOk()->assertSeeInOrder(['NEWRUN', 'OLDGATE']);
        $this->get('/audit-logs?action=gate.created')->assertSee('OLDGATE')->assertDontSee('NEWRUN');
        $this->get('/audit-logs?from=2026-01-15&to=2026-02-15')->assertSee('NEWRUN')->assertDontSee('OLDGATE');
        $this->get('/audit-logs?from=2026-03-01&to=2026-01-01')->assertSessionHasErrors('to');
    }

    public function test_filter_by_actor_and_pagination(): void
    {
        for ($i = 0; $i < 11; $i++) {
            $this->log('gate.updated', '2026-01-01 10:00');
        }

        $this->as()->get('/audit-logs?page=2')->assertOk()
            ->assertViewHas('logs', fn ($logs) => $logs->total() === 11 && $logs->count() === 1);
        $this->get('/audit-logs?user_id=999')->assertViewHas('logs', fn ($logs) => $logs->total() === 0);
    }

    public function test_passwords_never_appear(): void
    {
        $this->as()->post('/users', [
            'name' => 'x', 'email' => 'x@aorms.test', 'role_id' => \App\Models\Role::first()->id,
            'password' => 'Secret12345', 'password_confirmation' => 'Secret12345',
        ]);

        $this->get('/audit-logs')->assertDontSee('Secret12345');
    }

    public function test_log_is_read_only(): void
    {
        $this->as();

        foreach (['POST', 'PUT', 'DELETE'] as $method) {
            $this->assertContains($this->call($method, '/audit-logs')->getStatusCode(), [404, 405]);
        }
    }
}
