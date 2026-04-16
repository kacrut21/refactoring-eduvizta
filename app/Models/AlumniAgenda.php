<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniAgenda extends Model
{
    protected $table = 'alumni_tbl_agenda';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'alias',
        'isi',
        'tanggal',
        'waktu',
        'tempat',
        'gambar',
        'publish',
        'metatitle',
        'metakeywords',
        'metadescription',
    ];
}
