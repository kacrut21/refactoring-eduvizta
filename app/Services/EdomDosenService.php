<?php

namespace App\Services;

use App\Models\RKuisMhsw;
use Illuminate\Support\Facades\DB;

class EdomDosenService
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

    public function getDataDosenRekapNilaiEDOM2($tahunSemester, $prodiID, $keyword, $limit, $offset)
    {
        $query = DB::table('r_kuisioner_mahasiswa')
            ->select('dosen.ID', 'dosen.Nama as NamaDosen', 'dosen.Kelamin', 'dosen.Foto', 'dosen.NIP', 'dosen.NIDN', 'programstudi.Nama as NamaProdi')
            ->join('dosen', 'dosen.ID', '=', 'r_kuisioner_mahasiswa.DosenID')
            ->leftJoin('programstudi', 'programstudi.ID', '=', 'dosen.ProdiID')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester);

        if (!empty($prodiID)) {
            $query->where('dosen.prodiID', $prodiID);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('dosen.Nama', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('dosen.NIP', 'LIKE', '%' . $keyword . '%');
            });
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

    public function countDataDosenRekapNilaiEDOM2($tahunSemester, $prodiID, $keyword)
    {
        $query = DB::table('r_kuisioner_mahasiswa')
            ->join('dosen', 'dosen.ID', '=', 'r_kuisioner_mahasiswa.DosenID')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester);

        if (!empty($prodiID)) {
            $query->where('dosen.prodiID', $prodiID);
        }

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('dosen.Nama', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('dosen.NIP', 'LIKE', '%' . $keyword . '%');
            });
        }

        return $query->distinct('r_kuisioner_mahasiswa.DosenID')->count('r_kuisioner_mahasiswa.DosenID');
    }

    public function getDataRate($tahunSemester, array $id_dosen)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala', DB::raw('SUM(tipe_kategori_kuisioner.Skala) AS total_skala'), DB::raw('SUM(r_kuisioner_mahasiswa.Rate) AS total_rate'))
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester)
            ->whereIn('r_kuisioner_mahasiswa.DosenID', $id_dosen)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->groupBy('r_kuisioner_mahasiswa.DosenID')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getMkData($DosenID, $TahunID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'jadwal.DetailKurikulumID', 'jadwal.ID as jadwalid', 'jadwal.DetailKurikulumID as detkur', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->leftJoin('jadwal', function ($join) use ($TahunID) {
                $join->on('r_kuisioner_mahasiswa.JadwalID', '=', 'jadwal.ID')
                    ->where('jadwal.TahunID', '=', $TahunID);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('r_kuisioner_mahasiswa.DosenID', $DosenID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getDetailData($DosenID, $TahunID, $DetKurID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($TahunID, $DetKurID) {
                $join->on('jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
                    ->where('jadwal.TahunID', '=', $TahunID)
                    ->where('jadwal.DetailKurikulumID', '=', $DetKurID);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $TahunID)
            ->where('r_kuisioner_mahasiswa.DosenID', $DosenID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->whereNotNull('r_kuisioner_mahasiswa.Rate')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getPdfPerDosenData($dosenID, $tahunSemester)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($tahunSemester) {
                $join->on('jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
                    ->where('jadwal.TahunID', '=', $tahunSemester);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester)
            ->where('r_kuisioner_mahasiswa.DosenID', $dosenID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getListKuisioner($detailkurikulumID, $tahunSemester, $dosenID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('kategori_kuisioner.ID as KategoriKuisionerID', 'r_kuisioner_mahasiswa.Rate', 'r_kuisioner_mahasiswa.Kuisioner_id', 'r_kuisioner_mahasiswa.MhswID', 'tipe_kategori_kuisioner.Skala')
            ->join('jadwal', 'jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID')
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('jadwal.DetailKurikulumID', $detailkurikulumID)
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester)
            ->where('r_kuisioner_mahasiswa.DosenID', $dosenID)
            ->where('m_kuisioner.TipeQuis', 'Pilih')
            ->get()->toArray();
    }

    public function getExcelPerDosen2Data($dosenID, $jadwalID, $tahunSemester)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'm_kuisioner.Urut', 'm_kuisioner.ID as KuisionerID', 'm_kuisioner.TipeQuis')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($tahunSemester, $jadwalID) {
                $join->on('jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
                    ->where('jadwal.TahunID', '=', $tahunSemester)
                    ->where('jadwal.ID', '=', $jadwalID);
            })
            ->where('r_kuisioner_mahasiswa.TahunID', $tahunSemester)
            ->where('r_kuisioner_mahasiswa.DosenID', $dosenID)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->orderBy('m_kuisioner.KategoriKuisionerID', 'ASC')
            ->get()->toArray();
    }

    public function getExcelPerDosenPerMkData($tahun, $mk, $id)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->select('r_kuisioner_mahasiswa.*', 'm_kuisioner.KategoriKuisionerID as KategoriKuisionerID', 'm_kuisioner.TipeQuis', 'kategori_kuisioner.Nama as KategoriKuisionerNama', 'tipe_kategori_kuisioner.Skala', 'jadwal.KelasID')
            ->join('m_kuisioner', 'm_kuisioner.ID', '=', 'r_kuisioner_mahasiswa.Kuisioner_id')
            ->join('kategori_kuisioner', 'm_kuisioner.KategoriKuisionerID', '=', 'kategori_kuisioner.ID')
            ->join('jadwal', function ($join) use ($tahun, $mk) {
                $join->on('jadwal.ID', '=', 'r_kuisioner_mahasiswa.JadwalID')
                    ->where('jadwal.TahunID', '=', $tahun)
                    ->where('jadwal.DetailKurikulumID', '=', $mk);
            })
            ->leftJoin('tipe_kategori_kuisioner', 'tipe_kategori_kuisioner.Kode', '=', 'kategori_kuisioner.Tipe')
            ->where('r_kuisioner_mahasiswa.TahunID', $tahun)
            ->where('r_kuisioner_mahasiswa.DosenID', $id)
            ->where('kategori_kuisioner.Tipe', 'dosen')
            ->whereNotNull('r_kuisioner_mahasiswa.Rate')
            ->orderBy('r_kuisioner_mahasiswa.Kuisioner_id', 'ASC')
            ->get()->toArray();
    }
}
