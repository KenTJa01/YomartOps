<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Laravolt\Indonesia\Seeds\CitiesSeeder;
use Laravolt\Indonesia\Seeds\DistrictsSeeder;
use Laravolt\Indonesia\Seeds\ProvincesSeeder;
use Laravolt\Indonesia\Seeds\VillagesSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            StatusSeeder::class,
            BankSeeder::class,
            MenuSeeder::class,
            SubmenuSeeder::class,
            MenuIconSeeder::class,
            PermissionSeeder::class,
            ProfileSeeder::class,
            ProfilePermissionSeeder::class,
            ProfileMenuSeeder::class,
            UserSeeder::class,
            ProvincesSeeder::class,
            CitiesSeeder::class,
            DistrictsSeeder::class,
            VillagesSeeder::class,
        ]);

        DB::table('pengajuan_lokasi')->insert([
            'id' => 1, // Pastikan ID ini tetap agar match di seeder objek
            'nomor_pengajuan' => 'PNJ-20250801',
            'jenis_objek' => 'Ruko',
            'bentuk_objek' => 'Bangunan & Tanah',
            'sewa_beli' => 'Sewa',
            'PIC' => 'Andi Wijaya',
            'tlp_PIC' => '081234567890',
            'alamat_lengkap' => 'Jl. Raya Contoh No. 1, Jakarta Selatan',
            'RT' => '01',
            'RW' => '05',
            'Kota' => 'Jakarta Selatan',
            'Kecamatan' => 'Kebayoran Lama',
            'Kelurahan' => 'Pondok Pinang',
            'Wilayah' => 'Jabodetabek',
            'perkiraan_biaya_sewa' => '150000000',
            'periode_sewa' => '5 Tahun',
            'lokasi' => 'Perkotaan',
            'panjang_bangunan' => '12',
            'lebar_bangunan' => '8',
            'panjang_tanah' => '15',
            'lebar_tanah' => '10',
            'hak_atas_tanah' => 'SHM',
            'PBG' => 'Ada',
            'Keterangan_PBG' => 'PBG lengkap dan valid.',
            'Keterangan' => 'Dekat jalan utama dan pasar.',
            'tanggal_pengajuan' => Carbon::parse('2025-08-01'),
            'status_pengajuan' => 1,
            'reject_reason' => null,
            'created_at' => now(),
            'updated_at' => now(),
            'updated_by' => 1,
        ]);

        DB::table('objek')->insert([
            'id_pengajuan_lokasi' => 1,
            'nomor_pengajuan' => 'PNJ-20250801',
            'nomor_objek' => 'OBJ-20250801-001',
            'nama_store' => 'Toko Contoh',
            'kode_store' => 9876,
            'init_store' => 'TC01',
            'tanggal_opening' => '2025-10-01',
            'jenis_objek' => 'Ruko',
            'sewa_beli' => 'Sewa',
            'bentuk_objek_sewa' => 'Bangunan & Tanah',
            'alamat_lengkap' => 'Jl. Raya Contoh No. 1, Jakarta Selatan',
            'rt' => '01',
            'rw' => '05',
            'kota' => 'Jakarta Selatan',
            'kecamatan' => 'Kebayoran Lama',
            'kelurahan' => 'Pondok Pinang',
            'wilayah' => 'Jabodetabek',
            'lokasi' => 'Perkotaan',
            'panjang_bangunan' => 12,
            'lebar_bangunan' => 8,
            'panjang_tanah' => 15,
            'lebar_tanah' => 10,
            'hak_atas_tanah' => 'SHM',
            'keterangan_general' => 'Akses mudah dan lokasi strategis.',
            'tanggal_pengajuan' => Carbon::parse('2025-08-01'),
            'nama_pemilik' => 'Budi Santoso',
            'nama_sertifikat' => 'Budi Santoso',
            'tgl_perjanjian_sewa' => Carbon::parse('2025-09-01 10:00:00'),
            'no_perjanjian_sewa' => 'PKS-2025-001',
            'ket_perjanjian_sewa' => 'Kontrak berlaku 5 tahun.',
            'nop' => '31.71.080.002.456-7890.1',
            'atas_nama_pbb' => 'Budi Santoso',
            'tanggungan_pbb' => 'Penyewa',
            'masa_tanggungan_pbb' => '2025-2030',
            'harga_sewa_tahun' => 150000000,
            'total' => '750000000',
            'lama_sewa' => '5 Tahun',
            'tgl_awal_sewa' => '2025-10-01',
            'tgl_akhir_sewa' => '2030-09-30',
            'status' => 'Aktif',
            'rba_siup' => 'Ada',
            'slf' => 'Ada',
            'nib' => '9876543210987',
            'cluster' => 1,
            'regional' => 'JKT',
            'status_objek' => 1,
            'keterangan_alamat' => 'Sebelah minimarket, dekat halte.',
            'pbg' => 'Ada',
            'keterangan_pbg' => 'Sudah diverifikasi oleh Dinas Tata Kota.',
            'created_at' => now(),
            'updated_at' => now(),
            'updated_by' => now(),
        ]);

    }
}
