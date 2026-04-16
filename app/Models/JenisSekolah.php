<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSekolah extends Model
{
    protected $table = 'jenissekolah';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'KdJenSekolah',
        'Nama',
        'JurusanSekolahID',
    ];
}
