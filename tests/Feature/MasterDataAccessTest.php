<?php

namespace Tests\Feature;

use App\Models\Role;

/** TC-66, TC-94 .. TC-100: مصفوفة الصلاحيات وصفحات التفاصيل */
class MasterDataAccessTest extends MasterDataTestCase
{
    public function test_access_matrix(): void
    {
        foreach (self::TYPES as $type) {
            $id = $this->make($type)->id;
            $routes = [
                ['GET', "/$type", true], ['GET', "/$type/$id", true],
                ['GET', "/$type/create", false], ['POST', "/$type", false],
                ['GET', "/$type/$id/edit", false], ['PUT', "/$type/$id", false],
                ['DELETE', "/$type/$id", false],
            ];

            foreach (array_keys(Role::LABELS) as $role) {
                foreach ($routes as [$method, $uri, $coordinatorAllowed]) {
                    $allowed = $role === Role::ADMIN || ($role === Role::COORDINATOR && $coordinatorAllowed);
                    $status = $this->as($role)->call($method, $uri)->getStatusCode();
                    $allowed
                        ? $this->assertNotSame(403, $status, "$role $method $uri")
                        : $this->assertSame(403, $status, "$role $method $uri");
                }
            }
        }
    }

    public function test_deleted_record_details_return_404(): void
    {
        $gate = $this->make('gates');
        $gate->delete();

        $this->as(Role::COORDINATOR)->get("/gates/{$gate->id}")->assertNotFound();
    }

    public function test_trash_and_audit_are_admin_only(): void
    {
        foreach ([Role::COORDINATOR, Role::CHECKIN, Role::GATE, Role::HR] as $role) {
            $this->as($role)->get('/trash')->assertForbidden();
            $this->get('/audit-logs')->assertForbidden();
            $this->post('/trash/gates/1/restore')->assertForbidden();
        }
    }
}
