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
        Schema::table('objek', function (Blueprint $table) {
            // Tambah kolom baru
            $table->string('nik_pemilik')->nullable()->after('nama_pemilik');
            $table->string('kontak_pemilik')->nullable()->after('nik_pemilik');

            // Hapus kolom lama
            $table->dropColumn([
                'no_perjanjian_sewa',
                'harga_sewa_tahun',
                'total',
                'lama_sewa',
                'rba_siup',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('objek', function (Blueprint $table) {
            // Rollback: hapus kolom baru
            $table->dropColumn(['nik_pemilik', 'kontak_pemilik']);

            // Tambahkan kembali kolom yang dihapus
            $table->string('no_perjanjian_sewa')->nullable();
            $table->integer('harga_sewa_tahun')->nullable();
            $table->string('total')->nullable();
            $table->string('lama_sewa')->nullable();
            $table->string('rba_siup')->nullable();
        });
    }
};
