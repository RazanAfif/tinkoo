<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('id_customer');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->unsignedBigInteger('id_analitik')->nullable();
            $table->dateTime('tanggal_pesanan')->useCurrent();
            $table->decimal('total_harga', 15, 2)->default(0.00);
            $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('pending');
            $table->timestamps();

            $table->foreign('id_customer')
                  ->references('id_user')->on('customers')
                  ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('id_admin')
                  ->references('id_user')->on('admins')
                  ->onDelete('set null')->onUpdate('cascade');

            $table->foreign('id_analitik')
                  ->references('id_analitik')->on('analitik_prediksi')
                  ->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};