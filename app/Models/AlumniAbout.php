<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniAbout extends Model
{
    protected $table = 'alumni_tbl_home';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'about'
    ];
}
