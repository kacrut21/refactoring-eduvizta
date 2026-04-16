<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModulGrup extends Model
{
    protected $table = 'modulgrup';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Ikon',
        'Urut',
        'AksesID',
        'MasterModulID',
        'Script',
        'Keterangan',
    ];
}
