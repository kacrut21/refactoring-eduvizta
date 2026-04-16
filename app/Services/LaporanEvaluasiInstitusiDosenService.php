<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LaporanEvaluasiInstitusiDosenService
{
    public function getDataWith($select, $where, $table, $groupBy, $orderBy, $tipe, $limit = null, $offset = null)
    {
        $query = DB::table($table);

        if ($select) {
            $query->select(DB::raw($select));
        }

        if ($where) {
            $query->where($where);
        }

        if ($groupBy) {
            $query->groupBy($groupBy);
        }

        if ($orderBy) {
            $query->orderBy($orderBy[0], $orderBy[1]);
        }

        if ($limit !== null) {
            $query->take((int) $limit);
            if ($offset !== null) {
                $query->skip((int) $offset);
            }
        }

        if ($tipe == 1) {
            return $query->first();
        }

        return $query->get()->toArray();
    }

    public function getDataEvaluasiInstitusiDosen($keyword, $limit, $offset)
    {
        $query = DB::table('m_kuisioner')
            ->select('m_kuisioner.*')
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID')
            ->where('kategori_kuisioner.Tipe', 'dosenkelayanan');

        if (!empty($keyword)) {
            $query->where('m_kuisioner.Pernyataan', 'LIKE', '%' . $keyword . '%');
        }

        $query->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC');

        if ($limit) {
            $query->take((int) $limit);
            if ($offset !== null) {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->toArray();
    }

    public function countDataEvaluasiInstitusiDosen($keyword)
    {
        $query = DB::table('m_kuisioner')
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID')
            ->where('kategori_kuisioner.Tipe', 'dosenkelayanan');

        if (!empty($keyword)) {
            $query->where('m_kuisioner.Pernyataan', 'LIKE', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function getRateInstitusiDosen($tahunSemester, $kuisionerID)
    {
        return DB::table('r_kuisioner_dosen')
            ->select('r_kuisioner_dosen.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_dosen.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_dosen.TahunID', $tahunSemester)
            ->where('kategori_kuisioner.Tipe', 'dosenkelayanan')
            ->where('m_kuisioner.ID', $kuisionerID)
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }
}
