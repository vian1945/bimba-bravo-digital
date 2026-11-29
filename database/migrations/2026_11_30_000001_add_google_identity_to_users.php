<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->string('google_id')->nullable()->unique());
    }
    public function down(): void
    {
        throw new RuntimeException('Periksa akun Google sebelum menghapus identitas login.');
    }
};
