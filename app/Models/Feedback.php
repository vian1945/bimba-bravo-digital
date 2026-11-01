<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'category',
        'subject',
        'message',
        'status',
        'admin_reply',
        'replied_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'selesai' => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Selesai</span>',
            'diproses' => '<span class="badge bg-warning text-dark"><i class="bi bi-gear-wide me-1"></i>Diproses</span>',
            'baru' => '<span class="badge bg-primary"><i class="bi bi-envelope-exclamation me-1"></i>Baru</span>',
            default => '<span class="badge bg-secondary">-</span>',
        };
    }
}
