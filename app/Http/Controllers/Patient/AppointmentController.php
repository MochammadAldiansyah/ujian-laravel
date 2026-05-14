<?php

namespace App\Http\Controllers\Patient;

use App\Enums\AppointmentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * Display patient's appointments.
     */
    public function index(): View
    {
        $appointments = Appointment::with(['doctor', 'schedule'])
            ->where('patient_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('patient.appointments.index', compact('appointments'));
    }

    /**
     * Show the form for booking a new appointment.
     */
    public function create(Request $request): View
    {
        $doctors = User::where('role', UserRole::Doctor)
            ->with('doctorProfile.schedules')
            ->get();

        $selectedDoctor = null;
        $schedules = collect();

        if ($request->filled('doctor_id')) {
            $selectedDoctor = User::where('role', UserRole::Doctor)
                ->with('doctorProfile.schedules')
                ->findOrFail($request->doctor_id);

            $schedules = $selectedDoctor->doctorProfile?->schedules()
                ->where('is_available', true)
                ->get() ?? collect();
        }

        return view('patient.appointments.create', compact('doctors', 'selectedDoctor', 'schedules'));
    }

    /**
     * Store a new appointment.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'doctor_id'        => ['required', 'exists:users,id'],
            'schedule_id'      => ['required', 'exists:doctor_schedules,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        // Calculate queue number
        $queueNumber = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->count() + 1;

        // Check max patients for the schedule
        $schedule = DoctorSchedule::findOrFail($validated['schedule_id']);
        if ($queueNumber > $schedule->max_patients) {
            return back()->withErrors(['schedule_id' => 'This schedule slot is fully booked.'])->withInput();
        }

        Appointment::create([
            'patient_id'       => auth()->id(),
            'doctor_id'        => $validated['doctor_id'],
            'schedule_id'      => $validated['schedule_id'],
            'appointment_date' => $validated['appointment_date'],
            'notes'            => $validated['notes'] ?? null,
            'queue_number'     => $queueNumber,
            'status'           => AppointmentStatus::Pending,
        ]);

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment booked successfully. Your queue number is #' . $queueNumber);
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment): View
    {
        abort_if($appointment->patient_id !== auth()->id(), 403);

        $appointment->load(['doctor.doctorProfile', 'schedule', 'consultation']);

        return view('patient.appointments.show', compact('appointment'));
    }
}
