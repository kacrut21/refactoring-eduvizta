<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniSubkanal extends Model
{
    protected $table = 'alumni_tbl_subkanal';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'idkanal',
        'namamenu',
        'link',
        'url',
        'status',
        'urutan',
    ];

    public function kanal()
    {
        return $this->belongsTo(AlumniKanal::class, 'idkanal', 'id');
    }

    public function childsubkanals()
    {
        return $this->hasMany(AlumniChildsubkanal::class, 'idsubkanal', 'id');
    }
}
