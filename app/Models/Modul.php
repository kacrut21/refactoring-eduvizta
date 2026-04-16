<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    protected $table = 'modul';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Icon',
        'MdlGrpID',
        'Nama',
        'Script',
        'Urut',
        'AksesID',
        'Author',
        'Keyword',
    ];
}
