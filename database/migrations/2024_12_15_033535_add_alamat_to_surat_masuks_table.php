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
        Schema::table('surat_masuks', function (Blueprint $table) {
            $table->foreignId('kota_id')->constrained('kotas')->after('file_surat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {
            Schema::table('surat_masuks', function (Blueprint $table) {
                $table->dropForeign(['kota_id']);
                $table->dropColumn('kota_id');
            });
        });
    }
};
