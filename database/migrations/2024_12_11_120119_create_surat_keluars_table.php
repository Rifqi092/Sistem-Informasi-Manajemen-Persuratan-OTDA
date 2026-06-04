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
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_keluar');
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->string('kepada');
            $table->text('perihal');
            $table->foreignId('kota_id')->constrained('kotas')->onDelete('cascade'); // Menambahkan kolom kota_id
            $table->string('file_surat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
