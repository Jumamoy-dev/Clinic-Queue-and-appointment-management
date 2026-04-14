<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['appointments' => function($query) {
            $query->whereIn('status', ['waiting', 'in-progress', 'completed'])
                  ->orderByRaw("
                      CASE
                          WHEN status = 'in-progress' THEN 0
                          WHEN status = 'waiting' THEN 1
                          WHEN status = 'completed' THEN 2
                          ELSE 3
                      END
                  ")
                  ->orderByRaw("CASE WHEN status = 'completed' THEN updated_at END ASC")
                  ->orderBy('appointment_time')
                  ->with('patient') 
                  ->orderBy('created_at');
        }])->get();

        return Inertia::render('Queue/Index', [
            'doctors' => $doctors,
            'queueStats' => [
                'total_waiting' => Appointment::where('status', 'waiting')->count(),
                'total_in_progress' => Appointment::where('status', 'in-progress')->count(),
                'total_completed_today' => Appointment::where('status', 'completed')
                    ->whereDate('updated_at', today())->count(),
            ]
        ]);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $request->validate([
            'status' => 'required|in:scheduled,waiting,in-progress,completed,cancelled'
        ]);

        DB::transaction(function () use ($request, $appointment) {
            $appointment->update(['status' => $request->status]);

            // Only one active in-progress appointment per doctor.
            // If one patient is marked in-progress, others still in queue become waiting.
            if ($request->status === 'in-progress') {
                Appointment::where('doctor_id', $appointment->doctor_id)
                    ->where('id', '!=', $appointment->id)
                    ->whereIn('status', ['waiting', 'in-progress'])
                    ->update(['status' => 'waiting']);
            }
        });
        
        return redirect()->back()->with('success', 'Queue status updated!');
    }

    public function callNext(Doctor $doctor)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $result = DB::transaction(function () use ($doctor) {
            $currentInProgress = Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'in-progress')
                ->orderBy('appointment_time')
                ->orderBy('created_at')
                ->first();

            if ($currentInProgress) {
                $currentInProgress->update(['status' => 'completed']);
            }

            // Reset any other active queue entries so only the next turn becomes in-progress.
            Appointment::where('doctor_id', $doctor->id)
                ->whereIn('status', ['waiting', 'in-progress'])
                ->update(['status' => 'waiting']);

            $nextAppointment = Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'waiting')
                ->orderBy('appointment_time')
                ->orderBy('created_at')
                ->first();

            if ($nextAppointment) {
                $nextAppointment->update(['status' => 'in-progress']);
            }

            return [
                'completed' => $currentInProgress,
                'next' => $nextAppointment,
            ];
        });

        if ($result['next']) {
            return redirect()->back()->with('success', "Called next patient: {$result['next']->patient->name}");
        }

        if ($result['completed']) {
            return redirect()->back()->with('success', 'Current patient marked as completed. No more waiting patients.');
        }

        return redirect()->back()->with('error', 'No waiting patients found for this doctor.');
    }
}
