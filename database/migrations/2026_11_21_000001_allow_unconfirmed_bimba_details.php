<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', fn (Blueprint $table) => $table->foreignId('tutor_id')->nullable()->change());
        Schema::table('classes', fn (Blueprint $table) => $table->integer('max_students')->nullable()->default(null)->change());
        Schema::table('programs', function (Blueprint $table) {
            $table->decimal('registration_fee', 12, 2)->nullable()->default(null)->change();
            $table->decimal('monthly_fee', 12, 2)->nullable()->default(null)->change();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->nullable()->default(null)->change();
            $table->integer('stock')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        foreach (['schedules' => ['tutor_id'], 'classes' => ['max_students'], 'programs' => ['registration_fee', 'monthly_fee'], 'products' => ['price', 'stock']] as $table => $columns) {
            foreach ($columns as $column) {
                if (DB::table($table)->whereNull($column)->exists()) {
                    throw new RuntimeException('Lengkapi data '.$table.'.'.$column.' sebelum rollback; nilai belum dikonfirmasi tidak boleh diganti dengan data rekaan.');
                }
            }
        }

        Schema::table('schedules', fn (Blueprint $table) => $table->foreignId('tutor_id')->nullable(false)->change());
        Schema::table('classes', fn (Blueprint $table) => $table->integer('max_students')->nullable(false)->default(8)->change());
        Schema::table('programs', function (Blueprint $table) {
            $table->decimal('registration_fee', 12, 2)->nullable(false)->default(0)->change();
            $table->decimal('monthly_fee', 12, 2)->nullable(false)->default(0)->change();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->nullable(false)->change();
            $table->integer('stock')->nullable(false)->default(50)->change();
        });
    }
};
