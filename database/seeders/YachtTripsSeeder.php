<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\YachtTrip;

class YachtTripsSeeder extends Seeder
{
    public function run(): void
    {
        // Trip 1
        YachtTrip::create([
            'id' => '1',
            'name' => 'Spring Regatta Adventure',
            'start_date' => '2025-09-01',
            'end_date' => '2025-09-07',
            'yacht_crew_id' => 1,
            'yacht_id' => 1,
            'departure_port' => 'Sydney Harbor',
            'destination_port' => 'Newport Bay',
            'notes' => 'A week-long competitive regatta around the bay.',
        ]);

        // Trip 2
        YachtTrip::create([
            'id' => '2',
            'name' => 'Summer Coastal Cruise',
            'start_date' => '2025-12-15',
            'end_date' => '2025-12-22',
            'yacht_crew_id' => 2,
            'yacht_id' => 1,
            'departure_port' => 'Miami Port',
            'destination_port' => 'Bahamas',
            'notes' => 'Relaxing cruise through the beautiful islands.',
        ]);

        // Trip 3
        YachtTrip::create([
            'id' => '3',
            'name' => 'Autumn Expedition',
            'start_date' => '2025-10-10',
            'end_date' => '2025-10-20',
            'yacht_crew_id' => 3,
            'yacht_id' => 1,
            'departure_port' => 'San Francisco Bay',
            'destination_port' => 'Monterey Bay',
            'notes' => 'Exploring the coastline with a focus on marine life observation.',
        ]);
    }
}
