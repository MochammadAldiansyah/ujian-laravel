<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization',
        'license_number',
        'bio',
        'experience_years',
        'consultation_fee',
    ];

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'experience_years' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    /**
     * The user account for this doctor.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Weekly schedule slots.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
    }
}
