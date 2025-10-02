<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Bank::firstOrCreate([
            'kode_bank' => 'BCA',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Bank::firstOrCreate([
            'kode_bank' => 'BRI',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        Bank::firstOrCreate([
            'kode_bank' => 'NISP',
        ], [
            'created_by' => 1,
            'updated_by' => 1,
        ]);

    }
}
