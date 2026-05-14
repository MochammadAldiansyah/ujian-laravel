<?php

namespace App\Models;

use App\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_profile_id',
        'day_of_week',
        'start_time',
        'end_time',
        'max_patients',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week'  => DayOfWeek::class,
            'is_available' => 'boolean',
            'max_patients' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    /**
     * The doctor profile that owns this schedule.
     */
    public function doctorProfile(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class);
    }

    /**
     * Appointments linked to this schedule slot.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'schedule_id');
    }
}
