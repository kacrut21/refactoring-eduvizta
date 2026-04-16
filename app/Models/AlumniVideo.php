<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniVideo extends Model
{
    protected $table = 'alumni_tbl_video';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'deskripsi',
        'urlvideo',
        'status',
    ];
}
