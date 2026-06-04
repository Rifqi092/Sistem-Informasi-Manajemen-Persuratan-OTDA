<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('surat_laporan_dinass', function (Blueprint $table) {
            $table->longText('gambar')->change(); // Ubah ke LONGTEXT
        });
    }

    public function down()
    {
        Schema::table('surat_laporan_dinass', function (Blueprint $table) {
            $table->text('gambar')->change(); // Kembalikan ke TEXT (opsional)
        });
    }
};
