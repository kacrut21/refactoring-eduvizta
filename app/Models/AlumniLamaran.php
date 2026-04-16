<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniLamaran extends Model
{
    protected $table = 'alumni_tbl_lamaran';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'idlowongan',
        'nama',
        'email',
        'hp',
        'pesan',
        'file',
        'status',
        'tgl_lamar',
    ];
}
