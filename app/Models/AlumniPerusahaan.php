<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniPerusahaan extends Model
{
    protected $table = 'alumni_tbl_perusahaan';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'alamat',
        'kota',
        'namauser',
        'jabatanuser',
        'telepon',
        'email',
        'password',
        'status',
        'logo',
    ];
}
