<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniFormulir extends Model
{
    protected $table = 'alumni_tbl_formulir';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'tahun',
        'judulform',
        'deskripsi',
        'wording_daftar',
        'texthome',
        'listfield',
        'customkey',
        'status',
        'type', // Untuk DEFAULT dsb
    ];
}
