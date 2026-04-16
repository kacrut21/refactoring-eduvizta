<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetupJumlahPenguji extends Model
{
    protected $table = 'setup_jumlah_penguji';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'JenjangID',
        'JumlahPenguji',
        'createdAt',
    ];
}