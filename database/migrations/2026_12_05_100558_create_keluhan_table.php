<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('keluhan', function (Blueprint $table) {
            $table->id('id_keluhan');
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('kategori');
            $table->string('status')->default('menunggu'); // menunggu, diproses, selesai
            $table->text('tanggapan')->nullable();
            $table->foreignId('id_penyewa')->constrained('penyewa', 'id_penyewa')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluhan');
    }
};
