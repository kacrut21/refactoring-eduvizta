<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kampus extends Model
{
    protected $table = 'kampus';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'IdentitasID',
        'Nama',
        'Alamat',
        'Kota',
        'Telepon',
        'Fax',
    ];
}
