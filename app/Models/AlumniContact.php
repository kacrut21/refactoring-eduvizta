<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniContact extends Model
{
    protected $table = 'alumni_tbl_contact';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'tanggal',
        'isi',
    ];
}
