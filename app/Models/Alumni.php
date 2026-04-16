<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';
    protected $primaryKey = 'MhswID';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'MhswID',
        // Tambahkan field lain jika ada di tabel alumni
    ];
}
