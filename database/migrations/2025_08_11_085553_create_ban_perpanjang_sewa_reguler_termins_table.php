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
        Schema::create('ban_perpanjang_sewa_reguler_termins', function (Blueprint $table) {

            $table->bigIncrements('id');
            $table->bigInteger('id_ban_perpanjang_sewa_reguler')->nullable();
            $table->foreign('id_ban_perpanjang_sewa_reguler')->references('id')->on('ban_perpanjang_sewa_regulers');
            $table->string('termin');
            $table->bigInteger('amount');
            $table->string('uom');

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
        Schema::dropIfExists('ban_perpanjang_sewa_reguler_termins');
    }
};
