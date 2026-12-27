<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('learning_materials', fn (Blueprint $table) => $table->foreignId('tutor_id')->nullable()->change());
    }

    public function down(): void
    {
        throw new RuntimeException('Rollback memerlukan pemeriksaan materi yang belum memiliki tutor.');
    }
};
