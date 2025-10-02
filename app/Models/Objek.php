<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Objek extends Model
{

    // use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'id_pengajuan_lokasi',
        'nomor_pengajuan',
        'nomor_objek',
        'tanggal_pengajuan',
        'bentuk_objek_sewa',
        'jenis_objek',
        'sewa_beli',

        'nama_store',
        'nama_sertifikat',
        'kode_store',
        'keterangan_general',
        'init_store',
        'tanggal_opening',

        'alamat_lengkap',
        'panjang_bangunan',
        'lebar_bangunan',
        'panjang_tanah',
        'lebar_tanah',
        'rt',
        'rw',
        'hak_atas_tanah',
        'kota',
        'kecamatan',
        'kelurahan',
        'pbg',
        'keterangan_pbg',
        'slf',
        'wilayah',
        'nib',
        'regional',
        'keterangan_alamat',
        'cluster',
        'lokasi',

        'nik_pemilik',
        'nama_pemilik',
        'kontak_pemilik',

        'tgl_perjanjian_sewa',
        'tgl_awal_sewa',
        'tgl_akhir_sewa',
        'ket_perjanjian_sewa',

        'nop',
        'tanggungan_pbb',
        'atas_nama_pbb',
        'masa_tanggungan_pbb',

        'status',
        'status_objek',
        'reject_reason',
        'approve_reason',
        'updated_by',
    ];

    protected $table = 'objek';

}
