<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPendaftaran extends Model
{
    protected $table = 'jenis_pendaftaran';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Kode',
        'Nama',
        'Aktif',
        'ProsesBuka',
    ];
}
