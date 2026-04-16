<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodePkl extends Model
{
    protected $table = 'periode_pkl';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NamaPeriode',
        'TanggalMulai',
        'TanggalSelesai',
        'TanggalMulaiPKL',
        'TanggalSelesaiPKL',
        'TahunID',
        'ProdiID',
        'JenjangID',
        'ProgramID',
        'status',
    ];
}
