<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterModul extends Model
{
    protected $table = 'mastermodul';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Urut',
        'Nama',
    ];
}
