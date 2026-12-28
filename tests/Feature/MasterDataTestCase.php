<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class MasterDataTestCase extends TestCase
{
    use RefreshDatabase;

    public const TYPES = ['airlines', 'aircraft', 'gates', 'runways'];

    protected function as(string $role = Role::ADMIN): static
    {
        return $this->actingAs(User::factory()->withRole($role)->create());
    }

    protected function payload(string $type): array
    {
        return match ($type) {
            'airlines' => ['name' => 'Test Air', 'code' => 'TA'],
            'aircraft' => [
                'airline_id' => Airline::firstOrCreate(['code' => 'OWN'], ['name' => 'Owner'])->id,
                'registration_number' => 'YK-1', 'model' => 'A320', 'capacity' => 150, 'status' => 'available',
            ],
            'gates'    => ['code' => 'G1', 'terminal' => 'T1', 'status' => 'available'],
            'runways'  => ['code' => 'R1', 'status' => 'available'],
        };
    }

    protected function make(string $type)
    {
        $class = \App\Services\MasterDataService::TYPES[$type][0];

        return $class::create($this->payload($type));
    }
}
