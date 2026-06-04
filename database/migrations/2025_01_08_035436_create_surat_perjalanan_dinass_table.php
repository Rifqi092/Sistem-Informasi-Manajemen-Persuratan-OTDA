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
        Schema::create('surat_perjalanan_dinass', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_perintah_tugas_id')->constrained('surat_perintah_tugass')->onDelete('cascade');
            $table->string('nomor_surat')->unique();
            $table->integer('lama_berangkat');
            $table->date('tanggal_pergi');
            $table->date('tanggal_pulang');
            $table->foreignId('tempat_berangkat_id')->constrained('kotas')->onDelete('cascade');
            $table->string('pembebanan_anggaran');
            $table->date('tanggal_surat');
            $table->decimal('anggaran', 15, 2);
            $table->string('file_kwitansi')->nullable();
            $table->string('file_surat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_perjalanan_dinass');
    }
};
