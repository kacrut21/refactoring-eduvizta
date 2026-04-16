<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatKkn extends Model
{
    protected $table = 'tempat_kkn';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'TahunID',
        'Kuota',
        'Nama',
        'Alamat',
        'DosenID',
        'StatusPublish',
    ];
}
