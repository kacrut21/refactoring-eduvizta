<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuisioner extends Model
{
    protected $table = 'm_kuisioner';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Pernyataan',
        'Statement',
        'KategoriKuisionerID',
        'TipeQuis',
        'Urut',
        'ProdiID',
    ];
}
