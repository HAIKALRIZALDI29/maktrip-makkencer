<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_pemesan');
            $table->string('email_pemesan');
            $table->string('telepon_pemesan', 20);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('durasi_hari');
            $table->boolean('pakai_asuransi')->default(false);
            $table->unsignedBigInteger('biaya_asuransi')->default(0);
            $table->unsignedBigInteger('total_harga');
            $table->string('metode_pembayaran');
            $table->enum('status', ['confirmed', 'completed', 'cancelled'])->default('confirmed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};