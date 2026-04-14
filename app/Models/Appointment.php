<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id', 'patient_id', 'appointment_time', 'status', 'notes', 'queue_number'
    ];

    protected $casts = [
        'appointment_time' => 'datetime',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function updateQueueNumber()
    {
        $sameTimeAppointments = Appointment::where('appointment_time', $this->appointment_time)
            ->where('id', '!=', $this->id)
            ->orderBy('created_at')
            ->get();

        $this->queue_number = $sameTimeAppointments->count() + 1;
        $this->save();
    }
}