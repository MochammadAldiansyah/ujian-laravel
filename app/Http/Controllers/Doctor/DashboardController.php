<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Enums\AppointmentStatus;
use App\Enums\ConsultationStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the doctor dashboard.
     */
    public function index(): View
    {
        $doctor = auth()->user();

        $stats = [
            'todayAppointments'   => Appointment::where('doctor_id', $doctor->id)->today()->count(),
            'pendingAppointments' => Appointment::where('doctor_id', $doctor->id)->pending()->count(),
            'activeConsultations' => Consultation::where('doctor_id', $doctor->id)->active()->count(),
            'completedToday'      => Appointment::where('doctor_id', $doctor->id)
                ->today()
                ->where('status', AppointmentStatus::Completed)
                ->count(),
            'todayQueue'          => Appointment::with('patient')
                ->where('doctor_id', $doctor->id)
                ->today()
                ->whereIn('status', [AppointmentStatus::Pending, AppointmentStatus::Confirmed])
                ->orderBy('queue_number')
                ->limit(5)
                ->get(),
        ];

        return view('doctor.dashboard', compact('stats'));
    }
}
