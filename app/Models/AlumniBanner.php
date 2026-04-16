<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniBanner extends Model
{
    protected $table = 'alumni_tbl_banner';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'deskripsi',
        'link',
        'image',
        'status',
    ];
}
