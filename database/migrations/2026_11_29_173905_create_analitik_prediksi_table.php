<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analitik_prediksi', function (Blueprint $table) {
            $table->increments('id_analitik');
            $table->unsignedInteger('id_manager');
            $table->string('periode', 50);
            $table->decimal('total_pendapatan', 15, 2)->default(0.00);
            $table->decimal('hasil_prediksi', 15, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('id_manager')
                  ->references('id_user')->on('managers')
                  ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analitik_prediksi');
    }
};