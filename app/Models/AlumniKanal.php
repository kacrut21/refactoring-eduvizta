<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniKanal extends Model
{
    protected $table = 'alumni_tbl_kanal';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'namamenu',
        'link',
        'icon',
        'url',
        'status',
        'megamenu',
        'urutan',
    ];

    public function subkanals()
    {
        return $this->hasMany(AlumniSubkanal::class, 'idkanal', 'id');
    }
}
