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
        Schema::create('surat_perintah_tugass', function (Blueprint $table) {
            $table->id();
            $table->text('dasar_surat');
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->string('perihal');
            $table->foreignId('tujuan_id')->constrained('kotas')->onDelete('cascade');
            $table->text('deskripsi');
            $table->string('file_surat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_perintah_tugass');
    }
};
