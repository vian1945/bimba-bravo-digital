<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => 'institution_address'],
            ['value' => 'Perumahan Griya Ayu Utama, Jl. Cengkir Raya Blok D No. 2, RT 027/RW 006, Singajaya, Indramayu.']
        );
    }

    public function down(): void
    {
        // Preserve the confirmed institution address.
    }
};
