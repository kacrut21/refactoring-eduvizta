<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKategoriKuisioner extends Model
{
    protected $table = 'tipe_kategori_kuisioner';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Kode',
        'Nama',
        'Skala',
        'Keterangan',
    ];
}
