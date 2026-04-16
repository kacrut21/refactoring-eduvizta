<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeSidang extends Model
{
    protected $table = 'periode_sidang';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NamaPeriode',
        'TanggalMulai',
        'TanggalSelesai',
        'TahunID',
        'ProdiID',
        'JenjangID',
        'ProgramID',
        'status',
        'createdAt',
    ];
}
