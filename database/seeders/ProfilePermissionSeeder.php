<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Profile;
use App\Models\Profile_permission;
use Illuminate\Database\Seeder;

class ProfilePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** SUPERADMIN */
        $profile = Profile::where('profile_name', 'SUPERADMIN')->where('tipe_profile', 'legal')->first();
        $permissions = Permission::orderBy('id', 'asc')->get();
        foreach ($permissions as $permission) {
            Profile_permission::firstOrCreate([
                'profile_id' => $profile->id,
                'permission_id' => $permission->id,
            ], [
                'created_by' => 1,
                'updated_by' => 1,
            ]);
        }

        /** ADMIN */
        $profile = Profile::where('profile_name', 'ADMIN')->where('tipe_profile', 'legal')->first();
        $permissions = Permission::orderBy('id', 'asc')->get();
        foreach ($permissions as $permission) {
            Profile_permission::firstOrCreate([
                'profile_id' => $profile->id,
                'permission_id' => $permission->id,
            ], [
                'created_by' => 1,
                'updated_by' => 1,
            ]);
        }
    }
}
