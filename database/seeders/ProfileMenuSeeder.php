<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Profile_menu;
use App\Models\Submenu;
use Illuminate\Database\Seeder;

class ProfileMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** SUPERADMIN */
        $profile = Profile::where('profile_name', 'SUPERADMIN')->where('tipe_profile', 'legal')->first();
        $submenus = Submenu::orderBy('id', 'asc')->get();
        foreach ($submenus as $submenu) {
            Profile_menu::firstOrCreate([
                'profile_id' => $profile->id,
                'sub_menu_id' => $submenu->id,
            ], [
                'created_by' => 1,
                'updated_by' => 1,
            ]);
        }

        /** ADMIN */
        $profile = Profile::where('profile_name', 'ADMIN')->where('tipe_profile', 'legal')->first();
        $submenus = Submenu::orderBy('id', 'asc')->get();
        foreach ($submenus as $submenu) {
            Profile_menu::firstOrCreate([
                'profile_id' => $profile->id,
                'sub_menu_id' => $submenu->id,
            ], [
                'created_by' => 1,
                'updated_by' => 1,
            ]);
        }
    }
}
