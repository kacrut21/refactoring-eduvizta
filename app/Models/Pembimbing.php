<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembimbing extends Model
{
    protected $table = 'pembimbing';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'PembimbingID',
        'Nama',
        'PembimbingType',
        'approval',
    ];
}
