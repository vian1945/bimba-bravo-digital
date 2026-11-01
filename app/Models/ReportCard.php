<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'academic_period',
        'title',
        'summary',
        'attendance_summary',
        'achievements',
        'tutor_notes',
        'file_path',
        'status',
        'published_at',
    ];

    protected $casts = [
        'attendance_summary' => 'array',
        'published_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
