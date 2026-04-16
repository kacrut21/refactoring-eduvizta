<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeKkn extends Model
{
    protected $table = 'periode_kkn';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NamaPeriode',
        'TanggalMulai',
        'TanggalSelesai',
        'TanggalMulaiKKN',
        'TanggalSelesaiKKN',
        'TahunID',
        'ProdiID',
        'JenjangID',
        'ProgramID',
        'status',
    ];
}
