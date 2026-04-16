<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniLowongan extends Model
{
    protected $table = 'alumni_tbl_lowongan';
    protected $primaryKey = 'id';
    public $timestamps = false; // CI3 models don't use Laravel's default timestamps

    protected $fillable = [
        'idperusahaan',
        'posisi',
        'alamat',
        'kota',
        'minimal_gaji',
        'maksimal_gaji',
        'gaji_nego',
        'dihitung_per',
        'dibayar_per',
        'jumlah_posisi',
        'tipe',
        'jenis_waktu',
        'shift_kerja',
        'hari_kerja',
        'tanggal_mulai',
        'tgl_expired',
        'status',
        'deskripsi',
        'tahapan',
        'syarat',
        'fasilitas',
        'katakunci',
    ];
}
