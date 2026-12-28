<?php

namespace Tests\Feature;

use App\Models\Gate;
use App\Services\AuditService;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;

/** TC-72 .. TC-83 */
class TrashTest extends MasterDataTestCase
{
    public static function types(): array
    {
        return array_combine(self::TYPES, array_map(fn ($t) => [$t], self::TYPES));
    }

    #[DataProvider('types')]
    public function test_deleted_record_is_listed_and_restored(string $type): void
    {
        $model = $this->make($type);
        $model->delete();

        $this->as()->get("/trash?type=$type")->assertOk()->assertSee($model->{$model::UNIQUE});
        $this->post("/trash/$type/{$model->id}/restore")->assertSessionHas('status');

        $this->assertNotSoftDeleted($type, ['id' => $model->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => Str::singular($type).'.restored']);
        $this->post("/trash/$type/{$model->id}/restore")->assertNotFound();
    }

    public function test_restore_is_rejected_on_code_conflict(): void
    {
        $old = $this->make('gates');
        $old->delete();
        $this->make('gates');

        $this->as()->post("/trash/gates/{$old->id}/restore")->assertSessionHas('error');
        $this->assertSoftDeleted('gates', ['id' => $old->id]);
    }

    public function test_aircraft_needs_its_airline_restored_first(): void
    {
        $plane = $this->make('aircraft');
        $airline = $plane->airline;
        $plane->delete();
        $airline->delete();

        $this->as()->post("/trash/aircraft/{$plane->id}/restore")->assertSessionHas('error');
        $this->post("/trash/airlines/{$airline->id}/restore")->assertSessionHas('status');
        $this->post("/trash/aircraft/{$plane->id}/restore")->assertSessionHas('status');
    }

    public function test_there_is_no_hard_delete_route(): void
    {
        $gate = $this->make('gates');
        $gate->delete();

        $status = $this->as()->delete("/trash/gates/{$gate->id}")->getStatusCode();

        $this->assertContains($status, [404, 405]);
        $this->assertSame(1, Gate::withTrashed()->count());
    }

    public function test_audit_failure_keeps_record_deleted(): void
    {
        $gate = $this->make('gates');
        $gate->delete();
        $this->mock(AuditService::class)->shouldReceive('record')->andThrow(new \RuntimeException('fail'));

        $this->as()->post("/trash/gates/{$gate->id}/restore")->assertServerError();
        $this->assertSoftDeleted('gates', ['id' => $gate->id]);
    }
}
