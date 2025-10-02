<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ban_perpanjang_sewa_reguler_attachment extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'id_ban_perpanjang_sewa_reguler',
        'filename',
        'path',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $table = 'ban_perpanjang_sewa_reguler_attachments';

}
