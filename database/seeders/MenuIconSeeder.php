<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuIconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed for menus
        DB::table('menus')->updateOrInsert(['id' => 1], ['icon' => 'folder-open.svg']);
        DB::table('menus')->updateOrInsert(['id' => 2], ['icon' => 'location.svg']);
        DB::table('menus')->updateOrInsert(['id' => 3], ['icon' => 'store.svg']);

        // Seed for submenus
        $submenuIcons = [
            1 => 'master_user.svg',
            2 => 'profile.svg',
            3 => 'bakery.svg',
            4 => 'cook_food.svg',
            5 => 'fashion.svg',
            6 => 'fresh.svg',
            7 => 'biaya.svg',
            8 => 'produk.svg',
            9 => 'vendor.svg',
            10 => 'form.svg',     // Pengajuan Objek
            11 => 'list.svg',     // Data Objek
            12 => 'list.svg',     // Data BAN
            13 => 'biaya.svg',    // Biaya
            14 => 'list.svg',     // Toko List
            15 => 'form.svg',     // Toko Form
        ];

        foreach ($submenuIcons as $id => $icon) {
            DB::table('submenus')->where('id', $id)->update(['icon' => $icon]);
        }
    }
}
