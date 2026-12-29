<?php

namespace Tests\Feature;

use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\AuditLog;
use App\Models\Gate;
use App\Models\Role;
use App\Models\Runway;

/** حالات مكملة لجداول القسم 4.9 */
class ReportGapsTest extends MasterDataTestCase
{
    /** TC-37, TC-44, TC-40 */
    public function test_airline_list_search_and_uppercase(): void
    {
        $this->as()->post('/airlines', ['name' => 'Alpha Air', 'code' => 'aa'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('airlines', ['code' => 'AA']);
        Airline::create(['name' => 'Beta Air', 'code' => 'BB']);
        Airline::create(['name' => 'Gone Air', 'code' => 'GG'])->delete();

        $this->get('/airlines')->assertSee('Alpha Air')->assertDontSee('Gone Air');
        $this->get('/airlines?q=alpha')->assertSee('Alpha Air')->assertDontSee('Beta Air');
    }

    /** TC-49, TC-52, TC-54 */
    public function test_aircraft_deleted_airline_move_and_filter(): void
    {
        $gone = Airline::create(['name' => 'Gone', 'code' => 'GG']);
        $gone->delete();
        $this->as()->post('/aircraft', array_merge($this->payload('aircraft'), ['airline_id' => $gone->id]))
            ->assertSessionHasErrors('airline_id');

        $plane = $this->make('aircraft');
        $other = Airline::create(['name' => 'Other', 'code' => 'OT']);
        $this->put("/aircraft/{$plane->id}", array_merge($this->payload('aircraft'), ['airline_id' => $other->id]))
            ->assertSessionHasNoErrors();
        $log = AuditLog::where('action', 'aircraft.updated')->firstOrFail();
        $this->assertSame($other->id, $log->new_values['airline_id']);
        $this->assertArrayHasKey('airline_id', $log->old_values);

        Aircraft::create(['airline_id' => $plane->airline_id, 'registration_number' => 'YK-2', 'model' => 'B737', 'capacity' => 100, 'status' => 'maintenance']);
        $this->get('/aircraft?status=maintenance')->assertSee('YK-2')->assertDontSee('YK-1');
    }

    /** TC-57, TC-63 */
    public function test_invalid_status_for_gate_and_runway(): void
    {
        foreach (['gates', 'runways'] as $type) {
            $this->as()->post("/$type", array_merge($this->payload($type), ['status' => 'x']))->assertSessionHasErrors('status');
        }
    }

    /** TC-68, TC-70 */
    public function test_audit_content_and_runway_seed(): void
    {
        $this->as()->post('/gates', $this->payload('gates'));
        $log = AuditLog::where('action', 'gate.created')->firstOrFail();
        $this->assertNotNull($log->user_id);
        $this->assertNotNull($log->ip_address);
        $this->assertSame('G1', $log->new_values['code']);

        $this->seed();
        $this->assertSame(1, Runway::count());
    }

    /** TC-72, TC-73 */
    public function test_trash_lists_only_deleted_and_filters_by_type(): void
    {
        Gate::create(['code' => 'DELGATE', 'terminal' => 'T1', 'status' => 'available'])->delete();
        Gate::create(['code' => 'LIVEGATE', 'terminal' => 'T1', 'status' => 'available']);
        Runway::create(['code' => 'DELRUN', 'status' => 'available'])->delete();

        $this->as()->get('/trash')->assertSee('DELGATE')->assertSee('DELRUN')->assertDontSee('LIVEGATE');
        $this->get('/trash?type=gates')->assertSee('DELGATE')->assertDontSee('DELRUN');
    }

    /** TC-87, TC-90, TC-91 */
    public function test_audit_view_actor_filter_values_and_password_change(): void
    {
        $this->as()->post('/gates', $this->payload('gates'));
        $adminId = auth()->id();
        $gate = Gate::firstOrFail();
        $this->put("/gates/{$gate->id}", ['code' => 'G1', 'terminal' => 'NEWTERM', 'status' => 'available']);
        $this->put('/profile/password', ['current_password' => 'Password123', 'password' => 'Secret98765', 'password_confirmation' => 'Secret98765']);

        $this->get("/audit-logs?user_id=$adminId")->assertViewHas('logs', fn ($l) => $l->total() === 3);
        $this->get('/audit-logs?action=gate.updated')->assertSee('T1')->assertSee('NEWTERM');
        $this->get('/audit-logs')->assertDontSee('Secret98765');
    }

    /** TC-94 .. TC-97 */
    public function test_detail_pages_return_200_for_coordinator(): void
    {
        foreach (self::TYPES as $type) {
            $item = $this->make($type);
            $res = $this->as(Role::COORDINATOR)->get("/$type/{$item->id}")->assertOk()->assertDontSee('تعديل');
            if ($type === 'aircraft') {
                $res->assertSee($item->airline->name);
            }
        }
        $airline = Airline::where('code', 'OWN')->firstOrFail();
        $this->get("/airlines/{$airline->id}")->assertSee('YK-1');
    }
}
