<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::firstOrCreate([
            'menu_url' => '/master_data',
        ], [
            'menu_name' => 'Master Data',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Menu::firstOrCreate([
            'menu_url' => '/kelola_lokasi',
        ], [
            'menu_name' => 'Kelola Lokasi',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Menu::firstOrCreate([
            'menu_url' => '/kelola_toko',
        ], [
            'menu_name' => 'Kelola Toko',
            'flag' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
