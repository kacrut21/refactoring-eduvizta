<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetPembimbing extends Model
{
    protected $table = 'setpembimbing';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'PembimbingID',
        'DosenID',
        'MhswID',
        'NPM',
        'TahunIDMulaiBerlaku',
    ];
}
