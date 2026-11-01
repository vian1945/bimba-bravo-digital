<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'class_id',
        'tutor_id',
        'title',
        'slug',
        'subject',
        'category',
        'description',
        'file_path',
        'file_type',
        'external_link',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function bimbaClass(): BelongsTo
    {
        return $this->belongsTo(BimbaClass::class, 'class_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function getCategoryBadgeAttribute(): string
    {
        return match ($this->category) {
            'modul' => '<span class="badge bg-primary"><i class="bi bi-book me-1"></i>Modul</span>',
            'lembar_kerja' => '<span class="badge bg-success"><i class="bi bi-file-earmark-text me-1"></i>Lembar Kerja</span>',
            'video' => '<span class="badge bg-danger"><i class="bi bi-play-circle me-1"></i>Video</span>',
            'panduan' => '<span class="badge bg-info text-dark"><i class="bi bi-compass me-1"></i>Panduan</span>',
            default => '<span class="badge bg-secondary">Materi</span>',
        };
    }
}
