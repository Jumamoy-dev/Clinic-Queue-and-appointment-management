<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Sarah Johnson', 'specialty' => 'Cardiology', 'email' => 'sarah.johnson@clinic.com', 'phone' => '555-0101'],
            ['name' => 'Dr. Michael Chen', 'specialty' => 'Dermatology', 'email' => 'michael.chen@clinic.com', 'phone' => '555-0102'],
            ['name' => 'Dr. Emily Rodriguez', 'specialty' => 'Pediatrics', 'email' => 'emily.rodriguez@clinic.com', 'phone' => '555-0103'],
            ['name' => 'Dr. James Wilson', 'specialty' => 'Orthopedics', 'email' => 'james.wilson@clinic.com', 'phone' => '555-0104'],
            ['name' => 'Dr. Lisa Brown', 'specialty' => 'Neurology', 'email' => 'lisa.brown@clinic.com', 'phone' => '555-0105'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::updateOrCreate(
                ['email' => $doctor['email']],
                $doctor
            );
        }
    }
}
