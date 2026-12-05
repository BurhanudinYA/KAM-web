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
        Schema::create('calon_penyewa', function (Blueprint $table) {
            $table->id('id_calon_penyewa');
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('no_hp', 20);
            $table->string('password');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calon_penyewa');
    }
};
