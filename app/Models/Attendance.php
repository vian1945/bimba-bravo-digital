<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'student_id',
        'tutor_id',
        'date',
        'status',
        'notes',
        'correction_note',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'hadir' => '<span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Hadir</span>',
            'izin' => '<span class="badge bg-info text-dark"><i class="bi bi-info-circle me-1"></i>Izin</span>',
            'sakit' => '<span class="badge bg-warning text-dark"><i class="bi bi-heart-pulse me-1"></i>Sakit</span>',
            'alpa' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Alpa</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
