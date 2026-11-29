<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->unsignedInteger('id_kategori');
            $table->unsignedInteger('id_admin');
            $table->string('kode_produk', 50)->unique();
            $table->string('nama_produk', 150);
            $table->decimal('harga', 15, 2);
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->foreign('id_kategori')
                  ->references('id_kategori')->on('kategori')
                  ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('id_admin')
                  ->references('id_user')->on('admins')
                  ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};