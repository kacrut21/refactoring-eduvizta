<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ListDosenKbkService
{
    /**
     * Migrasi dari: m_list_dosen_kbk::get_data()
     */
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = DB::table('karyawan')
            ->select('karyawan.*')
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'karyawan.ID')
                    ->where('user.TabelUserID', 1);
            })
            ->join('leveluser', function ($join) {
                $join->on('user.ID', '=', 'leveluser.UserID')
                    ->where('leveluser.LevelID', 90);
            });

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('karyawan.Nama', 'LIKE', "%{$keyword}%")
                    ->orWhere('karyawan.NIP', 'LIKE', "%{$keyword}%");
            });
        }

        $query->groupBy('karyawan.ID')
            ->orderBy('karyawan.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query->get();
    }

    /**
     * Migrasi dari: m_list_dosen_kbk::count_all()
     */
    public function count_all($keyword = '')
    {
        $query = DB::table('karyawan')
            ->select('karyawan.ID')
            ->join('user', function ($join) {
                $join->on('user.EntityID', '=', 'karyawan.ID')
                    ->where('user.TabelUserID', 1);
            })
            ->join('leveluser', function ($join) {
                $join->on('user.ID', '=', 'leveluser.UserID')
                    ->where('leveluser.LevelID', 90);
            });

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('karyawan.Nama', 'LIKE', "%{$keyword}%")
                    ->orWhere('karyawan.NIP', 'LIKE', "%{$keyword}%");
            });
        }

        return $query->groupBy('karyawan.ID')->get()->count();
    }

    /**
     * Migrasi dari: m_list_dosen_kbk::delete()
     */
    public function delete_multiple($checkid = [])
    {
        if (empty($checkid) || !is_array($checkid)) {
            return 0;
        }

        return DB::table('karyawan')->whereIn('ID', $checkid)->delete();
    }
}
