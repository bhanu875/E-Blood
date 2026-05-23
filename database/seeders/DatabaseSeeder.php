<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\BloodInventory;
use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Hospital;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ─────────────────────────────────────
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@eblood.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '9999999999',
        ]);

        // ── Hospitals ─────────────────────────────────
        $hospitalData = [
            ['name' => 'City General Hospital', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'lat' => 19.0760, 'lng' => 72.8777],
            ['name' => 'Apollo Blood Bank', 'city' => 'Delhi', 'state' => 'Delhi', 'lat' => 28.6139, 'lng' => 77.2090],
            ['name' => 'Fortis Hospital', 'city' => 'Bangalore', 'state' => 'Karnataka', 'lat' => 12.9716, 'lng' => 77.5946],
            ['name' => 'AIIMS Blood Centre', 'city' => 'Chennai', 'state' => 'Tamil Nadu', 'lat' => 13.0827, 'lng' => 80.2707],
            ['name' => 'Max Healthcare', 'city' => 'Hyderabad', 'state' => 'Telangana', 'lat' => 17.3850, 'lng' => 78.4867],
        ];

        $hospitals = [];
        foreach ($hospitalData as $h) {
            $user = User::create([
                'name' => $h['name'],
                'email' => Str::slug($h['name']) . '@eblood.com',
                'password' => Hash::make('password'),
                'role' => 'hospital',
                'phone' => '9' . rand(100000000, 999999999),
            ]);

            $hospitals[] = Hospital::create([
                'user_id' => $user->id,
                'hospital_name' => $h['name'],
                'license_number' => 'LIC-' . strtoupper(Str::random(8)),
                'address' => rand(1, 999) . ' Main Road',
                'city' => $h['city'],
                'state' => $h['state'],
                'latitude' => $h['lat'],
                'longitude' => $h['lng'],
                'contact_number' => '9' . rand(100000000, 999999999),
                'emergency_number' => '108',
                'operating_hours' => '24/7',
                'is_blood_bank' => true,
            ]);
        }

        // Seed blood inventory for each hospital
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        foreach ($hospitals as $hospital) {
            foreach ($bloodGroups as $bg) {
                BloodInventory::create([
                    'hospital_id' => $hospital->id,
                    'blood_group' => $bg,
                    'units_available' => rand(0, 30),
                    'units_reserved' => rand(0, 5),
                    'last_updated_at' => now(),
                ]);
            }
        }

        // ── Donors ────────────────────────────────────
        $donorNames = [
            'Rahul Sharma', 'Priya Patel', 'Amit Kumar', 'Sneha Reddy',
            'Vikram Singh', 'Anita Desai', 'Rajesh Gupta', 'Meera Nair',
            'Suresh Iyer', 'Kavitha Rajan', 'Arjun Mehta', 'Deepa Krishnan',
            'Rohit Verma', 'Pooja Agarwal', 'Karan Malhotra',
        ];

        $genders = ['male', 'female'];
        $cities = [
            ['city' => 'Mumbai', 'state' => 'Maharashtra', 'lat' => 19.0760, 'lng' => 72.8777],
            ['city' => 'Delhi', 'state' => 'Delhi', 'lat' => 28.6139, 'lng' => 77.2090],
            ['city' => 'Bangalore', 'state' => 'Karnataka', 'lat' => 12.9716, 'lng' => 77.5946],
            ['city' => 'Chennai', 'state' => 'Tamil Nadu', 'lat' => 13.0827, 'lng' => 80.2707],
            ['city' => 'Hyderabad', 'state' => 'Telangana', 'lat' => 17.3850, 'lng' => 78.4867],
        ];

        $donors = [];
        foreach ($donorNames as $index => $name) {
            $city = $cities[$index % count($cities)];
            $gender = $genders[$index % 2];

            $user = User::create([
                'name' => $name,
                'email' => Str::slug($name) . '@eblood.com',
                'password' => Hash::make('password'),
                'role' => 'donor',
                'phone' => '9' . rand(100000000, 999999999),
            ]);

            $donors[] = Donor::create([
                'user_id' => $user->id,
                'blood_group' => $bloodGroups[array_rand($bloodGroups)],
                'latitude' => $city['lat'] + (rand(-100, 100) / 1000),
                'longitude' => $city['lng'] + (rand(-100, 100) / 1000),
                'address' => rand(1, 999) . ' Street',
                'city' => $city['city'],
                'state' => $city['state'],
                'last_donation_date' => Carbon::now()->subDays(rand(30, 200)),
                'is_available' => rand(0, 1),
                'gender' => $gender,
                'total_donations' => rand(0, 20),
                'reputation_score' => rand(0, 100),
                'last_active_at' => Carbon::now()->subHours(rand(1, 72)),
            ]);
        }

        // ── Receivers ─────────────────────────────────
        $receiver = User::create([
            'name' => 'Patient Demo',
            'email' => 'patient@eblood.com',
            'password' => Hash::make('password'),
            'role' => 'receiver',
            'phone' => '9' . rand(100000000, 999999999),
        ]);

        // ── Sample Blood Requests ─────────────────────
        $urgencies = ['normal', 'urgent', 'critical'];
        for ($i = 0; $i < 8; $i++) {
            $city = $cities[array_rand($cities)];
            BloodRequest::create([
                'user_id' => $receiver->id,
                'hospital_id' => $hospitals[array_rand($hospitals)]->id,
                'blood_group' => $bloodGroups[array_rand($bloodGroups)],
                'units_needed' => rand(1, 5),
                'urgency' => $urgencies[array_rand($urgencies)],
                'status' => ['pending', 'pending', 'fulfilled', 'cancelled'][rand(0, 3)],
                'patient_name' => 'Patient ' . ($i + 1),
                'latitude' => $city['lat'],
                'longitude' => $city['lng'],
                'contact_number' => '9' . rand(100000000, 999999999),
                'is_emergency' => $i < 2,
            ]);
        }

        // ── Sample Donations ──────────────────────────
        foreach (array_slice($donors, 0, 5) as $donor) {
            Donation::create([
                'donor_id' => $donor->id,
                'hospital_id' => $hospitals[array_rand($hospitals)]->id,
                'blood_group' => $donor->blood_group,
                'units' => 1,
                'status' => 'completed',
                'donation_date' => Carbon::now()->subDays(rand(10, 100)),
            ]);
        }

        echo "✅ Seeded: 1 admin, " . count($hospitals) . " hospitals, " . count($donors) . " donors, 1 receiver, 8 requests, 5 donations\n";
    }
}
