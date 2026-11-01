<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'tutor_id',
        'class_id',
        'assessment_type',
        'subject',
        'assessment_name',
        'score',
        'max_score',
        'assessment_date',
        'notes',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'assessment_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function bimbaClass(): BelongsTo
    {
        return $this->belongsTo(BimbaClass::class, 'class_id');
    }

    public function getPercentageAttribute(): float
    {
        if ($this->max_score <= 0) {
            return 0;
        }

        return round(($this->score / $this->max_score) * 100, 1);
    }

    public function getScoreGradeAttribute(): string
    {
        $pct = $this->percentage;
        if ($pct >= 90) {
            return 'A (Sangat Baik)';
        }
        if ($pct >= 80) {
            return 'B (Baik)';
        }
        if ($pct >= 70) {
            return 'C (Cukup)';
        }
        if ($pct >= 60) {
            return 'D (Kurang)';
        }

        return 'E (Perlu Bimbingan Khusus)';
    }
}
