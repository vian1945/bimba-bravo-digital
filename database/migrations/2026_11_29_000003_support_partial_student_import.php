<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->enum('gender', ['L', 'P'])->nullable()->change();
            $table->date('birth_date')->nullable()->change();
            $table->string('private_photo')->nullable();
            $table->string('import_reference')->nullable()->unique();
            $table->boolean('guardian_is_fictional')->default(false);
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Rollback memerlukan pemeriksaan data siswa yang belum lengkap.');
    }
};
