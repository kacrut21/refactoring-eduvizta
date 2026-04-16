<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $table = 'programstudi';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'FakultasID',
        'ProdiID',
        'KodePMB',
        'JenjangID',
        'KaProdiID',
        'ProdiDiktiID',
        'Nama',
        'NamaInggris',
        'Akreditasi',
        'NoSK',
        'TglSK',
        'TglAK',
        'StatusID',
        'Email',
        'TglBerdiri',
        'AwalLapor',
        'NoSKBAN',
        'TglSKBAN',
        'TglABAN',
        'TelponKaprodi',
        'Telepon',
        'Fax',
        'Operator',
        'TelponOperator',
        'Gelar',
        'SingkatanGelar',
        'GelarInggris',
        'Inisial',
        'Singkatan',
        'Visi',
        'Misi',
        'TandaTanganKetuaProdi',
    ];
}
