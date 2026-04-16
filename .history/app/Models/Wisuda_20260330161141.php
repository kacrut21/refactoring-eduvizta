<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisuda extends Model
{
    use HasFactory;

    protected $table = 'wisuda';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NamaPeriode',
        'TanggalMulai',
        'TanggalSelesai',
        'TanggalWisuda',
        'Kuota',
        'KuotaTerisi',
        'TahunID',
        'NoSK',
        'TanggalSK',
        'Tempat',
        'AlamatTempat',
        'JamMulai',
        'JamSelesai',
        'status',
    ];
}