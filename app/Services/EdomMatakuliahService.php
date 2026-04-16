<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class EdomMatakuliahService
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

    public function getDataJadwalRekapNilaiEDOM($tahunSemester, $prodiID, $keyword, $limit, $offset)
    {
        $query = DB::table('jadwal')
            ->select('jadwal.*', 'detailkurikulum.MKKode', 'detailkurikulum.Nama', 'detailkurikulum.Semester', 'programstudi.Nama as NamaProdi')
            ->join('detailkurikulum', 'jadwal.DetailKurikulumID', '=', 'detailkurikulum.ID')
            ->leftJoin('programstudi', 'programstudi.ID', '=', 'jadwal.ProdiID')
            ->join('r_kuisioner_mahasiswa', 'jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->where('jadwal.TahunID', $tahunSemester);

        if (!empty($prodiID)) {
            $query->where('jadwal.ProdiID', $prodiID);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('detailkurikulum.Nama', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('detailkurikulum.MKKode', 'LIKE', '%' . $keyword . '%');
            });
        }

        $query->groupBy('jadwal.ID')
            ->orderBy(DB::raw('(SUM(r_kuisioner_mahasiswa.Rate)/(COUNT(r_kuisioner_mahasiswa.ID)*5))*100'), 'DESC');

        if ($limit !== null) {
            $query->take((int) $limit);
            if ($offset !== null) {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->toArray();
    }

    public function countDataJadwalRekapNilaiEDOM($tahunSemester, $prodiID, $keyword)
    {
        $query = DB::table('jadwal')
            ->join('detailkurikulum', 'jadwal.DetailKurikulumID', '=', 'detailkurikulum.ID')
            ->join('r_kuisioner_mahasiswa', 'jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
            ->where('jadwal.TahunID', $tahunSemester);

        if (!empty($prodiID)) {
            $query->where('jadwal.ProdiID', $prodiID);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('detailkurikulum.Nama', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('detailkurikulum.MKKode', 'LIKE', '%' . $keyword . '%');
            });
        }

        return $query->distinct('jadwal.ID')->count('jadwal.ID');
    }

    public function getRateByJadwal($JadwalID, $TahunID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('r_kuisioner_mahasiswa.JadwalID', $JadwalID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getDetailRate($DosenID, $TahunID, $JadwalID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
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
