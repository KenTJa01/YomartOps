<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile = Profile::where('profile_name', 'SUPERADMIN')->where('tipe_profile', 'legal')->first();
        User::firstOrCreate([
            'username' => 'superadmin',
        ], [
            'password' => Hash::make(env(('DEFAULT_PASSWORD'))),
            'name' => 'Super Admin',
            'is_active' => 1,
            'profile_id' => $profile->id,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        $profile = Profile::where('profile_name', 'ADMIN')->where('tipe_profile', 'legal')->first();
        User::firstOrCreate([
            'username' => '24020006',
        ], [
            'password' => Hash::make(env(('DEFAULT_PASSWORD'))),
            'name' => 'Kenken TJahyadi',
            'is_active' => 1,
            'profile_id' => $profile->id,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
