<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientQueueController extends Controller
{
    /**
     * Display the patient queue for today.
     */
    public function index(Request $request): View
    {
        $doctor = auth()->user();
        $date   = $request->input('date', today()->toDateString());

        $queue = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', [
                AppointmentStatus::Pending,
                AppointmentStatus::Confirmed,
                AppointmentStatus::Completed,
            ])
            ->orderBy('queue_number')
            ->paginate(20);

        return view('doctor.queue.index', compact('queue', 'date'));
    }
}
