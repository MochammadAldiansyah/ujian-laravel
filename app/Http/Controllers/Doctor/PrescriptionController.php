<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    /**
     * Show the form for creating a prescription.
     */
    public function create(Request $request): View
    {
        $consultation = Consultation::with('patient')
            ->where('doctor_id', auth()->id())
            ->findOrFail($request->consultation_id);

        $medicines = Medicine::active()->inStock()->orderBy('name')->get();

        return view('doctor.prescriptions.create', compact('consultation', 'medicines'));
    }

    /**
     * Store a new prescription with items.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'consultation_id'         => ['required', 'exists:consultations,id'],
            'diagnosis'               => ['nullable', 'string'],
            'notes'                   => ['nullable', 'string'],
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.medicine_id'     => ['required', 'exists:medicines,id'],
            'items.*.dosage'          => ['required', 'string', 'max:255'],
            'items.*.frequency'       => ['required', 'string', 'max:255'],
            'items.*.duration'        => ['required', 'string', 'max:255'],
            'items.*.instructions'    => ['nullable', 'string'],
        ]);

        $consultation = Consultation::where('doctor_id', auth()->id())
            ->findOrFail($validated['consultation_id']);

        $prescription = Prescription::create([
            'consultation_id' => $consultation->id,
            'doctor_id'       => auth()->id(),
            'patient_id'      => $consultation->patient_id,
            'diagnosis'       => $validated['diagnosis'] ?? null,
            'notes'           => $validated['notes'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                ...$item,
            ]);
        }

        return redirect()->route('doctor.consultations.show', $consultation)
            ->with('success', 'Prescription created successfully.');
    }

    /**
     * Display the prescription.
     */
    public function show(Prescription $prescription): View
    {
        abort_if($prescription->doctor_id !== auth()->id(), 403);

        $prescription->load(['patient', 'items.medicine', 'consultation']);

        return view('doctor.prescriptions.show', compact('prescription'));
    }
}
