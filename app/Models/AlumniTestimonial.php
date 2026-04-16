<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniTestimonial extends Model
{
    protected $table = 'alumni_tbl_testimonial';
    protected $primaryKey = 'id';
    public $timestamps = false; // CI3 models don't use Laravel's default timestamps

    protected $fillable = [
        'npm',
        'testimonial',
    ];
}
