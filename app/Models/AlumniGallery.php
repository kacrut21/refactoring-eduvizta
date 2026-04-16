<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniGallery extends Model
{
    protected $table = 'alumni_tbl_gallery';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'gambar',
    ];
}
