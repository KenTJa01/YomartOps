<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'kode_bank',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $table = 'banks';

}
