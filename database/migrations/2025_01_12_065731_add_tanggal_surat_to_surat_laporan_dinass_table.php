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
        Schema::table('surat_laporan_dinass', function (Blueprint $table) {
            $table->date('tanggal_surat')->after('outcome')->nullable()->comment('Tanggal Surat Laporan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_laporan_dinass', function (Blueprint $table) {
            //
        });
    }
};
