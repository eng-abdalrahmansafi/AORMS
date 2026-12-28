<?php

namespace Database\Seeders;

use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\Gate;
use App\Models\Runway;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $airline = Airline::withTrashed()->updateOrCreate(['code' => 'DEMO'], ['name' => 'شركة طيران تجريبية']);

        Aircraft::withTrashed()->updateOrCreate(
            ['registration_number' => 'YK-DEMO'],
            ['airline_id' => $airline->id, 'model' => 'A320', 'capacity' => 180, 'status' => 'available']
        );

        Gate::withTrashed()->updateOrCreate(['code' => 'A1'], ['terminal' => 'T1', 'status' => 'available']);
        Runway::withTrashed()->updateOrCreate(['code' => '05L'], ['status' => 'available']);
    }
}
