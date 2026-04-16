<?php

namespace App\Services;

use App\Models\AlumniLamaran;
use Illuminate\Support\Facades\DB;

class AlumniLamaranService
{
    public function get_data($limit, $offset, $idlowongan = '', $keyword = '')
    {
        $query = DB::table('alumni_tbl_lamaran')
            ->select('alumni_tbl_lamaran.*')
            ->join('alumni_tbl_lowongan', function($join) {
                $join->on('alumni_tbl_lowongan.id', '=', 'alumni_tbl_lamaran.idlowongan')
                     ->where('alumni_tbl_lowongan.status', '=', '1');
            })
            ->join('alumni_tbl_perusahaan', 'alumni_tbl_perusahaan.id', '=', 'alumni_tbl_lowongan.idperusahaan');

        if ($keyword) {
            $query->where('alumni_tbl_lamaran.nama', 'like', "%{$keyword}%");
        }

        if ($idlowongan) {
            $query->where('alumni_tbl_lamaran.idlowongan', $idlowongan);
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function count_all($idlowongan = '', $keyword = '')
    {
        $query = DB::table('alumni_tbl_lamaran')
            ->join('alumni_tbl_lowongan', function($join) {
                $join->on('alumni_tbl_lowongan.id', '=', 'alumni_tbl_lamaran.idlowongan')
                     ->where('alumni_tbl_lowongan.status', '=', '1');
            })
            ->join('alumni_tbl_perusahaan', 'alumni_tbl_perusahaan.id', '=', 'alumni_tbl_lowongan.idperusahaan');

        if ($keyword) {
            $query->where('alumni_tbl_lamaran.nama', 'like', "%{$keyword}%");
        }

        if ($idlowongan) {
            $query->where('alumni_tbl_lamaran.idlowongan', $idlowongan);
        }

        return $query->count('alumni_tbl_lamaran.id');
    }

    public function get_id($id)
    {
        return DB::table('alumni_tbl_lamaran')->where('id', $id)->first();
    }

    public function add($data)
    {
        return DB::table('alumni_tbl_lamaran')->insertGetId($data);
    }

    public function edit($id, $data)
    {
        return DB::table('alumni_tbl_lamaran')->where('id', $id)->update($data);
    }

    public function delete($id)
    {
        return DB::table('alumni_tbl_lamaran')->where('id', $id)->delete();
    }
}
