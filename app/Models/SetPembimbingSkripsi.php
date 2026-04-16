<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetPembimbingSkripsi extends Model
{
    protected $table = 'skripsi';
    protected $primaryKey = 'ID';
    
    // Disable laravel timestamps if CI3 doesn't use them (or use standard)
    public $timestamps = false;

    protected $guarded = [];
}
