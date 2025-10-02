<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Submenu;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** Master Data - User */
        $subMenu = Submenu::where('submenu_url', '/master_data/user')->first();
        Permission::firstOrCreate([
            'key' => 'list_user',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_user',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_user',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'reset_password_user',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Profile */
        $subMenu = Submenu::where('submenu_url', '/master_data/profile')->first();
        Permission::firstOrCreate([
            'key' => 'list_profile',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_profile',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_profile',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Bakery */
        $subMenu = Submenu::where('submenu_url', '/master_data/bakery')->first();
        Permission::firstOrCreate([
            'key' => 'list_bakery',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_bakery',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_bakery',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Cook Food */
        $subMenu = Submenu::where('submenu_url', '/master_data/cook_food')->first();
        Permission::firstOrCreate([
            'key' => 'list_cook_food',
            'sub_menu_id' => 4,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_cook_food',
            'sub_menu_id' => 4,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_cook_food',
            'sub_menu_id' => 4,
        ]);

        /** Master Data - Fashion */
        $subMenu = Submenu::where('submenu_url', '/master_data/fashion')->first();
        Permission::firstOrCreate([
            'key' => 'list_fashion',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_fashion',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_fashion',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Fresh */
        $subMenu = Submenu::where('submenu_url', '/master_data/fresh')->first();
        Permission::firstOrCreate([
            'key' => 'list_fresh',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_fresh',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_fresh',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Jenis Biaya */
        $subMenu = Submenu::where('submenu_url', '/master_data/jenis_biaya')->first();
        Permission::firstOrCreate([
            'key' => 'list_jenis_biaya',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_jenis_biaya',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_jenis_biaya',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Produk */
        $subMenu = Submenu::where('submenu_url', '/master_data/produk')->first();
        Permission::firstOrCreate([
            'key' => 'list_produk',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_produk',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_produk',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Master Data - Vendor */
        $subMenu = Submenu::where('submenu_url', '/master_data/vendor')->first();
        Permission::firstOrCreate([
            'key' => 'list_vendor',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_vendor',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_vendor',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Kelola Lokasi - Pengajuan Objek */
        $subMenu = Submenu::where('submenu_url', '/kelola_lokasi/pengajuan_objek')->first();
        Permission::firstOrCreate([
            'key' => 'list_pengajuan_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_pengajuan_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_pengajuan_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'delete_pengajuan_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'view_pengajuan_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'approve_dan_reject_pengajuan_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Kelola Lokasi - Data Objek */
        $subMenu = Submenu::where('submenu_url', '/kelola_lokasi/data_objek')->first();
        Permission::firstOrCreate([
            'key' => 'list_data_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'checking_data_objek_baru',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_data_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'view_data_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'duplicate_data_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'approve_dan_reject_data_objek',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Kelola Lokasi - Data BAN */
        $subMenu = Submenu::where('submenu_url', '/kelola_lokasi/list_data_ban')->first();
        Permission::firstOrCreate([
            'key' => 'list_data_ban',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_data_ban',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'view_data_ban',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'cancel_data_ban',
            'sub_menu_id' => $subMenu->id,
        ]);


        /** Kelola Lokasi - Biaya */
        $subMenu = Submenu::where('submenu_url', '/kelola_lokasi/biaya')->first();
        Permission::firstOrCreate([
            'key' => 'list_biaya',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'create_biaya',
            'sub_menu_id' => $subMenu->id,
        ]);

        Permission::firstOrCreate([
            'key' => 'edit_biaya',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Kelola Toko - List */
        $subMenu = Submenu::where('submenu_url', '/kelola_toko/list')->first();
        Permission::firstOrCreate([
            'key' => 'list_kelola_toko',
            'sub_menu_id' => $subMenu->id,
        ]);

        /** Kelola Toko - Form */
        $subMenu = Submenu::where('submenu_url', '/kelola_toko/form')->first();
        Permission::firstOrCreate([
            'key' => 'create_kelola_toko',
            'sub_menu_id' => $subMenu->id,
        ]);

    }
}
