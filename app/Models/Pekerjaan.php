<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pekerjaan extends Model
{
    protected $table = 'pekerjaan';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Default',
    ];
}
