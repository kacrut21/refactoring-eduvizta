<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniArtikel extends Model
{
    protected $table = 'alumni_tbl_artikel';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'alias',
        'isi',
        'event_date',
        'gambar',
        'status',
        'publish',
        'metatitle',
        'metakeywords',
        'metadescription',
    ];
}
