<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurusanSekolah extends Model
{
    protected $table = 'jurusansekolah';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Kode',
        'Nama',
        'ProdiID',
    ];
}
