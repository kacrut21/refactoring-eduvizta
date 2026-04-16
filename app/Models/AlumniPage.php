<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniPage extends Model
{
    protected $table = 'alumni_tbl_page';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'namamenu',
        'isi',
        'link',
        'status',
    ];
}
