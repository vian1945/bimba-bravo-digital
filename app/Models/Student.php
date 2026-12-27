<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    public function getRegistrationWhatsappUrlAttribute(): ?string
    {
        $phone = preg_replace('/\D/', '', (string) Setting::get('institution_whatsapp', config('bimba.profile.institution_whatsapp')));
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }
        if (! preg_match('/\A62\d{8,13}\z/', $phone)) {
            return null;
        }
        $message = "Halo Admin BIMBA BRAVO, saya ingin mengonfirmasi pendaftaran.\nKode pendaftaran: ".$this->registration_number."\nNama siswa: ".$this->full_name."\nProgram: ".($this->program?->name ?? '-')."\nMohon informasi proses verifikasi selanjutnya. Terima kasih.";
        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }

    use HasFactory;

    protected $fillable = [
        'parent_id',
        'private_photo',
        'import_reference',
        'guardian_is_fictional',
        'program_id',
        'class_id',
        'registration_number',
        'student_nis',
        'full_name',
        'nickname',
        'gender',
        'birth_place',
        'birth_date',
        'school_origin',
        'school_grade',
        'learning_mode',
        'notes',
        'status',
        'enrolled_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'enrolled_at' => 'date',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function bimbaClass(): BelongsTo
    {
        return $this->belongsTo(BimbaClass::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(LearningProgress::class);
    }

    public function reportCards(): HasMany
    {
        return $this->hasMany(ReportCard::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => 'Belum diisi',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Menunggu</span>',
            'active' => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Aktif</span>',
            'inactive' => '<span class="badge bg-secondary"><i class="bi bi-pause-circle me-1"></i>Nonaktif</span>',
            'graduated' => '<span class="badge bg-info text-dark"><i class="bi bi-mortarboard me-1"></i>Lulus</span>',
            default => '<span class="badge bg-light text-dark">Unknown</span>',
        };
    }
}
