<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Order;
use App\Models\Prescription;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the patient dashboard.
     */
    public function index(): View
    {
        $patient = auth()->user();

        $stats = [
            'upcomingAppointments' => Appointment::where('patient_id', $patient->id)
                ->upcoming()
                ->count(),
            'activeConsultations'  => Consultation::where('patient_id', $patient->id)
                ->active()
                ->count(),
            'totalOrders'          => Order::where('patient_id', $patient->id)->count(),
            'totalPrescriptions'   => Prescription::where('patient_id', $patient->id)->count(),
            'recentAppointments'   => Appointment::with('doctor')
                ->where('patient_id', $patient->id)
                ->latest()
                ->limit(5)
                ->get(),
            'recentPrescriptions'  => Prescription::with('doctor')
                ->where('patient_id', $patient->id)
                ->latest()
                ->limit(3)
                ->get(),
        ];

        return view('patient.dashboard', compact('stats'));
    }
}
