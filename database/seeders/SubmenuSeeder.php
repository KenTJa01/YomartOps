<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Submenu;
use Illuminate\Database\Seeder;

class SubmenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** Master Data */
        $menu = Menu::where('menu_url', '/master_data')->first();
        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/user',
        ], [
            'submenu_name' => 'User',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/profile',
        ], [
            'submenu_name' => 'Profile',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/bakery',
        ], [
            'submenu_name' => 'Bakery',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/cook_food',
        ], [
            'submenu_name' => 'Cook Food',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/fashion',
        ], [
            'submenu_name' => 'Fashion',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/fresh',
        ], [
            'submenu_name' => 'Fresh',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/jenis_biaya',
        ], [
            'submenu_name' => 'Jenis Biaya',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/produk',
        ], [
            'submenu_name' => 'Produk',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/master_data/vendor',
        ], [
            'submenu_name' => 'Vendor',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        /** Kelola Lokasi */
        $menu = Menu::where('menu_url', '/kelola_lokasi')->first();
        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/kelola_lokasi/pengajuan_objek',
        ], [
            'submenu_name' => 'Pengajuan Objek',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/kelola_lokasi/data_objek',
        ], [
            'submenu_name' => 'Data Objek',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/kelola_lokasi/list_data_ban',
        ], [
            'submenu_name' => 'Data BAN',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/kelola_lokasi/biaya',
        ], [
            'submenu_name' => 'Biaya',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        /** Kelola Toko */
        $menu = Menu::where('menu_url', '/kelola_toko')->first();

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/kelola_toko/list',
        ], [
            'submenu_name' => 'List',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Submenu::firstOrCreate([
            'menu_id' => $menu->id,
            'submenu_url' => '/kelola_toko/form',
        ], [
            'submenu_name' => 'Form',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
