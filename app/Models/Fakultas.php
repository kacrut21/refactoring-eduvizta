<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $table = 'fakultas';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'FakultasID',
        'IdentitasID',
        'Nama',
        'Dekan',
        'Singkatan',
        'NamaInggris',
    ];
}
