<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniDaftaralumni extends Model
{
    protected $table = 'daftar_alumni';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NIM',
        'Nama',
        'ProdiID',
        'judul',
        'deskripsi',
        'urldaftaralumni',
        'status',
    ];
}
