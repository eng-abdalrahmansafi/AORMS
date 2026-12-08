<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** TC-31: مصفوفة الصلاحيات (5 أدوار × 9 مسارات) – معيار القبول: كل دور لا يصل إلا لصفحاته */
class RoleAccessMatrixTest extends TestCase
{
    use RefreshDatabase;

    /** [الدور، الطريقة، المسار، هل هو مسموح؟] */
    public static function matrix(): array
    {
        $routes = [
            ['GET',   '/dashboard',                  'all'],
            ['GET',   '/profile',                    'all'],
            ['GET',   '/users',                      'admin'],
            ['GET',   '/users/create',               'admin'],
            ['POST',  '/users',                      'admin'],
            ['GET',   '/users/{id}/edit',            'admin'],
            ['PUT',   '/users/{id}',                 'admin'],
            ['PATCH', '/users/{id}/toggle-active',   'admin'],
            ['PATCH', '/users/{id}/role',            'admin'],
        ];

        $cases = [];
        foreach (array_keys(Role::LABELS) as $role) {
            foreach ($routes as [$method, $uri, $who]) {
                $allowed = $who === 'all' || $role === Role::ADMIN;
                $cases["$role $method $uri"] = [$role, $method, $uri, $allowed];
            }
        }

        return $cases;
    }

    #[DataProvider('matrix')]
    public function test_role_access_matrix(string $role, string $method, string $uri, bool $allowed): void
    {
        $actor = User::factory()->withRole($role)->create();
        $target = User::factory()->create();

        $response = $this->actingAs($actor)->call($method, str_replace('{id}', (string) $target->id, $uri));

        if ($allowed) {
            $this->assertNotSame(403, $response->getStatusCode(), "$role يجب أن يصل إلى $method $uri");
        } else {
            $response->assertForbidden();
        }
    }
}
