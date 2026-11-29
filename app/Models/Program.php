<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'level_name',
        'short_description',
        'full_description',
        'registration_fee',
        'monthly_fee',
        'facilities',
        'sessions_per_week',
        'session_duration_minutes',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'registration_fee' => 'decimal:2',
        'monthly_fee' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(BimbaClass::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(LearningMaterial::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function getFacilitiesListAttribute(): array
    {
        if (empty($this->facilities)) {
            return [];
        }

        return array_filter(array_map('trim', explode("\n", str_replace("\r", '', $this->facilities))));
    }

    public function getRegistrationFeeLabelAttribute(): string
    {
        return $this->registration_fee === null ? 'Hubungi admin' : ($this->registration_fee > 0 ? 'Rp '.number_format($this->registration_fee, 0, ',', '.') : 'Gratis');
    }

    public function getMonthlyFeeLabelAttribute(): string
    {
        return $this->monthly_fee === null ? 'Hubungi admin' : 'Rp '.number_format($this->monthly_fee, 0, ',', '.');
    }
}
