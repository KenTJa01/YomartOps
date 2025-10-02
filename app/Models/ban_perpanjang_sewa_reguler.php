<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ban_perpanjang_sewa_reguler extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'nomor_ban',
        'no_objek',
        'jenis_ban',
        'lokasi',
        'tempat_nego',
        'negosiator_yomart',
        'negosiator_pemilik',
        'tlp_negosiator_pemilik',
        'keterangan_pemilik',

        'sewa_beli',
        'bentuk_objek_sewa',
        'alamat_lengkap',
        'rt',
        'rw',
        'kota',
        'kecamatan',
        'kelurahan',
        'wilayah',
        'panjang_bangunan',
        'lebar_bangunan',
        'panjang_tanah',
        'lebar_tanah',
        'hak_atas_tanah',
        'nama_pemilik',

        'harga_sewa',
        'start_date_periode_sewa',
        'end_date_periode_sewa',
        'keterangan_periode_sewa',
        'termin_bayar',
        'keterangan_termin',
        'uang_muka',
        'keterangan_uang_muka',
        'beban_pph',

        'no_rekening',
        'atas_nama_rekening',
        'bank',
        'bank_kota',
        'beban_pbb',
        'keterangan_pbb',
        'catatan',
        'created_by',
        'updated_by',
    ];


    protected $table = 'ban_perpanjang_sewa_regulers';

}
