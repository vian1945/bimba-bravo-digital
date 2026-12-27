<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('gateway_status')->nullable();
        });
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->restrictOnDelete();
            $table->string('order_id')->unique();
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('creating');
            $table->text('snap_token')->nullable();
            $table->string('transaction_id')->nullable()->unique();
            $table->timestamps();
        });
        Schema::table('payment_events', function (Blueprint $table) {
            $table->string('event_key', 64)->nullable()->unique();
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Riwayat pembayaran dipertahankan. Rollback membutuhkan rencana pemulihan yang ditinjau.');
    }
};
