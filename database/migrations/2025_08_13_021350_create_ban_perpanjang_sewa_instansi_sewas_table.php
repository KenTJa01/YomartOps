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
        Schema::create('ban_perpanjang_sewa_instansi_sewas', function (Blueprint $table) {

            $table->bigIncrements('id');
            $table->bigInteger('id_ban_perpanjang_sewa_instansi')->nullable();
            $table->foreign('id_ban_perpanjang_sewa_instansi')->references('id')->on('ban_perpanjang_sewa_instansis');
            $table->string('sewa');
            $table->string('amount');
            $table->bigInteger('service_charge');
            $table->string('keterangan');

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
        Schema::dropIfExists('ban_perpanjang_sewa_instansi_sewas');
    }
};
