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
        Schema::create('pengajuan_lokasi_attachment', function (Blueprint $table) {
            $table->id(); // bigint auto-increment primary key
            $table->integer('id_pengajuan_lokasi');
            $table->string('path'); // varchar for file path
            $table->timestamp('created_at')->useCurrent(); // timestamp with current time as default
            $table->integer('created_by')->nullable(); // Assuming this should reference a user ID
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_lokasi_attachment');
    }
};
