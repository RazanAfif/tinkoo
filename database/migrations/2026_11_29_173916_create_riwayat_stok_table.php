<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->unsignedBigInteger('id_produk');
            $table->unsignedBigInteger('id_admin');
            $table->unsignedBigInteger('id_analitik')->nullable();
            $table->enum('jenis_pergerakan', ['masuk', 'keluar', 'penyesuaian']);
            $table->integer('jumlah');
            $table->dateTime('tanggal')->useCurrent();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')->on('produk')
                  ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('id_admin')
                  ->references('id_user')->on('admins')
                  ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('id_analitik')
                  ->references('id_analitik')->on('analitik_prediksi')
                  ->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};