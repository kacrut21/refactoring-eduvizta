<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class VerifikasiLayakWisudaService
{
    public function getData($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword, $limit, $offset)
    {
        $query = $this->baseDataQuery($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword, true);

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function countData($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword)
    {
        return $this->baseDataQuery($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword, false)
            ->get()
            ->count();
    }

    public function getKurikulum($programID, $prodiID)
    {
        $identitas = DB::table('programstudi')->select('ID')->get();
        $tempArray = $identitas->pluck('ID')->filter()->values()->all();

        $query = DB::table('kurikulum')
            ->select([
                'kurikulum.ID as kurikulumID',
                'kurikulum.Nama as namaKurikulum',
            ]);

        if (!empty($programID)) {
            $query->whereRaw('FIND_IN_SET(?, kurikulum.Program)', [$programID]);
        }

        if (!empty($prodiID)) {
            $query->whereRaw('FIND_IN_SET(?, kurikulum.Prodi2)', [$prodiID]);
        } elseif (!empty($tempArray)) {
            $query->whereRaw('CONCAT(",", Prodi2, ",") REGEXP ?', [',(' . implode('|', $tempArray) . '),']);
        }

        return $query
            ->orderBy('kurikulum.Nama', 'ASC')
            ->get();
    }

    public function getKelas($prodiID)
    {
        return DB::table('kelas')
            ->select([
                'kelas.ID as kelasID',
                'kelas.Nama as namaKelas',
            ])
            ->where(function ($query) use ($prodiID) {
                $query->where('ProdiID', $prodiID)
                    ->orWhere('ProdiID', 0);
            })
            ->orderBy('kelas.Nama', 'ASC')
            ->get();
    }

    public function getTahunMasuk($programID = '', $prodiID = '', $kurikulumID = '')
    {
        $query = DB::table('mahasiswa')
            ->selectRaw('DISTINCT TahunMasuk as tahunMasuk');

        if (!empty($programID)) {
            $query->where('ProgramID', $programID);
        }

        if (!empty($prodiID)) {
            $query->where('ProdiID', $prodiID);
        }

        if (!empty($kurikulumID)) {
            $query->where('KurikulumID', $kurikulumID);
        }

        return $query
            ->where('TahunMasuk', '!=', '')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function updateWisuda($id, $wisuda)
    {
        return DB::table('mahasiswa')
            ->where('ID', $id)
            ->update(['Wisuda' => $wisuda]);
    }

    protected function baseDataQuery($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword, $withKeteranganStatus)
    {
        $kar = get_id(Session::get('EntityID'), 'karyawan');
        $arrProdi = !empty($kar->ProdiID) ? explode(',', $kar->ProdiID) : [];
        $levelKode = explode(',', (string) Session::get('LevelKode'));

        $cicilanSubquery = DB::raw('(select TagihanMahasiswaID,sum(Jumlah) as Jumlah from cicilan_tagihan_mahasiswa group by TagihanMahasiswaID) as cicilan_tagihan_mahasiswa');

        $query = DB::table('mahasiswa')
            ->selectRaw('mahasiswa.NPM as npm,
                mahasiswa.Nama as namaMahasiswa,
                program.Nama as namaProgram,
                programstudi.Nama as namaProdi,
                kelas.Nama as namaKelas,
                kurikulum.Nama as namaKurikulum,
                mahasiswa.TahunMasuk as tahunMasuk,
                mahasiswa.StatusPindahan as statusPindahan,
                mahasiswa.Wisuda,
                mahasiswa.ID,
                ifnull(SUM(tagihan_mahasiswa.Jumlah),0) AS TotalTagihan,
                ifnull(SUM(cicilan_tagihan_mahasiswa.Jumlah),0) AS TotalCicilan,
                IF((ifnull(SUM(cicilan_tagihan_mahasiswa.Jumlah),0) >= ifnull(SUM(tagihan_mahasiswa.Jumlah),0)),1,0) AS StatusBayar', false)
            ->leftJoin('program', 'program.ID', '=', 'mahasiswa.ProgramID')
            ->leftJoin('programstudi', 'programstudi.ID', '=', 'mahasiswa.ProdiID')
            ->leftJoin('kelas', 'kelas.ID', '=', 'mahasiswa.KelasID')
            ->leftJoin('kurikulum', 'kurikulum.ID', '=', 'mahasiswa.KurikulumID')
            ->leftJoin('tagihan_mahasiswa', function ($join) {
                $join->on('tagihan_mahasiswa.MhswID', '=', 'mahasiswa.ID')
                    ->where('tagihan_mahasiswa.JenisBiayaID', '!=', 57);
            })
            ->leftJoin($cicilanSubquery, 'cicilan_tagihan_mahasiswa.TagihanMahasiswaID', '=', 'tagihan_mahasiswa.ID')
            ->join('rencanastudi', 'rencanastudi.MhswID', '=', 'mahasiswa.ID')
            ->join('detailkurikulum', function ($join) {
                $join->on('rencanastudi.DetailKurikulumID', '=', 'detailkurikulum.ID')
                    ->where('detailkurikulum.JenisMKID', '=', '4');
            });

        if ($withKeteranganStatus) {
            $query->join('keteranganstatusmahasiswa', function ($join) {
                $join->on('keteranganstatusmahasiswa.MhswID', '=', 'mahasiswa.ID')
                    ->where('StatusMahasiswaID', '=', 1)
                    ->where('mahasiswa.statusMhswID', '=', '1');
            });
        }

        if (!empty($programID)) {
            $query->where('mahasiswa.ProgramID', $programID);
        }

        if (!empty($prodiID)) {
            $query->where('mahasiswa.ProdiID', $prodiID);
        } elseif (!in_array('SPR', $levelKode, true) && !empty($arrProdi)) {
            $query->whereIn('mahasiswa.ProdiID', $arrProdi);
        }

        if (!empty($tahunID)) {
            $query->join('skripsi', function ($join) use ($tahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $tahunID)
                    ->where('skripsi.LulusSidang', '=', 1);
            });
        }

        if (!empty($tahunMasuk)) {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }

        if (!empty($kurikulumID)) {
            $query->where('mahasiswa.KurikulumID', $kurikulumID);
        }

        if (!empty($kelasID)) {
            $query->where('mahasiswa.KelasID', $kelasID);
        }

        if (!empty($statusPindahan)) {
            $query->where('mahasiswa.StatusPindahan', $statusPindahan);
        }

        if (!empty($keyword)) {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query
            ->where('jenis_mhsw', 'mhsw')
            ->orderBy('mahasiswa.Nama', 'ASC')
            ->groupBy('mahasiswa.ID')
            ->havingRaw('TotalTagihan = TotalCicilan');
    }
}
