<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Status::firstOrCreate([
            'module' => 'pengajuan_baru',
            'flag' => 0,
            'flag_desc' => 'diajukan',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'pengajuan_baru',
            'flag' => 1,
            'flag_desc' => 'disetujui',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'pengajuan_baru',
            'flag' => 2,
            'flag_desc' => 'ditolak',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'objek',
            'flag' => 0,
            'flag_desc' => 'Objek Baru',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'objek',
            'flag' => 1,
            'flag_desc' => 'Data Diterima',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'objek',
            'flag' => 2,
            'flag_desc' => 'Disetujui',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'objek',
            'flag' => 3,
            'flag_desc' => 'Ditolak',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'ban',
            'flag' => 0,
            'flag_desc' => 'ban_baru',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Status::firstOrCreate([
            'module' => 'ban',
            'flag' => 1,
            'flag_desc' => 'dibatalkan',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

    }
}
