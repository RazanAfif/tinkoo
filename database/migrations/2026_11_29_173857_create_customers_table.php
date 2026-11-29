<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->primary();
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->timestamps();

            $table->foreign('id_user')
                  ->references('id_user')->on('users')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};