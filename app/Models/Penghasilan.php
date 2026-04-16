<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghasilan extends Model
{
    protected $table = 'penghasilan';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Default',
    ];
}
