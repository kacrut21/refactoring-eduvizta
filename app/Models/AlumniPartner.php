<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniPartner extends Model
{
    protected $table = 'alumni_tbl_partner';
    protected $primaryKey = 'id';
    public $timestamps = false; // CI3 model tidak menggunakan timestamps bawaan Laravel

    protected $fillable = [
        'nama',
        'logo',
        'link',
    ];
}
