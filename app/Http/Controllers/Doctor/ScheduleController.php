<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\DayOfWeek;
use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Display the doctor's schedule.
     */
    public function index(): View
    {
        $profile = auth()->user()->doctorProfile;

        $schedules = $profile
            ? $profile->schedules()->orderByRaw("FIELD(day_of_week, 'monday','tuesday','wednesday','thursday','friday','saturday','sunday')")->get()
            : collect();

        $daysOfWeek = DayOfWeek::cases();

        return view('doctor.schedules.index', compact('schedules', 'daysOfWeek'));
    }

    /**
     * Store a new schedule slot.
     */
    public function store(Request $request): RedirectResponse
    {
        $profile = auth()->user()->doctorProfile;
        abort_if(! $profile, 403, 'Doctor profile not found.');

        $validated = $request->validate([
            'day_of_week'  => ['required', Rule::enum(DayOfWeek::class)],
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'max_patients' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $validated['doctor_profile_id'] = $profile->id;

        DoctorSchedule::create($validated);

        return redirect()->route('doctor.schedules.index')
            ->with('success', 'Schedule added successfully.');
    }

    /**
     * Update a schedule slot.
     */
    public function update(Request $request, DoctorSchedule $schedule): RedirectResponse
    {
        abort_if($schedule->doctor_profile_id !== auth()->user()->doctorProfile?->id, 403);

        $validated = $request->validate([
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'max_patients' => ['required', 'integer', 'min:1', 'max:100'],
            'is_available' => ['boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available', true);

        $schedule->update($validated);

        return redirect()->route('doctor.schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    /**
     * Remove a schedule slot.
     */
    public function destroy(DoctorSchedule $schedule): RedirectResponse
    {
        abort_if($schedule->doctor_profile_id !== auth()->user()->doctorProfile?->id, 403);

        $schedule->delete();

        return redirect()->route('doctor.schedules.index')
            ->with('success', 'Schedule removed.');
    }
}
