<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function availableSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date',
        ]);

        $doctor = Doctor::find($request->doctor_id);
        
        $bookedSlots = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('appointment_time', $request->date)
            ->where('status', '!=', 'cancelled')
            ->pluck('appointment_time')
            ->map(fn ($time) => Carbon::parse($time)->format('Y-m-d H:i:s'))
            ->toArray();

        // Generate available time slots (9 AM to 5 PM, 1-hour intervals)
        $availableSlots = [];
        $startTime = strtotime($request->date . ' 09:00:00');
        $endTime = strtotime($request->date . ' 17:00:00');

        for ($time = $startTime; $time <= $endTime; $time += 3600) {
            $slotTime = date('Y-m-d H:i:s', $time);
            if (!in_array($slotTime, $bookedSlots)) {
                $availableSlots[] = $slotTime;
            }
        }

        return response()->json([
            'doctor' => $doctor->name,
            'date' => $request->date,
            'available_slots' => $availableSlots,
        ]);
    }

    public function queueStats()
    {
        return response()->json([
            'waiting' => Appointment::where('status', 'waiting')->count(),
            'in_progress' => Appointment::where('status', 'in-progress')->count(),
            'completed_today' => Appointment::where('status', 'completed')
                ->whereDate('updated_at', today())->count(),
        ]);
    }
}
