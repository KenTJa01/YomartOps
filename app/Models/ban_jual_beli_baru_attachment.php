<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ban_jual_beli_baru_attachment extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'id_ban_jual_beli_baru',
        'filename',
        'path',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $table = 'ban_jual_beli_baru_attachments';

}
