<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'perihal',
        'keterangan',
        'Tanggal',
        'TanggalInput',
        'TanggalExpire',
        'File',
        'TabelUserID',
        'EntityID',
        'Nama',
    ];
}
