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
        Schema::create('objek', function (Blueprint $table) {
            $table->id(); // bigint auto-increment primary key
            $table->integer('id_pengajuan_lokasi');
            $table->string('nomor_pengajuan');
            $table->string('nomor_objek')->unique();
            $table->string('nama_store')->nullable();
            $table->integer('kode_store')->nullable();
            $table->string('init_store')->nullable();
            $table->date('tanggal_opening')->nullable();
            $table->string('jenis_objek')->nullable();
            $table->string('sewa_beli');
            $table->string('bentuk_objek_sewa');
            $table->text('alamat_lengkap');
            $table->string('rt');
            $table->string('rw');
            $table->string('kota');
            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->string('wilayah');
            $table->string('lokasi');
            $table->float('panjang_bangunan');
            $table->float('lebar_bangunan');
            $table->float('panjang_tanah');
            $table->float('lebar_tanah');
            $table->string('hak_atas_tanah');
            $table->text('keterangan_general')->nullable();
            $table->date('tanggal_pengajuan');
            $table->string('nama_pemilik')->nullable();
            $table->string('nama_sertifikat')->nullable();
            $table->date('tgl_perjanjian_sewa')->nullable();
            $table->string('no_perjanjian_sewa')->nullable();
            $table->text('ket_perjanjian_sewa')->nullable();
            $table->string('nop')->nullable();
            $table->string('atas_nama_pbb')->nullable();
            $table->bigInteger('tanggungan_pbb')->nullable();
            $table->string('masa_tanggungan_pbb')->nullable();
            $table->integer('harga_sewa_tahun')->nullable();
            $table->string('total')->nullable();
            $table->string('lama_sewa')->nullable();
            $table->date('tgl_awal_sewa')->nullable();
            $table->date('tgl_akhir_sewa')->nullable();
            $table->string('status');
            $table->string('rba_siup')->nullable();
            $table->string('slf')->nullable();
            $table->string('nib')->nullable();
            $table->integer('cluster')->nullable();
            $table->string('regional')->nullable();
            $table->integer('status_objek')->nullable();
            $table->text('keterangan_alamat')->nullable();
            $table->string('pbg')->nullable();
            $table->text('keterangan_pbg')->nullable();
            $table->text('reject_reason')->nullable();
            $table->text('approve_reason')->nullable();
            $table->timestamps(); // created_at and updated_at
            $table->integer('updated_by')->nullable();

            // Add indexes if needed
            $table->index('id_pengajuan_lokasi');
            $table->index('nomor_pengajuan');
            $table->index('kode_store');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('objek');
    }
};
