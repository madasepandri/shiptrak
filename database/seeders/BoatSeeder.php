<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Boat;
use App\Models\BoatPosition;
use App\Models\BoatTilt;
use Carbon\Carbon;

class BoatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates demo boats with realistic Indonesian fishing boat data
     */
    public function run(): void
    {
        // Demo boats in Bengkalis waters - Strait of Malacca, Riau
        // Coordinates are in the sea, not on land
        $boats = [
            [
                'device_id' => 'ESP32_001',
                'name' => 'Nelayan Jaya',
                'owner' => 'Pak Ahmad',
                'registration_number' => 'IDN-RIU-2024-001',
                'lat' => 1.5200,    // Selat Malaka - East of Bengkalis
                'lon' => 102.2500,
            ],
            [
                'device_id' => 'ESP32_002',
                'name' => 'Bahari Sejahtera',
                'owner' => 'Pak Budi',
                'registration_number' => 'IDN-RIU-2024-002',
                'lat' => 1.5500,    // North area
                'lon' => 102.2800,
            ],
            [
                'device_id' => 'ESP32_003',
                'name' => 'Samudra Indah',
                'owner' => 'Pak Candra',
                'registration_number' => 'IDN-RIU-2024-003',
                'lat' => 1.4800,    // South area
                'lon' => 102.2200,
            ],
            [
                'device_id' => 'ESP32_004',
                'name' => 'Laut Biru',
                'owner' => 'Pak Darmawan',
                'registration_number' => 'IDN-RIU-2024-004',
                'lat' => 1.5350,    // Northeast area
                'lon' => 102.3000,
            ],
            [
                'device_id' => 'ESP32_005',
                'name' => 'Mutiara Laut',
                'owner' => 'Pak Eko',
                'registration_number' => 'IDN-RIU-2024-005',
                'lat' => 1.4950,    // Southeast area
                'lon' => 102.2650,
            ],
        ];

        foreach ($boats as $boatData) {
            $boat = Boat::create([
                'device_id' => $boatData['device_id'],
                'name' => $boatData['name'],
                'owner' => $boatData['owner'],
                'registration_number' => $boatData['registration_number'],
                'is_active' => true,
            ]);

            // Create recent position data (last 30 minutes, every 5 seconds)
            $now = Carbon::now();
            for ($i = 360; $i >= 0; $i--) {
                $timestamp = $now->copy()->subSeconds($i * 5);

                // Simulate movement
                $latOffset = sin($i * 0.1) * 0.001;
                $lonOffset = cos($i * 0.1) * 0.001;

                // Simulate tilt (occasional larger tilts)
                $baseTilt = sin($i * 0.3) * 5;
                $randomTilt = rand(-3, 3);

                // Every 50 iterations, add a larger tilt event
                if ($i % 50 === 0 && rand(0, 1) === 1) {
                    $randomTilt = rand(15, 25) * (rand(0, 1) ? 1 : -1);
                }

                BoatPosition::create([
                    'boat_id' => $boat->id,
                    'latitude' => $boatData['lat'] + $latOffset,
                    'longitude' => $boatData['lon'] + $lonOffset,
                    'altitude' => rand(0, 5) / 10,
                    'speed' => rand(20, 80) / 10, // 2-8 knots
                    'heading' => (360 + (45 * sin($i * 0.05))) % 360,
                    'satellites' => rand(6, 12),
                    'recorded_at' => $timestamp,
                ]);

                BoatTilt::create([
                    'boat_id' => $boat->id,
                    'roll' => $baseTilt + $randomTilt,
                    'pitch' => ($baseTilt * 0.5) + rand(-2, 2),
                    'yaw' => (360 + (45 * sin($i * 0.05))) % 360,
                    'acc_x' => sin($baseTilt * M_PI / 180),
                    'acc_y' => sin(($baseTilt * 0.5) * M_PI / 180),
                    'acc_z' => cos($baseTilt * M_PI / 180),
                    'recorded_at' => $timestamp,
                ]);
            }

            $this->command->info("Created boat: {$boat->name} with position and tilt data");
        }

        $this->command->info('');
        $this->command->info('Demo data created successfully!');
        $this->command->info('5 boats with 30 minutes of tracking data each.');
    }
}
