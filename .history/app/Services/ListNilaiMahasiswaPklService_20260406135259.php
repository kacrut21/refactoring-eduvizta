<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ListNilaiMahasiswaPklService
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
        $periodeList = DB::table('periode_pkl')
            ->when($tahunID, function ($query) use ($tahunID) {
                $query->where('TahunID', $tahunID);
            })
            ->get();

        $jenjangMap = DB::table('jenjang')->pluck('Nama', 'ID');
        $programMap = DB::table('program')->pluck('Nama', 'ID');
        $prodiMap = DB::table('programstudi')->get()->keyBy('ID');

        return $periodeList->map(function ($periode) use ($jenjangMap, $programMap, $prodiMap) {
            $programName = $programMap[$periode->ProgramID] ?? '';
            $prodi = $prodiMap[$periode->ProdiID] ?? null;
            $jenjangName = $prodi ? ($jenjangMap[$prodi->JenjangID] ?? '') : '';
            $periode->LabelPeriode = trim($periode->NamaPeriode . ' | ' . $programName . ' | ' . trim($jenjangName . ' ' . ($prodi->Nama ?? '')));

            return $periode;
        });
    }

    public function getDataNilaiMahasiswaPkl($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
    {
        $query = $this->baseQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
            ->orderBy('mahasiswa_pkl.NamaIndustri', 'ASC')
            ->orderBy('mahasiswa_pkl.NIM', 'ASC')
            ->groupBy('mahasiswa_pkl.ID');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function countDataNilaiMahasiswaPkl($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
    {
        return $this->baseQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
            ->groupBy('mahasiswa_pkl.ID')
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
                $mahasiswaPkl = DB::table('mahasiswa_pkl')->where('ID', $id)->first();
                if (!$mahasiswaPkl) {
                    continue;
                }

                $nilaiPkl = DB::table('nilai_pkl')->where('MhswPKLID', $mahasiswaPkl->ID)->first();
                if (!$nilaiPkl) {
                    continue;
                }

                if ((int) $statusPublish === 1) {
                    $mahasiswa = DB::table('mahasiswa')
                        ->select('ID', 'NPM', 'Nama', 'ProgramID', 'ProdiID', 'JenjangID', 'TahunMasuk')
                        ->where('ID', $mahasiswaPkl->MhswID)
                        ->first();
                    $rencanaStudi = DB::table('rencanastudi')->where('ID', $mahasiswaPkl->KRSID)->first();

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
                    if (!isset($tahunCache[$mahasiswaPkl->TahunID])) {
                        $tahunCache[$mahasiswaPkl->TahunID] = DB::table('tahun')->where('ID', $mahasiswaPkl->TahunID)->first();
                    }

                    $detailKurikulum = $detailKurikulumCache[$rencanaStudi->DetailKurikulumID] ?? null;
                    $program = $programCache[$mahasiswa->ProgramID] ?? null;
                    $prodi = $prodiCache[$mahasiswa->ProdiID] ?? null;
                    $namaJenjang = $jenjangCache[$mahasiswa->JenjangID] ?? '';
                    $tahun = $tahunCache[$mahasiswaPkl->TahunID] ?? null;

                    if (!$detailKurikulum || !$program || !$prodi || !$tahun) {
                        continue;
                    }

                    $input = [
                        'rencanastudiID' => $mahasiswaPkl->KRSID,
                        'MhswID' => $mahasiswaPkl->MhswID,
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
                        'TahunID' => $mahasiswaPkl->TahunID,
                        'KodeTahun' => $tahun->TahunID,
                        'NilaiAkhir' => $nilaiPkl->NilaiAkhir,
                        'NilaiHuruf' => $nilaiPkl->NilaiHuruf,
                        'Bobot' => $nilaiPkl->Bobot,
                        'NilaiBobot' => $nilaiPkl->NilaiBobot,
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
                        ->where('rencanastudiID', $mahasiswaPkl->KRSID)
                        ->where('MhswID', $mahasiswaPkl->MhswID)
                        ->delete();
                    $success++;
                }

                DB::table('nilai_pkl')
                    ->where('ID', $nilaiPkl->ID)
                    ->update([
                        'Publish' => $statusPublish,
                        'WaktuPublish' => date('Y-m-d H:i:s'),
                    ]);
            }
        });

        return $success;
    }

    protected function baseQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
    {
        $query = DB::table('mahasiswa')
            ->select(
                'mahasiswa_pkl.*',
                'nilai_pkl.ID as NilaiPKLID',
                'nilai_pkl.NilaiHuruf',
                'nilai_pkl.NilaiAkhir',
                'nilai_pkl.Validasi',
                'nilai_pkl.Publish'
            )
            ->join('mahasiswa_pkl', 'mahasiswa.ID', '=', 'mahasiswa_pkl.MhswID')
            ->leftJoin('nilai_pkl', 'mahasiswa_pkl.ID', '=', 'nilai_pkl.MhswPKLID');

        if (!empty($programID)) {
            $query->where('mahasiswa.ProgramID', $programID);
        }
        if (!empty($prodiID)) {
            $query->where('mahasiswa.ProdiID', $prodiID);
        }
        if (!empty($tahunID)) {
            $query->where('mahasiswa_pkl.TahunID', $tahunID);
        }
        if (!empty($tahunMasuk)) {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }
        if (!empty($keyword)) {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('mahasiswa_pkl.NamaIndustri', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa_pkl.AlamatIndustri', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%');
            });
        }
        if (!empty($periodePKLID)) {
            $query->where('mahasiswa_pkl.PeriodePKLID', $periodePKLID);
        }

        return $query;
    }
}