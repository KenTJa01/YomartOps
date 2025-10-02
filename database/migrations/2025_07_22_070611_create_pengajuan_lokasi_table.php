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
        Schema::create('pengajuan_lokasi', function (Blueprint $table) {
            $table->id(); // bigint auto-increment primary key
            $table->string('nomor_pengajuan');
            $table->string('jenis_objek')->nullable();
            $table->string('bentuk_objek')->nullable();
            $table->string('sewa_beli')->nullable();
            $table->string('PIC')->nullable();
            $table->string('tlp_PIC')->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->string('RT')->nullable();
            $table->string('RW')->nullable();
            $table->string('Kota')->nullable();
            $table->string('Kecamatan')->nullable();
            $table->string('Kelurahan')->nullable();
            $table->string('Wilayah')->nullable();
            $table->string('perkiraan_biaya_sewa')->nullable();
            $table->string('periode_sewa')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('panjang_bangunan')->nullable();
            $table->string('lebar_bangunan')->nullable();
            $table->string('panjang_tanah')->nullable();
            $table->string('lebar_tanah')->nullable();
            $table->string('hak_atas_tanah')->nullable();
            $table->string('PBG')->nullable();
            $table->text('Keterangan_PBG')->nullable();
            $table->text('Keterangan')->nullable();
            $table->date('tanggal_pengajuan');
            $table->integer('status_pengajuan');
            $table->text('reject_reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->integer('updated_by')->nullable();

            // Indexes
            $table->index('nomor_pengajuan');
            $table->index('status_pengajuan');
            $table->index('tanggal_pengajuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_lokasi');
    }
};
