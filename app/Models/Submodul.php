<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submodul extends Model
{
    protected $table = 'submodul';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ModulID',
        'Nama',
        'Script',
        'Urut',
        'Author',
        'Keyword',
    ];
}
