<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\View\View;

class MedicalRecordController extends Controller
{
    /**
     * Display the patient's medical records summary.
     */
    public function index(): View
    {
        $patient = auth()->user();

        $prescriptions = Prescription::with(['doctor', 'items.medicine', 'consultation'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate(10);

        $appointmentHistory = Appointment::with('doctor')
            ->where('patient_id', $patient->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('patient.records.index', compact('prescriptions', 'appointmentHistory'));
    }
}
