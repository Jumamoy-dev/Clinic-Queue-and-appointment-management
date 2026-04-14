<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $doctors = Doctor::all();
        $patients = Patient::all();
        
        $statuses = ['scheduled', 'waiting', 'in-progress', 'completed', 'cancelled'];
        
        for ($i = 0; $i < 15; $i++) {
            Appointment::create([
                'doctor_id' => $doctors->random()->id,
                'patient_id' => $patients->random()->id,
                'appointment_time' => $faker->dateTimeBetween('now', '+30 days'),
                'status' => $faker->randomElement($statuses),
                'notes' => $faker->sentence(),
            ]);
        }
    }
}