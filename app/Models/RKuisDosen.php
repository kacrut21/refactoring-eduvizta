<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RKuisDosen extends Model
{
    protected $table = 'r_kuisioner_dosen';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Kuisioner_id',
        'DosenID',
        'TahunID',
        'Rate',
        'Komentar',
        'CreatedAt',
    ];
}
