<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaWisuda extends Model
{
    protected $table = 'wisudawan';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $guarded = [];
}