<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Profil Orang Tua
        Schema::create('parent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('address')->nullable();
            $table->string('occupation')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->timestamps();
        });

        // 2. Data Tutor
        Schema::create('tutors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nip')->unique();
            $table->text('bio')->nullable();
            $table->string('education')->nullable();
            $table->string('specializations')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Program Bimbel
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['calistung', 'sd']);
            $table->string('level_name');
            $table->string('short_description', 500);
            $table->text('full_description');
            $table->decimal('registration_fee', 12, 2)->default(0);
            $table->decimal('monthly_fee', 12, 2)->default(0);
            $table->text('facilities')->nullable();
            $table->integer('sessions_per_week')->default(3);
            $table->integer('session_duration_minutes')->default(60);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // 4. Kelompok / Rombel Belajar (Classes)
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->foreignId('tutor_id')->nullable()->constrained('tutors')->onDelete('set null');
            $table->string('name');
            $table->string('room_name')->nullable();
            $table->string('academic_year')->default('2026/2027');
            $table->integer('max_students')->default(8);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Data Siswa
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onDelete('restrict');
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('set null');
            $table->string('registration_number')->unique();
            $table->string('student_nis')->nullable()->unique();
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->string('birth_place')->nullable();
            $table->date('birth_date');
            $table->string('school_origin')->nullable();
            $table->string('school_grade')->nullable();
            $table->enum('learning_mode', ['offline', 'online'])->default('offline');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'active', 'inactive', 'graduated'])->default('pending');
            $table->date('enrolled_at')->nullable();
            $table->timestamps();
        });

        // 6. Jadwal Bimbingan
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('cascade');
            $table->foreignId('tutor_id')->constrained('tutors')->onDelete('cascade');
            $table->enum('day_of_week', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('subject');
            $table->enum('learning_mode', ['offline', 'online'])->default('offline');
            $table->string('room_or_link')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 7. Absensi Siswa
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->nullable()->constrained('schedules')->onDelete('set null');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('tutor_id')->constrained('tutors')->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->text('notes')->nullable();
            $table->text('correction_note')->nullable();
            $table->timestamps();

            $table->unique(['schedule_id', 'student_id', 'date'], 'att_sched_stud_date_uniq');
        });

        // 8. Mata Pelajaran / Bidang Kompetensi
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 9. Materi Pembelajaran & Modul
        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('set null');
            $table->foreignId('tutor_id')->constrained('tutors')->onDelete('cascade');
            $table->string('title');
            $table->string('slug');
            $table->string('subject');
            $table->enum('category', ['modul', 'lembar_kerja', 'video', 'panduan'])->default('modul');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_type')->nullable();
            $table->string('external_link')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 10. Nilai dan Evaluasi
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('tutor_id')->constrained('tutors')->onDelete('cascade');
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('set null');
            $table->enum('assessment_type', ['harian', 'tugas', 'kuis', 'evaluasi_bulanan', 'uts', 'uas'])->default('tugas');
            $table->string('subject');
            $table->string('assessment_name');
            $table->decimal('score', 5, 2);
            $table->decimal('max_score', 5, 2)->default(100.00);
            $table->date('assessment_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 11. Progres Belajar Siswa (Milestones & Capaian)
        Schema::create('learning_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('tutor_id')->constrained('tutors')->onDelete('cascade');
            $table->string('milestone_name');
            $table->string('category');
            $table->integer('percentage')->default(0);
            $table->enum('status', ['belum', 'proses', 'tercapai'])->default('proses');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 12. E-Rapor
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('academic_period');
            $table->string('title');
            $table->text('summary')->nullable();
            $table->json('attendance_summary')->nullable();
            $table->text('achievements')->nullable();
            $table->text('tutor_notes')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });

        // 13. Sertifikat dan Piagam
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('certificate_number')->unique();
            $table->string('title');
            $table->enum('type', ['sertifikat', 'piagam'])->default('sertifikat');
            $table->date('issue_date');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 14. Produk & Modul Komersial BIMBA BRAVO
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('Modul Belajar');
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(50);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 15. Tagihan & Invoice
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('set null');
            $table->foreignId('program_id')->nullable()->constrained('programs')->onDelete('set null');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->enum('type', ['pendaftaran', 'spp_bulanan', 'produk']);
            $table->string('title');
            $table->decimal('amount', 12, 2);
            $table->string('period_month')->nullable();
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'pending', 'paid', 'expired', 'cancelled'])->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->text('qr_string')->nullable();
            $table->text('qr_image_url')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        // 16. Transaksi Pembayaran
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('transaction_id')->unique();
            $table->string('order_id');
            $table->decimal('gross_amount', 12, 2);
            $table->string('payment_type')->default('qris');
            $table->string('transaction_status')->default('pending');
            $table->dateTime('transaction_time')->nullable();
            $table->dateTime('settlement_time')->nullable();
            $table->longText('raw_response')->nullable();
            $table->timestamps();
        });

        // 17. Event Log Pembayaran / Webhook
        Schema::create('payment_events', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->string('event_name');
            $table->longText('payload');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        // 18. Galeri Kegiatan
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('Kegiatan Belajar');
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->date('event_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 19. Kritik dan Saran
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('category')->default('Saran');
            $table->string('subject');
            $table->text('message');
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->text('admin_reply')->nullable();
            $table->dateTime('replied_at')->nullable();
            $table->timestamps();
        });

        // 20. Notifikasi
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->string('link_url')->nullable();
            $table->boolean('is_read')->default(false);
            $table->string('type')->default('info');
            $table->timestamps();
        });

        // 21. Pengaturan Lembaga (Settings)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('feedback');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('payment_events');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('products');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('report_cards');
        Schema::dropIfExists('learning_progress');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('learning_materials');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('tutors');
        Schema::dropIfExists('parent_profiles');
    }
};
