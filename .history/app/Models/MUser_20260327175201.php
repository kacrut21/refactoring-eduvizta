<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MUser extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $guarded = [];
}
