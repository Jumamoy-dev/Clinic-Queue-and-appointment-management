<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    private function currentUserPatient(bool $createIfMissing = false): ?Patient
    {
        $user = auth()->user();

        if (!$user || $user->isAdmin()) {
            return null;
        }

        $patient = Patient::where('email', $user->email)->first();

        if ($patient || !$createIfMissing) {
            return $patient;
        }

        return Patient::create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => 'N/A',
        ]);
    }

    private function ensureUserCanAccessAppointment(Appointment $appointment): void
    {
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            return;
        }

        $patient = $this->currentUserPatient();
        abort_unless($patient && (int) $appointment->patient_id === (int) $patient->id, 403);
    }

    private function isDoctorSlotAvailable(int $doctorId, string $appointmentTime, ?int $ignoreAppointmentId = null): bool
    {
        return !Appointment::query()
            ->where('doctor_id', $doctorId)
            ->where('appointment_time', $appointmentTime)
            ->where('status', '!=', 'cancelled')
            ->when($ignoreAppointmentId, fn ($query) => $query->where('id', '!=', $ignoreAppointmentId))
            ->exists();
    }

    public function index()
    {
        $user = auth()->user();
        $patient = $this->currentUserPatient();

        $appointments = Appointment::with(['doctor', 'patient'])
            ->when($user && !$user->isAdmin(), function ($query) use ($patient) {
                if ($patient) {
                    $query->where('patient_id', $patient->id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->orderBy('appointment_time', 'desc')
            ->paginate(10);
        
        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments,
        ]);
    }

    public function create()
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $patient = $this->currentUserPatient(true);

        return Inertia::render('Appointments/Create', [
            'doctors' => Doctor::all(),
            'patients' => $isAdmin ? Patient::all() : [],
            'isAdmin' => $isAdmin,
            'currentPatient' => $patient,
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $currentPatient = $this->currentUserPatient(true);

        $validated = $request->validate(array_merge([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_time' => 'required|date',
            'notes' => 'nullable|string',
        ], $isAdmin ? [
            'patient_id' => 'required|exists:patients,id',
        ] : []));

        if (!$isAdmin) {
            $validated['patient_id'] = $currentPatient->id;
        }

        $validated['appointment_time'] = Carbon::parse($validated['appointment_time'])->format('Y-m-d H:i:s');

        if (!$this->isDoctorSlotAvailable((int) $validated['doctor_id'], $validated['appointment_time'])) {
            return back()
                ->withErrors(['appointment_time' => 'This time slot is no longer available for the selected doctor.'])
                ->withInput();
        }

        $validated['status'] = 'waiting';
        Appointment::create($validated);
        
        return redirect()->route('appointments.index')->with('success', 'Appointment created successfully!');
    }

    public function edit(Appointment $appointment)
    {
        $this->ensureUserCanAccessAppointment($appointment);

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        return Inertia::render('Appointments/Edit', [
            'appointment' => $appointment->load(['doctor', 'patient']),
            'doctors' => Doctor::all(),
            'patients' => $isAdmin ? Patient::all() : [],
            'isAdmin' => $isAdmin,
        ]);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->ensureUserCanAccessAppointment($appointment);

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $currentPatient = $this->currentUserPatient(true);

        $originalDoctorId = (int) $appointment->doctor_id;
        $originalTime = Carbon::parse($appointment->appointment_time)->format('Y-m-d H:i:s');

        $validated = $request->validate(array_merge([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_time' => 'required|date',
            'status' => 'required|in:scheduled,waiting,in-progress,completed,cancelled',
            'notes' => 'nullable|string',
        ], $isAdmin ? [
            'patient_id' => 'required|exists:patients,id',
        ] : []));

        if (!$isAdmin) {
            $validated['patient_id'] = $currentPatient->id;
        }

        $validated['appointment_time'] = Carbon::parse($validated['appointment_time'])->format('Y-m-d H:i:s');

        $doctorOrTimeChanged = ((int) $validated['doctor_id'] !== $originalDoctorId) || ($validated['appointment_time'] !== $originalTime);

        if ($doctorOrTimeChanged && !$this->isDoctorSlotAvailable((int) $validated['doctor_id'], $validated['appointment_time'], $appointment->id)) {
            return back()
                ->withErrors(['appointment_time' => 'This time slot is no longer available for the selected doctor.'])
                ->withInput();
        }

        $appointment->update($validated);
        
        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $this->ensureUserCanAccessAppointment($appointment);

        $appointment->delete();
        
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully!');
    }
}
