<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\ConsultationStatus;
use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    /**
     * Display all consultations for this doctor.
     */
    public function index(): View
    {
        $consultations = Consultation::with('patient')
            ->where('doctor_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('doctor.consultations.index', compact('consultations'));
    }

    /**
     * Display the consultation chat room.
     */
    public function show(Consultation $consultation): View
    {
        abort_if($consultation->doctor_id !== auth()->id(), 403);

        $consultation->load(['patient', 'messages.sender']);

        // Mark unread messages as read
        $consultation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('doctor.consultations.show', compact('consultation'));
    }

    /**
     * Send a message in the consultation.
     */
    public function sendMessage(Request $request, Consultation $consultation): RedirectResponse
    {
        abort_if($consultation->doctor_id !== auth()->id(), 403);
        abort_if($consultation->status !== ConsultationStatus::Active, 403);

        $validated = $request->validate([
            'body'       => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:5120'],
        ]);

        $data = [
            'consultation_id' => $consultation->id,
            'sender_id'       => auth()->id(),
            'body'            => $validated['body'],
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        Message::create($data);

        return redirect()->route('doctor.consultations.show', $consultation)
            ->with('success', 'Message sent.');
    }

    /**
     * Update consultation status (complete/close).
     */
    public function update(Request $request, Consultation $consultation): RedirectResponse
    {
        abort_if($consultation->doctor_id !== auth()->id(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:completed,closed'],
        ]);

        $consultation->update([
            'status'   => $validated['status'],
            'ended_at' => now(),
        ]);

        return redirect()->route('doctor.consultations.index')
            ->with('success', 'Consultation ' . $validated['status'] . '.');
    }
}
