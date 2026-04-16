<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LaporanEvaluasiInstitusiMahasiswaService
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

    public function getDataEvaluasiInstitusi($keyword, $limit, $offset)
    {
        $query = DB::table('m_kuisioner')
            ->select('m_kuisioner.*')
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID')
            ->where('kategori_kuisioner.Tipe', 'institusi');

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

    public function countDataEvaluasiInstitusi($keyword)
    {
        $query = DB::table('m_kuisioner')
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID')
            ->where('kategori_kuisioner.Tipe', 'institusi');

        if (!empty($keyword)) {
            $query->where('m_kuisioner.Pernyataan', 'LIKE', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function getRateInstitusi($tahunSemester, $kuisionerID, $prodiID = null, $tahunMasuk = null)
    {
        $query = DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('mahasiswa', 'mahasiswa.ID', '=', 'r_kuisioner_mahasiswa.MhswID')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester)
            ->where('kategori_kuisioner.Tipe', 'institusi')
            ->where('m_kuisioner.ID', $kuisionerID);

        if (!empty($prodiID)) {
            $query->where('mahasiswa.ProdiID', $prodiID);
        }
        if (!empty($tahunMasuk)) {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }

        $query->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC');

        return $query->get()->toArray();
    }
}
