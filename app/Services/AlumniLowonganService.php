<?php

namespace App\Services;

use App\Models\AlumniLowongan;
use Illuminate\Support\Facades\DB;

class AlumniLowonganService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = DB::table('alumni_tbl_lowongan')
            ->select('alumni_tbl_lowongan.*')
            ->leftJoin('alumni_tbl_lamaran', 'alumni_tbl_lamaran.idlowongan', '=', 'alumni_tbl_lowongan.id');

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('alumni_tbl_lowongan.posisi', 'like', "%{$keyword}%")
                  ->orWhere('alumni_tbl_lowongan.katakunci', 'like', "%{$keyword}%");
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function count_all($keyword = '')
    {
        $query = DB::table('alumni_tbl_lowongan')
            ->leftJoin('alumni_tbl_lamaran', 'alumni_tbl_lamaran.idlowongan', '=', 'alumni_tbl_lowongan.id');

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('alumni_tbl_lowongan.posisi', 'like', "%{$keyword}%")
                  ->orWhere('alumni_tbl_lowongan.katakunci', 'like', "%{$keyword}%");
            });
        }

        return $query->count('alumni_tbl_lowongan.id');
    }

    public function get_id($id)
    {
        // Di CI3, d_lowongan butuh data perusahaan yang mungkin di-join atau diambil manual
        // Tapi di model CI3 get_id cuma row tabel lowongan.
        // Di view d_lowongan ada $row->namaperusahaan, di CI3 controller sepertinya tidak ada join.
        // Mungkin ada helper get_field yang dipanggil di view atau join di model.
        // Di model CI3 getData ada join, tapi get_id TIDAK ADA join.
        // Namun view d_lowongan pake $row->namaperusahaan. Saya tambahkan join agar aman.
        
        return DB::table('alumni_tbl_lowongan')
            ->select('alumni_tbl_lowongan.*', 'alumni_tbl_perusahaan.nama as namaperusahaan')
            ->leftJoin('alumni_tbl_perusahaan', 'alumni_tbl_lowongan.idperusahaan', '=', 'alumni_tbl_perusahaan.id')
            ->where('alumni_tbl_lowongan.id', $id)
            ->first();
    }

    public function get_jumlah_pelamar($id_lowongan)
    {
        return DB::table('alumni_tbl_lamaran')
            ->where('idlowongan', $id_lowongan)
            ->count();
    }

    public function add($data)
    {
        return DB::table('alumni_tbl_lowongan')->insertGetId($data);
    }

    public function edit($id, $data)
    {
        return DB::table('alumni_tbl_lowongan')->where('id', $id)->update($data);
    }

    public function delete($id)
    {
        return DB::table('alumni_tbl_lowongan')->where('id', $id)->delete();
    }
}
