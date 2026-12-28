<?php

namespace Tests\Feature;

use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\AuditLog;
use App\Models\Gate;
use App\Services\AuditService;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;

/** TC-37 .. TC-71 (الدورة 2) */
class MasterDataTest extends MasterDataTestCase
{
    public static function types(): array
    {
        return array_combine(self::TYPES, array_map(fn ($t) => [$t], self::TYPES));
    }

    #[DataProvider('types')]
    public function test_crud_with_audit_and_soft_delete(string $type): void
    {
        $event = Str::singular($type);
        $data = $this->payload($type);

        $this->as()->post("/$type", $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('audit_logs', ['action' => "$event.created"]);
        $id = AuditLog::where('action', "$event.created")->value('auditable_id');

        $this->get("/$type")->assertOk();
        $this->get("/$type/$id/edit")->assertOk();

        $change = $type === 'airlines' ? ['name' => 'Renamed'] : ['status' => 'maintenance'];
        $this->put("/$type/$id", array_merge($data, $change))->assertSessionHasNoErrors();
        $this->assertDatabaseHas($type, ['id' => $id] + $change);
        $this->assertDatabaseHas('audit_logs', ['action' => "$event.updated"]);

        $this->delete("/$type/$id");
        $this->assertSoftDeleted($type, ['id' => $id]);
        $this->assertDatabaseHas('audit_logs', ['action' => "$event.deleted"]);
    }

    #[DataProvider('types')]
    public function test_duplicate_value_is_rejected(string $type): void
    {
        $this->make($type);
        $field = $type === 'aircraft' ? 'registration_number' : 'code';

        $this->as()->post("/$type", $this->payload($type))->assertSessionHasErrors($field);
    }

    public function test_invalid_values_are_rejected(): void
    {
        $this->as()->post('/aircraft', array_merge($this->payload('aircraft'), ['airline_id' => 99999, 'capacity' => 0, 'status' => 'x']))
            ->assertSessionHasErrors(['airline_id', 'capacity', 'status']);
    }

    public function test_code_is_uppercased_and_reusable_after_delete(): void
    {
        $this->as()->post('/gates', ['code' => ' b2 ', 'terminal' => 'T1', 'status' => 'available']);
        $gate = Gate::where('code', 'B2')->firstOrFail();
        $this->delete("/gates/{$gate->id}");

        $this->post('/gates', ['code' => 'B2', 'terminal' => 'T1', 'status' => 'available'])->assertSessionHasNoErrors();
    }

    public function test_airline_with_aircraft_cannot_be_deleted(): void
    {
        $plane = $this->make('aircraft');

        $this->as()->delete("/airlines/{$plane->airline_id}")->assertSessionHas('error');
        $this->assertNotSoftDeleted('airlines', ['id' => $plane->airline_id]);
    }

    public function test_search_and_filter(): void
    {
        Gate::create(['code' => 'AAA', 'terminal' => 'T1', 'status' => 'available']);
        Gate::create(['code' => 'BBB', 'terminal' => 'T2', 'status' => 'maintenance']);

        $this->as()->get('/gates?q=aaa')->assertSee('AAA')->assertDontSee('BBB');
        $this->get('/gates?status=maintenance')->assertSee('BBB')->assertDontSee('AAA');
    }

    public function test_audit_failure_rolls_back_the_change(): void
    {
        $this->mock(AuditService::class)->shouldReceive('record')->andThrow(new \RuntimeException('fail'));

        $this->as()->post('/runways', $this->payload('runways'))->assertServerError();
        $this->assertDatabaseCount('runways', 0);
    }

    public function test_seeding_twice_does_not_duplicate_master_data(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(1, Airline::count());
        $this->assertSame(1, Aircraft::count());
        $this->assertSame(1, Gate::count());
    }
}
