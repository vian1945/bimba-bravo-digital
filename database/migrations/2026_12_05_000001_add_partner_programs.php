<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('category', 30)->change();
            $table->integer('sessions_per_week')->nullable()->default(null)->change();
            $table->integer('session_duration_minutes')->nullable()->default(null)->change();
        });
        foreach (['owner_name' => 'Sukhriyatun Fitriyah, S.KM., M.K.M.', 'owner_bio' => 'Dosen Fakultas Kesehatan Masyarakat di Universitas Wiralodra.'] as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value]);
        }
        foreach ([['program-smp', 'Program SMP', 'smp', 'Siswa SMP', 165000], ['privat-sd', 'Program Privat SD', 'privat_sd', 'Siswa SD', 350000]] as [$slug, $name, $category, $level, $fee]) {
            if (!DB::table('programs')->where('slug', $slug)->exists()) {
                DB::table('programs')->insert([
                    'slug' => $slug, 'name' => $name, 'category' => $category, 'level_name' => $level,
                    'short_description' => $name.'. Hubungi admin untuk jadwal dan informasi pendaftaran.',
                    'full_description' => $name.'. SPP Rp'.number_format($fee, 0, ',', '.').'/bulan. Jadwal dan ketentuan pendaftaran dikonfirmasi melalui admin.',
                    'monthly_fee' => $fee, 'registration_fee' => null,
                    'sessions_per_week' => null, 'session_duration_minutes' => null,
                    'is_active' => true, 'is_featured' => true, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Preserve program records and any linked students or transactions.
    }
};
