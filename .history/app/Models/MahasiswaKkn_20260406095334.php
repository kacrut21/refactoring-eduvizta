<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaKkn extends Model
{
    protected $table = 'mahasiswa_kkn';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'MhswID',
        'MhswIDKelompok',
        'TahunID',
        'PeriodeKKNID',
        'NamaTempatKKN',
        'AlamatTempatKKN',
        'PembimbingKKN',
        'Approve',
        'user_id',
    ];
}
