<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class EdomKriteriaService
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

    public function getDataDosenRekapNilaiEDOM($tahunSemester, $prodiID, $keyword, $limit, $offset)
    {
        $query = DB::table('r_kuisioner_mahasiswa')
            ->select('dosen.*', 'programstudi.Nama as NamaProdi')
            ->join('dosen', 'dosen.ID', '=', 'r_kuisioner_mahasiswa.DosenID')
            ->leftJoin('programstudi', 'programstudi.ID', '=', 'dosen.ProdiID')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester);

        if (!empty($prodiID)) {
            $query->where('dosen.ProdiID', $prodiID);
        }

        if (!empty($keyword)) {
            $query->where('dosen.Nama', 'LIKE', '%' . $keyword . '%');
        }

        $query->groupBy('r_kuisioner_mahasiswa.DosenID')
            ->orderBy(DB::raw('(SUM(r_kuisioner_mahasiswa.Rate)/(COUNT(r_kuisioner_mahasiswa.ID)*5))*100'), 'DESC');

        if ($limit !== null) {
            $query->take((int) $limit);
            if ($offset !== null) {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->toArray();
    }

    public function getRateByDosen($DosenID, $TahunID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('r_kuisioner_mahasiswa.DosenID', $DosenID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }
}
