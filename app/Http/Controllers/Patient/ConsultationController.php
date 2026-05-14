<?php

namespace App\Http\Controllers\Patient;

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
     * Display patient's consultations.
     */
    public function index(): View
    {
        $consultations = Consultation::with('doctor')
            ->where('patient_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('patient.consultations.index', compact('consultations'));
    }

    /**
     * Display the consultation chat room.
     */
    public function show(Consultation $consultation): View
    {
        abort_if($consultation->patient_id !== auth()->id(), 403);

        $consultation->load(['doctor', 'messages.sender', 'prescriptions.items.medicine']);

        // Mark unread messages as read
        $consultation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('patient.consultations.show', compact('consultation'));
    }

    /**
     * Send a message in the consultation.
     */
    public function sendMessage(Request $request, Consultation $consultation): RedirectResponse
    {
        abort_if($consultation->patient_id !== auth()->id(), 403);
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

        return redirect()->route('patient.consultations.show', $consultation)
            ->with('success', 'Message sent.');
    }
}
