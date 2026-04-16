<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ListNilaiMahasiswaKknService
{
    public function getAngkatanOptions()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->groupBy('TahunMasuk')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('TahunID', 'DESC')->get();
    }

    public function getProgramOptions()
    {
        return DB::table('program')->orderBy('Nama', 'ASC')->get();
    }

    public function getProdiOptions()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }

    public function getPeriodeOptions($tahunID = '')
    {
        return DB::table('periode_kkn')
            ->when($tahunID, function ($query) use ($tahunID) {
                $query->where('TahunID', $tahunID);
            })
            ->get();
    }

    public function getDataNilaiMahasiswaKkn($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID)
    {
        $query = $this->baseQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID)
            ->orderBy('mahasiswa_kkn.NamaTempatKKN', 'ASC')
            ->orderBy('mahasiswa_kkn.NIM', 'ASC')
            ->groupBy('mahasiswa_kkn.ID');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function countDataNilaiMahasiswaKkn($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID)
    {
        return $this->baseQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID)
            ->groupBy('mahasiswa_kkn.ID')
            ->get()
            ->count();
    }

    public function publishKeMahasiswa(array $selected, $statusPublish, $userId)
    {
        $success = 0;
        $detailKurikulumCache = [];
        $programCache = [];
        $prodiCache = [];
        $jenjangCache = [];
        $tahunCache = [];

        DB::transaction(function () use ($selected, $statusPublish, $userId, &$success, &$detailKurikulumCache, &$programCache, &$prodiCache, &$jenjangCache, &$tahunCache) {
            foreach ($selected as $id) {
                $mahasiswaKkn = DB::table('mahasiswa_kkn')->where('ID', $id)->first();
                if (!$mahasiswaKkn) {
                    continue;
                }

                $nilaiKkn = DB::table('nilai_kkn')->where('MhswKKNID', $mahasiswaKkn->ID)->first();
                if (!$nilaiKkn) {
                    continue;
                }

                if ((int) $statusPublish === 1) {
                    $mahasiswa = DB::table('mahasiswa')
                        ->select('ID', 'NPM', 'Nama', 'ProgramID', 'ProdiID', 'JenjangID', 'TahunMasuk')
                        ->where('ID', $mahasiswaKkn->MhswID)
                        ->first();
                    $rencanaStudi = DB::table('rencanastudi')->where('ID', $mahasiswaKkn->KRSID)->first();

                    if (!$mahasiswa || !$rencanaStudi) {
                        continue;
                    }

                    if (!isset($detailKurikulumCache[$rencanaStudi->DetailKurikulumID])) {
                        $detailKurikulumCache[$rencanaStudi->DetailKurikulumID] = DB::table('detailkurikulum')->where('ID', $rencanaStudi->DetailKurikulumID)->first();
                    }
                    if (!isset($programCache[$mahasiswa->ProgramID])) {
                        $programCache[$mahasiswa->ProgramID] = DB::table('program')->where('ID', $mahasiswa->ProgramID)->first();
                    }
                    if (!isset($prodiCache[$mahasiswa->ProdiID])) {
                        $prodiCache[$mahasiswa->ProdiID] = DB::table('programstudi')->where('ID', $mahasiswa->ProdiID)->first();
                    }
                    if (!isset($jenjangCache[$mahasiswa->JenjangID])) {
                        $jenjangCache[$mahasiswa->JenjangID] = DB::table('jenjang')->where('ID', $mahasiswa->JenjangID)->value('Nama');
                    }
                    if (!isset($tahunCache[$mahasiswaKkn->TahunID])) {
                        $tahunCache[$mahasiswaKkn->TahunID] = DB::table('tahun')->where('ID', $mahasiswaKkn->TahunID)->first();
                    }

                    $detailKurikulum = $detailKurikulumCache[$rencanaStudi->DetailKurikulumID] ?? null;
                    $program = $programCache[$mahasiswa->ProgramID] ?? null;
                    $prodi = $prodiCache[$mahasiswa->ProdiID] ?? null;
                    $namaJenjang = $jenjangCache[$mahasiswa->JenjangID] ?? '';
                    $tahun = $tahunCache[$mahasiswaKkn->TahunID] ?? null;

                    if (!$detailKurikulum || !$program || !$prodi || !$tahun) {
                        continue;
                    }

                    $input = [
                        'rencanastudiID' => $mahasiswaKkn->KRSID,
                        'MhswID' => $mahasiswaKkn->MhswID,
                        'NPM' => $mahasiswa->NPM,
                        'NamaMahasiswa' => $mahasiswa->Nama,
                        'ProgramID' => $program->ID,
                        'ProdiID' => $prodi->ID,
                        'NamaProdi' => trim($namaJenjang . ' | ' . $prodi->Nama),
                        'NamaProgram' => $program->Nama,
                        'TahunMasuk' => $mahasiswa->TahunMasuk,
                        'DetailKurikulumID' => $detailKurikulum->ID,
                        'MKKode' => $detailKurikulum->MKKode,
                        'NamaMataKuliah' => $detailKurikulum->Nama,
                        'TotalSKS' => $detailKurikulum->TotalSKS,
                        'SKSTatapMuka' => $detailKurikulum->SKSTatapMuka,
                        'SKSPraktikum' => $detailKurikulum->SKSPraktikum,
                        'SKSPraktekLap' => $detailKurikulum->SKSPraktekLap,
                        'Semester' => $detailKurikulum->Semester,
                        'TahunID' => $mahasiswaKkn->TahunID,
                        'KodeTahun' => $tahun->TahunID,
                        'NilaiAkhir' => $nilaiKkn->NilaiAkhir,
                        'NilaiHuruf' => $nilaiKkn->NilaiHuruf,
                        'Bobot' => $nilaiKkn->Bobot,
                        'NilaiBobot' => $nilaiKkn->NilaiBobot,
                        'ValidasiDosen' => 1,
                        'PublishTranskrip' => 1,
                        'PublishKHS' => 1,
                        'UserID' => $userId,
                    ];

                    $existingNilai = DB::table('nilai')->where('rencanastudiID', $rencanaStudi->ID)->first();
                    if (!$existingNilai) {
                        DB::table('nilai')->insert($input);
                    } else {
                        DB::table('nilai')->where('ID', $existingNilai->ID)->update($input);
                    }
                    $success++;
                } else {
                    DB::table('nilai')
                        ->where('rencanastudiID', $mahasiswaKkn->KRSID)
                        ->where('MhswID', $mahasiswaKkn->MhswID)
                        ->delete();
                    $success++;
                }

                DB::table('nilai_kkn')
                    ->where('ID', $nilaiKkn->ID)
                    ->update([
                        'Publish' => $statusPublish,
                        'WaktuPublish' => date('Y-m-d H:i:s'),
                    ]);
            }
        });

        return $success;
    }

    protected function baseQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID)
    {
        $query = DB::table('mahasiswa')
            ->select(
                'mahasiswa_kkn.*',
                'nilai_kkn.ID as NilaiKKNID',
                'nilai_kkn.NilaiHuruf',
                'nilai_kkn.NilaiAkhir',
                'nilai_kkn.Validasi',
                'nilai_kkn.Publish'
            )
            ->join('mahasiswa_kkn', 'mahasiswa.ID', '=', 'mahasiswa_kkn.MhswID')
            ->leftJoin('nilai_kkn', 'mahasiswa_kkn.ID', '=', 'nilai_kkn.MhswKKNID');

        if (!empty($programID)) {
            $query->where('mahasiswa.ProgramID', $programID);
        }
        if (!empty($prodiID)) {
            $query->where('mahasiswa.ProdiID', $prodiID);
        }
        if (!empty($tahunID)) {
            $query->where('mahasiswa_kkn.TahunID', $tahunID);
        }
        if (!empty($tahunMasuk)) {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }
        if (!empty($keyword)) {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('mahasiswa_kkn.NamaTempatKKN', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa_kkn.AlamatTempatKKN', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%');
            });
        }
        if (!empty($periodeKKNID)) {
            $query->where('mahasiswa_kkn.PeriodeKKNID', $periodeKKNID);
        }

        return $query;
    }
}