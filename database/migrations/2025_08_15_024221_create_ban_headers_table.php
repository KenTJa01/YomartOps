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
        Schema::create('ban_headers', function (Blueprint $table) {

            $table->bigIncrements('id');

            $table->date('tanggal_waktu');
            $table->string('nomor_ban')->unique();
            $table->string('no_objek');
            $table->foreign('no_objek')->references('nomor_objek')->on('objek');
            $table->string('jenis_ban');
            $table->integer('status');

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
        Schema::dropIfExists('ban_headers');
    }
};
