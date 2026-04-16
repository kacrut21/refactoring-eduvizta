<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniChildsubkanal extends Model
{
    protected $table = 'alumni_tbl_childsubkanal';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'idsubkanal',
        'namamenu',
        'link',
        'url',
        'status',
        'urutan',
    ];

    public function subkanal()
    {
        return $this->belongsTo(AlumniSubkanal::class, 'idsubkanal', 'id');
    }
}
