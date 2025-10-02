<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{

    use HasFactory;

    protected $primaryKey = 'id';

    public $increment = true;

    protected $fillable = [
        'module',
        'flag',
        'flag_desc',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $table = 'statuses';

}
