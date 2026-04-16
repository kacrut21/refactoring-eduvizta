<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenjang extends Model
{
    protected $table = 'jenjang';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'JenjangID',
        'Nama',
        'NamaInggris',
        'NamaPanjang',
        'NamaPanjang2',
        'IstilahTugasAkhir',
        'JumlahSemester',
    ];
}
