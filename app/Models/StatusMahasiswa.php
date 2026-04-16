<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusMahasiswa extends Model
{
    protected $table = 'statusmahasiswa';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'KdStatus',
        'Nama',
        'KodeDikti',
    ];
}
