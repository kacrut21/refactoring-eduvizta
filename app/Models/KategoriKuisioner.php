<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKuisioner extends Model
{
    protected $table = 'kategori_kuisioner';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Urut',
        'Tipe',
    ];
}
