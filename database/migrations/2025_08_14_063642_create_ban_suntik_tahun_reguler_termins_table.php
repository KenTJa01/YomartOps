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
        Schema::create('ban_suntik_tahun_reguler_termins', function (Blueprint $table) {

            $table->bigIncrements('id');
            $table->bigInteger('id_ban_suntik_tahun_reguler')->nullable();
            $table->foreign('id_ban_suntik_tahun_reguler')->references('id')->on('ban_suntik_tahun_regulers');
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
        Schema::dropIfExists('ban_suntik_tahun_reguler_termins');
    }
};
