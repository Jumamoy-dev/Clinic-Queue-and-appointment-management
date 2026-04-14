<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'doctors' => \App\Models\Doctor::all(),
        ]);
    }
}