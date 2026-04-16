<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RKuisMhsw extends Model
{
    protected $table = 'r_kuisioner_mahasiswa';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Kuisioner_id',
        'MhswID',
        'DosenID',
        'TahunID',
        'JadwalID',
        'Rate',
        'Komentar',
        'CreatedAt',
    ];
}
