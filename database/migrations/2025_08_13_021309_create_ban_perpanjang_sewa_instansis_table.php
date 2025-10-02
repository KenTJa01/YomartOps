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
        Schema::create('ban_perpanjang_sewa_instansis', function (Blueprint $table) {

            $table->bigIncrements('id');
            $table->string('nomor_ban')->unique();
            $table->string('no_objek');
            $table->foreign('no_objek')->references('nomor_objek')->on('objek');
            $table->string('jenis_ban');

            $table->string('lokasi');
            $table->string('tempat_nego');
            $table->string('negosiator_yomart');
            $table->string('negosiator_pemilik');
            $table->string('tlp_negosiator_pemilik');
            $table->string('keterangan_pemilik')->nullable();

            $table->string('sewa_beli');
            $table->string('bentuk_objek_sewa');
            $table->string('alamat_lengkap');
            $table->string('rt');
            $table->string('rw');
            $table->string('kota');
            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->string('wilayah');
            $table->float('panjang_bangunan');
            $table->float('lebar_bangunan');
            $table->float('panjang_tanah');
            $table->float('lebar_tanah');
            $table->string('hak_atas_tanah');
            $table->string('nama_pemilik');

            $table->bigInteger('harga_sewa');
            $table->integer('sewa');
            $table->string('satuan_sewa');
            $table->date('start_date_periode_sewa');
            $table->date('end_date_periode_sewa');
            $table->string('keterangan_periode_sewa')->nullable();
            $table->string('termin_bayar');
            $table->string('keterangan_termin')->nullable();
            $table->bigInteger('cost_of_money');
            $table->string('keterangan_cost_of_money')->nullable();
            $table->bigInteger('uang_muka');
            $table->string('keterangan_uang_muka')->nullable();
            $table->string('beban_pph');
            $table->string('keterangan_pph')->nullable();
            $table->string('tiang_listrik');
            $table->string('keterangan_tiang_listrik')->nullable();

            $table->string('no_rekening');
            $table->string('atas_nama_rekening');
            $table->string('bank');
            $table->string('bank_kota');
            $table->string('beban_pbb');
            $table->string('keterangan_pbb')->nullable();
            $table->bigInteger('deposit');
            $table->string('beban_pbg');
            $table->string('keterangan_pbg')->nullable();
            $table->bigInteger('biaya_lain_lain')->nullable();
            $table->string('catatan')->nullable();

            $table->timestamps();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ban_perpanjang_sewa_instansis');
    }
};
