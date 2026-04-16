<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadTemplatePkl extends Model
{
    protected $table = 'upload_template_pkl';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'File',
        'DeskripsiFile',
        'createdAt',
        'status',
    ];
}
