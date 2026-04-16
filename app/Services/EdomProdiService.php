<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class EdomProdiService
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

    public function getProdiRekap($tahunSemester, $keyword = null)
    {
        $query = DB::table('jadwal')
            ->select('programstudi.*', DB::raw('GROUP_CONCAT(DISTINCT r_kuisioner_mahasiswa.JadwalID) AS JadwalIDs'), 'jadwal.ProdiID', DB::raw('SUM(r_kuisioner_mahasiswa.Rate) as JumlahRate'), DB::raw('COUNT(r_kuisioner_mahasiswa.ID) as RecData'), 'tipe_kategori_kuisioner.Skala')
            ->join('r_kuisioner_mahasiswa', 'jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->leftJoin('programstudi', 'programstudi.ID', '=', 'jadwal.ProdiID')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->where('jadwal.TahunID', $tahunSemester);

        if ($keyword) {
            $query->where('programstudi.Nama', 'LIKE', '%' . $keyword . '%');
        }

        return $query->groupBy('jadwal.ProdiID')->get()->toArray();
    }

    public function getMkByProdi($ProdiID, $TahunID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'jadwal.DetailKurikulumID', 'jadwal.ID as jadwalid', DB::raw('SUM(r_kuisioner_mahasiswa.Rate) as JumlahRate'), DB::raw('COUNT(r_kuisioner_mahasiswa.ID) as RecData'), 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($TahunID) {
                $join->on('r_kuisioner_mahasiswa.JadwalID', '=', 'jadwal.ID')
                    ->where('jadwal.TahunID', '=', $TahunID);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('jadwal.ProdiID', $ProdiID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->groupBy('r_kuisioner_mahasiswa.JadwalID', 'kategori_kuisioner.ID')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getDosenByJadwal($prodiID, $TahunID, $JadwalID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($TahunID) {
                $join->on('r_kuisioner_mahasiswa.JadwalID', '=', 'jadwal.ID')
                    ->where('jadwal.TahunID', '=', $TahunID);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('r_kuisioner_mahasiswa.JadwalID', $JadwalID)
            ->where('jadwal.ProdiID', $prodiID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getDetailRate($DosenID, $TahunID, $JadwalID, $prodiID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($TahunID, $prodiID) {
                $join->on('r_kuisioner_mahasiswa.JadwalID', '=', 'jadwal.ID')
                    ->where('jadwal.TahunID', '=', $TahunID)
                    ->where('jadwal.ProdiID', '=', $prodiID);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('r_kuisioner_mahasiswa.DosenID', $DosenID)
            ->where('r_kuisioner_mahasiswa.JadwalID', $JadwalID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }
}
