<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ban_suntik_tahun_instansi_sewa extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'id_ban_suntik_tahun_instansi',
        'sewa',
        'amount',
        'service_charge',
        'keterangan',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $table = 'ban_suntik_tahun_instansi_sewas';

}
