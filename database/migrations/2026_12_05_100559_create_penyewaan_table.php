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
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id('id_penyewaan');
            $table->date('tanggal_masuk');
            $table->string('status')->default('aktif'); // aktif, selesai, dibatalkan
            $table->integer('durasi'); // Dalam satuan bulan
            $table->foreignId('id_kamar')->constrained('kamar', 'id_kamar')->onDelete('restrict');
            $table->foreignId('id_penyewa')->constrained('penyewa', 'id_penyewa')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
