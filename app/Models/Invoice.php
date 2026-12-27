<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'user_id',
        'student_id',
        'program_id',
        'product_id',
        'type',
        'title',
        'amount',
        'period_month',
        'due_date',
        'status',
        'payment_method',
        'midtrans_transaction_id',
        'qr_string',
        'qr_image_url',
        'paid_at',
        'gateway_status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentAttempts(): HasMany
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        if (in_array($this->gateway_status, ['refund', 'partial_refund'])) {
            return '<span class="badge bg-info text-dark">'.($this->gateway_status === 'refund' ? 'Dana dikembalikan' : 'Dana dikembalikan sebagian').'</span>';
        }

        return match ($this->status) {
            'paid' => '<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>',
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Menunggu Pembayaran</span>',
            'unpaid' => '<span class="badge bg-secondary"><i class="bi bi-hourglass me-1"></i>Belum Dibayar</span>',
            'expired' => '<span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i>Kedaluwarsa</span>',
            'cancelled' => '<span class="badge bg-dark"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>',
            default => '<span class="badge bg-light text-dark">-</span>',
        };
    }
}
