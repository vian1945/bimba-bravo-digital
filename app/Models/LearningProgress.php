<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningProgress extends Model
{
    use HasFactory;

    protected $table = 'learning_progress';

    protected $fillable = [
        'student_id',
        'tutor_id',
        'milestone_name',
        'category',
        'percentage',
        'status',
        'notes',
    ];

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
            'tercapai' => '<span class="badge bg-success"><i class="bi bi-check-all me-1"></i>Tercapai (Mastered)</span>',
            'proses' => '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Dalam Proses</span>',
            'belum' => '<span class="badge bg-secondary"><i class="bi bi-circle me-1"></i>Belum Dimulai</span>',
            default => '<span class="badge bg-light text-dark">-</span>',
        };
    }
}
