<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_doctors(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $createResponse = $this->actingAs($admin)->post(route('doctors.store'), [
            'name' => 'Dr. Alice',
            'specialty' => 'Cardiology',
            'email' => 'alice@example.com',
            'phone' => '1234567890',
        ]);

        $createResponse->assertRedirect(route('doctors.index'));
        $doctor = Doctor::where('email', 'alice@example.com')->firstOrFail();
        $this->assertSame('Dr. Alice', $doctor->name);

        $updateResponse = $this->actingAs($admin)->put(route('doctors.update', $doctor), [
            'name' => 'Dr. Alice Updated',
            'specialty' => 'Neurology',
            'email' => 'alice.updated@example.com',
            'phone' => '0987654321',
        ]);

        $updateResponse->assertRedirect(route('doctors.index'));
        $doctor->refresh();
        $this->assertSame('Dr. Alice Updated', $doctor->name);
        $this->assertSame('Neurology', $doctor->specialty);
        $this->assertSame('alice.updated@example.com', $doctor->email);
    }

    public function test_admin_can_delete_doctor_and_related_appointments_are_cascaded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $doctor = Doctor::create([
            'name' => 'Dr. Bob',
            'specialty' => 'General Medicine',
            'email' => 'bob@example.com',
            'phone' => null,
        ]);
        $patient = Patient::create([
            'name' => 'Patient A',
            'email' => 'patienta@example.com',
            'phone' => '1111111111',
            'date_of_birth' => '1990-01-01',
            'address' => 'Street 1',
        ]);

        $appointment = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'appointment_time' => now()->addDay(),
            'status' => 'scheduled',
            'notes' => null,
            'queue_number' => null,
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('doctors.destroy', $doctor));

        $deleteResponse->assertRedirect(route('doctors.index'));
        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id]);
        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }

    public function test_admin_can_crud_patients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $createResponse = $this->actingAs($admin)->post(route('patients.store'), [
            'name' => 'Patient B',
            'email' => 'patientb@example.com',
            'phone' => '2222222222',
            'date_of_birth' => '1992-02-02',
            'address' => 'Street 2',
        ]);

        $createResponse->assertRedirect(route('patients.index'));
        $patient = Patient::where('email', 'patientb@example.com')->firstOrFail();
        $this->assertSame('Patient B', $patient->name);

        $updateResponse = $this->actingAs($admin)->put(route('patients.update', $patient), [
            'name' => 'Patient B Updated',
            'email' => 'patientb.updated@example.com',
            'phone' => '3333333333',
            'date_of_birth' => '1993-03-03',
            'address' => 'Street 3',
        ]);

        $updateResponse->assertRedirect(route('patients.index'));
        $patient->refresh();
        $this->assertSame('Patient B Updated', $patient->name);
        $this->assertSame('patientb.updated@example.com', $patient->email);
        $this->assertSame('3333333333', $patient->phone);
    }

    public function test_admin_can_delete_patient_and_related_appointments_are_cascaded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $doctor = Doctor::create([
            'name' => 'Dr. Carol',
            'specialty' => 'Pediatrics',
            'email' => 'carol@example.com',
            'phone' => '4444444444',
        ]);
        $patient = Patient::create([
            'name' => 'Patient C',
            'email' => 'patientc@example.com',
            'phone' => '5555555555',
            'date_of_birth' => null,
            'address' => null,
        ]);

        $appointment = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
            'appointment_time' => now()->addDays(2),
            'status' => 'scheduled',
            'notes' => null,
            'queue_number' => null,
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('patients.destroy', $patient));

        $deleteResponse->assertRedirect(route('patients.index'));
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }
}
