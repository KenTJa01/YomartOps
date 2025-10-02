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
        Schema::table('menus', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('menu_url'); // example: 'folder-open.svg'
        });

        Schema::table('submenus', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('submenu_url'); // example: 'form.svg'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus_and_submenus', function (Blueprint $table) {
            //
        });
    }
};
