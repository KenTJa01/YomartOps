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
        Schema::table('pengajuan_lokasi', function (Blueprint $table) {
            $table->string('sumber_air')->nullable()->after('Keterangan_PBG');
            $table->string('keterangan_sumber_air')->nullable()->after('sumber_air');
            $table->string('sumber_listrik')->nullable()->after('keterangan_sumber_air');
            $table->string('keterangan_sumber_listrik')->nullable()->after('sumber_listrik');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_lokasi', function (Blueprint $table) {
            $table->dropColumn([
                'sumber_air',
                // 'keterangan_sumber_air',
                'sumber_listrik',
                // 'keterangan_sumber_listrik'
            ]);
        });
    }

};
