<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->string('metode_pembayaran', 50);
            $table->decimal('jumlah_bayar', 15, 2);
            $table->enum('status', ['menunggu', 'berhasil', 'gagal', 'kadaluarsa'])->default('menunggu');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->timestamps();

            $table->foreign('id_pesanan')
                  ->references('id_pesanan')->on('pesanan')
                  ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};