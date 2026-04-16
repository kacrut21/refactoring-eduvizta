<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaPkl extends Model
{
    protected $table = 'mahasiswa_pkl';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'MhswID',
        'MhswIDKelompok',
        'TahunID',
        'PeriodePKLID',
        'NamaIndustri',
        'AlamatIndustri',
        'PembimbingPKL',
        'Approve',
        'ProposalPKL',
        'FileSurat',
        'NIM',
        'user_id',
    ];
}