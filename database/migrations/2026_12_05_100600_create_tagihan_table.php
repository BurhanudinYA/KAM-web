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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');
            $table->string('status')->default('belum_bayar'); // belum_bayar, lunas, terlambat
            $table->decimal('nominal', 12, 2);
            $table->date('jatuh_tempo');
            $table->foreignId('id_penyewaan')->constrained('penyewaan', 'id_penyewaan')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
