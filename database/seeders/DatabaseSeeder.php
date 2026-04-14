<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\DoctorSeeder;
use Database\Seeders\PatientSeeder;
use Database\Seeders\AppointmentSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DoctorSeeder::class,
            PatientSeeder::class,
            AppointmentSeeder::class,
            UserSeeder::class,
        ]);
    }
}