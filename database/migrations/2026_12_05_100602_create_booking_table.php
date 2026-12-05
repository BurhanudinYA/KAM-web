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
        Schema::create('booking', function (Blueprint $table) {
            $table->id('id_booking');
            $table->date('tanggal_booking');
            $table->date('tanggal_sewa');
            $table->string('tipe_kamar');
            $table->string('status')->default('pending'); // pending, disetujui, ditolak
            $table->foreignId('id_kamar')->constrained('kamar', 'id_kamar')->onDelete('restrict');
            $table->foreignId('id_calon_penyewa')->constrained('calon_penyewa', 'id_calon_penyewa')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
