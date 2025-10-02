<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan_lokasi extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'nomor_pengajuan',
        'jenis_objek',
        'bentuk_objek',
        'sewa_beli',
        'PIC',
        'tlp_PIC',
        'alamat_lengkap',
        'RT',
        'RW',
        'Kota',
        'Kecamatan',
        'Kelurahan',
        'Wilayah',
        'perkiraan_biaya_sewa',
        'periode_sewa',
        'lokasi',
        'panjang_bangunan',
        'lebar_bangunan',
        'panjang_tanah',
        'lebar_tanah',
        'hak_atas_tanah',
        'PBG',
        'Keterangan_PBG',
        'sumber_air',
        'keterangan_sumber_air',
        'sumber_listrik',
        'keterangan_sumber_listrik',
        'Keterangan',
        'tanggal_pengajuan',
        'status_pengajuan',
        'reject_reason',
        'updated_by',
    ];

    protected $table = 'pengajuan_lokasi';

}
