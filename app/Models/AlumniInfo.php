<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniInfo extends Model
{
    protected $table = 'alumni_info';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'email',
        'telepon',
        'fax',
        'youtube',
        'twitter',
        'facebook',
        'instagram',
        'whatsapp',
        'logo',
    ];
}
