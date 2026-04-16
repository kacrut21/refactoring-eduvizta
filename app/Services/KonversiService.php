<?php

namespace App\Services;

use App\Models\DetailKurikulum;
use App\Models\Konversi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class KonversiService
{
    public function getFormData(?int $id = null): array
    {
        return [
            'row' => $id ? Konversi::query()->find($id) : null,
            'programs' => DB::table('program')->orderBy('ProgramID')->get(),
            'prodis' => DB::table('programstudi')
                ->leftJoin('jenjang', 'jenjang.ID', '=', 'programstudi.JenjangID')
                ->select('programstudi.*', 'jenjang.Nama as JenjangNama')
                ->orderBy('programstudi.ProdiID')
                ->get(),
            'kurikulums' => DB::table('kurikulum')->orderBy('Prodi2')->orderBy('Nama')->get(),
            'bobotMasters' => DB::table('bobot_master')->orderBy('Nama')->get(),
        ];
    }

    public function jsonNilai(?string $mhswId): array
    {
        if (empty($mhswId)) {
            return [];
        }

        $nilaiRows = DB::table('nilai')
            ->selectRaw('nilai.*, nilai.NamaMatakuliah as NamaMK')
            ->where('MhswID', $mhswId)
            ->orderBy('Semester')
            ->orderBy('MKKode')
            ->get();

        $krsRows = DB::table('rencanastudi')
            ->join('tahun', 'tahun.ID', '=', 'rencanastudi.TahunID')
            ->join('detailkurikulum', 'detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
            ->where('rencanastudi.MhswID', $mhswId)
            ->groupBy('rencanastudi.ID', 'detailkurikulum.MKKode', 'detailkurikulum.Nama', 'detailkurikulum.TotalSKS', 'tahun.TahunID')
            ->orderBy('detailkurikulum.Semester')
            ->orderBy('detailkurikulum.MKKode')
            ->get([
                'rencanastudi.ID',
                'detailkurikulum.MKKode',
                DB::raw('detailkurikulum.Nama as NamaMK'),
                'detailkurikulum.TotalSKS',
                DB::raw("'0' as Bobot"),
                DB::raw("'0' as TotalBobot"),
                DB::raw("'0' as NilaiAkhir"),
                DB::raw("'-' as NilaiHuruf"),
                DB::raw('tahun.TahunID as TahunID'),
            ]);

        $query = $nilaiRows->concat($krsRows);

        $byCode = [];
        $bestBobot = [];
        foreach ($query as $row) {
            $code = $row->MKKode;
            $rowBobot = (float) ($row->Bobot ?? 0);

            if (!array_key_exists($code, $byCode) || $rowBobot > ($bestBobot[$code] ?? -INF)) {
                $byCode[$code] = $row;
                $bestBobot[$code] = $rowBobot;
            }
        }

        $byName = [];
        foreach ($byCode as $row) {
            $name = $row->NamaMK;
            $rowBobot = (float) ($row->Bobot ?? 0);

            if (!array_key_exists($name, $byName) || $rowBobot > (float) (($byName[$name]->Bobot ?? 0))) {
                $byName[$name] = $row;
            }
        }

        $data = [];
        foreach ($byName as $row) {
            $data[] = [
                'IDDetail' => null,
                'MKKodeAsal' => $row->MKKode,
                'NamaMKAsal' => $row->NamaMK,
                'SKSAsal' => $row->TotalSKS,
                'NilaiAsal' => $row->NilaiHuruf,
                'MKKode' => null,
                'NilaiKonversi' => null,
                'DetailkurikulumID' => null,
                'NamaMK' => null,
                'Semester' => null,
            ];
        }

        return $data;
    }

    public function changeBobot(?string $selectedNpm = null, ?string $prodiId = null, bool $asArray = false): array
    {
        $npm = $selectedNpm;
        $tahunMasuk = null;
        $result = collect();

        if (!empty($npm)) {
            $mahasiswa = DB::table('mahasiswa')->where('NPM', $npm)->first();
            $prodiId = $mahasiswa->ProdiID ?? $prodiId;
            $tahunMasuk = $mahasiswa->TahunMasuk ?? null;
        } else {
            $tahun = DB::table('tahun')->where('ProsesBuka', 1)->first();
            $tahunMasuk = isset($tahun->TahunID) ? substr($tahun->TahunID, 0, 4) : null;
        }

        if (!empty($prodiId) && !empty($tahunMasuk)) {
            $now = date('Y-m-d');
            $where = "AND ( '$now' between bobot_master.TanggalMulai and bobot_master.TanggalSelesai )";
            $where .= ' AND FIND_IN_SET("' . $tahunMasuk . '", setting_pemberlakuan_bobot.TahunMasuk) != 0';
            $where .= ' AND FIND_IN_SET("' . $prodiId . '", setting_pemberlakuan_bobot.ProdiID) != 0';

            $result = collect(DB::select(
                "SELECT bobot.* FROM bobot
                INNER JOIN bobot_master on bobot_master.ID=bobot.BobotMasterID
                INNER JOIN setting_pemberlakuan_bobot on setting_pemberlakuan_bobot.BobotMasterID=bobot.BobotMasterID
                WHERE 1=1 $where"
            ));
        }

        if ($asArray) {
            $nilaiBobot = [];
            foreach ($result as $row) {
                $nilaiBobot[$row->Nilai] = $row->Bobot;
            }

            return $nilaiBobot;
        }

        if ($result->isNotEmpty()) {
            return [
                'status' => '1',
                'data' => $result->all(),
            ];
        }

        if (!empty($prodiId) && !empty($tahunMasuk)) {
            return [
                'status' => '0',
                'data' => '<option value="" selected>Maaf grade nilai untuk Prodi ' . get_field($prodiId, 'programstudi') . ' dan Tahun Masuk ' . $tahunMasuk . ' belum disetting</option>',
            ];
        }

        return [
            'status' => '0',
            'data' => '<option value="" selected>Maaf mahasiswa ini belum di set prodi dan angkatan</option>',
        ];
    }

    public function jsonMk(array $filters): array
    {
        $npm = $filters['NPM'] ?? '';
        $programId = $filters['ProgramID'] ?? '';
        $prodiId = $filters['ProdiID'] ?? '';
        $kurikulumId = $filters['KurikulumID'] ?? '';

        if ($npm !== '') {
            $mahasiswa = DB::table('mahasiswa')->where('NPM', $npm)->first();
            if ($mahasiswa) {
                $programId = $programId !== '' ? $programId : ($mahasiswa->ProgramID ?? '');
                $prodiId = $prodiId !== '' ? $prodiId : ($mahasiswa->ProdiID ?? '');
                $kurikulumId = $kurikulumId !== '' ? $kurikulumId : ($mahasiswa->KurikulumID ?? '');
            }
        }

        if ($programId === '') {
            return [
                'total_count' => 0,
                'items' => [[
                    'id' => '',
                    'text' => 'Harap Set Program Kuliah Mahasiswa terlebih dahulu ',
                ]],
            ];
        }

        if ($prodiId === '') {
            return [
                'total_count' => 0,
                'items' => [[
                    'id' => '',
                    'text' => 'Harap Set Prodi Mahasiswa terlebih dahulu ',
                ]],
            ];
        }

        if ($kurikulumId === '') {
            return [
                'total_count' => 0,
                'items' => [[
                    'id' => '',
                    'text' => 'Harap Set Kurikulum Mahasiswa ini terlebih dahulu',
                ]],
            ];
        }

        $search = strip_tags(trim((string) ($filters['q'] ?? '')));
        $page = max((int) ($filters['page'] ?? 1), 1);
        $limit = 30;
        $offset = ($page - 1) * $limit;

        $result = DetailKurikulum::searchKonversiOptions($programId, $prodiId, $kurikulumId, $search, $limit, $offset);

        $items = [];
        foreach ($result['items'] as $item) {
            $items[] = [
                'id' => $item->ID,
                'text' => $item->MKKode . ' | ' . $item->Nama . ' | ' . $item->TotalSKS . ' SKS',
            ];
        }

        if ($items === []) {
            $items[] = [
                'id' => '',
                'text' => 'Mata Kuliah tidak ditemukan.',
            ];
        }

        return [
            'total_count' => $result['total_count'],
            'items' => $items,
        ];
    }

    public function cekNpm(string $npm): int
    {
        return DB::table('mahasiswa')->where('NPM', $npm)->exists() ? 0 : 1;
    }

    public function getLastNpm(?string $prodiId, ?string $programId): string
    {
        if (empty($prodiId) || empty($programId)) {
            return '';
        }

        $tahun = DB::table('tahun')->where('ProsesBuka', 1)->first();
        if (!$tahun || empty($tahun->TahunID)) {
            return '';
        }

        $tahunMasuk = substr($tahun->TahunID, 0, 4);
        $kodeProdi = get_field($prodiId, 'programstudi', 'ProdiID');
        $kodeProgram = get_field($programId, 'program', 'ProgramID');
        $kodeTahunMasuk = substr($tahunMasuk, 2, 4);
        $statusPindahan = 9;
        $prefix = $kodeProdi . $kodeProgram . $kodeTahunMasuk . $statusPindahan;

        $existing = DB::table('mahasiswa')
            ->where('NPM', 'like', $prefix . '%')
            ->where('ProdiID', $prodiId)
            ->orderBy('NPM', 'ASC')
            ->get(['NPM']);

        $usedNumbers = [];
        $maxNumber = 0;
        foreach ($existing as $row) {
            $number = (int) substr((string) $row->NPM, -3);
            $usedNumbers[] = $number;
            $maxNumber = max($maxNumber, $number);
        }

        $nextNumber = 1;
        for ($candidate = 1; $candidate <= $maxNumber + 1; $candidate++) {
            if (!in_array($candidate, $usedNumbers, true)) {
                $nextNumber = $candidate;
                break;
            }
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function getParamMahasiswa(string $npm): array
    {
        $mahasiswa = DB::table('mahasiswa')
            ->select('KurikulumID', 'ProdiID', 'ProgramID')
            ->where('NPM', $npm)
            ->first();

        return [
            'KurikulumID' => $mahasiswa->KurikulumID ?? '',
            'ProdiID' => $mahasiswa->ProdiID ?? '',
            'ProgramID' => $mahasiswa->ProgramID ?? '',
        ];
    }

    public function saveInternal(array $post, int $save): array
    {
        return DB::transaction(function () use ($post, $save) {
            $sourceMahasiswa = DB::table('mahasiswa')->where('NPM', $post['NPM'])->first();
            if (!$sourceMahasiswa) {
                return [
                    'status' => '0',
                    'message' => 'Maaf data mahasiswa tidak ditemukan !.',
                    'data' => [],
                    'url' => url('c_konversi'),
                ];
            }

            $tahun = DB::table('tahun')->where('ProsesBuka', 1)->first();
            $tahunMasuk = isset($tahun->TahunID) ? substr($tahun->TahunID, 0, 4) : '';
            $dataBobot = $this->changeBobot($post['NPM'] ?? null, $post['ProdiID'] ?? null, true);
            $sessionUserId = Session::get('UserID');
            $sessionUsername = Session::get('username');

            $updated = DB::table('mahasiswa')
                ->where('ID', $sourceMahasiswa->ID)
                ->update(['StatusMhswID' => '6']);

            if ($updated) {
                $statusMahasiswaId = 6;
                $namaStatus = get_field($statusMahasiswaId, 'statusmahasiswa', 'Nama');

                $statusData = [
                    'ProdiID' => $sourceMahasiswa->ProdiID,
                    'TahunID' => $tahun->ID ?? null,
                    'MhswID' => $sourceMahasiswa->ID,
                    'StatusMahasiswaID' => $statusMahasiswaId,
                    'Status' => $namaStatus,
                    'Alasan' => 'Konversi Internal',
                    'Tgl' => date('Y-m-d'),
                ];

                if ($save === 1) {
                    DB::table('keteranganstatusmahasiswa')->insert($statusData);
                    DB::table('mahasiswa')->where('ID', $sourceMahasiswa->ID)->update(['StatusMhswID' => $statusMahasiswaId]);
                    DB::table('log_set_status')->insert([
                        'MhswID' => $sourceMahasiswa->ID,
                        'NPM' => $sourceMahasiswa->NPM,
                        'TahunID' => $tahun->ID ?? null,
                        'StatusMhswID' => $statusMahasiswaId,
                        'Status' => $namaStatus,
                        'createdAt' => date('Y-m-d H:i:s'),
                        'UserID' => $sessionUserId,
                    ]);
                }
            }

            if ((string) ($post['Opsi'] ?? '') === '1') {
                $newMahasiswaData = (array) DB::table('mahasiswa')->where('NPM', $post['NPM'])->first();
                unset($newMahasiswaData['ID']);
                $newMahasiswaData['NPM'] = $post['NPMBaru'];
                $newMahasiswaData['KurikulumID'] = $post['KurikulumID'];
                $newMahasiswaData['StatusMhswID'] = 3;
                $newMahasiswaData['TahunMasuk'] = $tahunMasuk;
                $newMahasiswaData['BobotMasterID'] = $post['BobotMasterID'] ?? null;
                $newMahasiswaData['ProgramID'] = $post['ProgramID'];
                $newMahasiswaData['ProdiID'] = $post['ProdiID'];
                $newMahasiswaData['SumberData'] = 'konversi';

                $targetMahasiswaId = DB::table('mahasiswa')->insertGetId($newMahasiswaData);
                $targetMahasiswa = DB::table('mahasiswa')->where('ID', $targetMahasiswaId)->first();
            } else {
                $targetMahasiswa = DB::table('mahasiswa')->where('NPM', $post['PilihMhswYangDituju'])->first();
                $targetMahasiswaId = $targetMahasiswa->ID ?? null;
            }

            if (!$targetMahasiswa || !$targetMahasiswaId) {
                return [
                    'status' => '0',
                    'message' => 'Maaf mahasiswa tujuan tidak ditemukan !.',
                    'data' => [],
                    'url' => url('c_konversi'),
                ];
            }

            if (($post['type'] ?? '') === 'prodi' && (string) ($post['Opsi'] ?? '') === '1') {
                DB::table('log_pindah_prodi')->insert([
                    'Kode' => $post['KodeKonversi'],
                    'MhswIDAsal' => $sourceMahasiswa->ID,
                    'NPMAsal' => $sourceMahasiswa->NPM,
                    'ProgramIDAsal' => $sourceMahasiswa->ProgramID,
                    'ProdiIDAsal' => $sourceMahasiswa->ProdiID,
                    'TahunMasukAsal' => $sourceMahasiswa->TahunMasuk,
                    'MhswIDBaru' => $targetMahasiswa->ID,
                    'NPMBaru' => $targetMahasiswa->NPM,
                    'ProgramIDBaru' => $targetMahasiswa->ProgramID,
                    'ProdiIDBaru' => $targetMahasiswa->ProdiID,
                    'TahunMasukBaru' => $targetMahasiswa->TahunMasuk,
                    'Nama' => $targetMahasiswa->Nama,
                    'createdAt' => date('Y-m-d H:i:s'),
                    'UserID' => $sessionUserId,
                ]);
            }

            if ((string) ($post['Opsi'] ?? '') === '1') {
                $oldNpmPath = CLIENT_PATH . '/mahasiswa/' . $sourceMahasiswa->NPM . '/';
                $newNpmPath = CLIENT_PATH . '/mahasiswa/' . $post['NPMBaru'] . '/';
                $oldPmbPath = CLIENT_PATH . '/pmb/' . $sourceMahasiswa->ID . '/document/lainnya/';
                $newPmbPath = CLIENT_PATH . '/pmb/' . $targetMahasiswaId . '/document/lainnya/';

                if (file_exists($oldNpmPath)) {
                    copyDirectory($oldNpmPath, $newNpmPath);
                }

                if (file_exists($oldPmbPath)) {
                    copyDirectory($oldPmbPath, $newPmbPath);
                }

                $uploadedFiles = DB::table('file_upload')
                    ->where('UserID', $sourceMahasiswa->ID)
                    ->where('TypeUser', '1')
                    ->orderBy('TypeFile', 'DESC')
                    ->get();

                foreach ($uploadedFiles as $uploadedFile) {
                    DB::table('file_upload')->insert([
                        'UserID' => $targetMahasiswaId,
                        'TypeUser' => 1,
                        'TypeFile' => $uploadedFile->TypeFile,
                        'File' => $uploadedFile->File,
                        'TanggalInput' => date('Y-m-d H:i:s'),
                    ]);
                }

                $pmbFiles = DB::table('pmb_edu_syarat')
                    ->join('pmb_edu_file_syarat', 'pmb_edu_file_syarat.idsyarat', '=', 'pmb_edu_syarat.id')
                    ->where('idpendaftaran', $sourceMahasiswa->ID)
                    ->whereRaw("FIND_IN_SET(?, jalur_pendaftaran) != 0", [$sourceMahasiswa->jalur_pmb])
                    ->get(['pmb_edu_file_syarat.namafile', 'pmb_edu_file_syarat.idsyarat']);

                foreach ($pmbFiles as $pmbFile) {
                    DB::table('pmb_edu_file_syarat')->insert([
                        'idpendaftaran' => $targetMahasiswaId,
                        'namafile' => $pmbFile->namafile,
                        'idsyarat' => $pmbFile->idsyarat,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                $parents = DB::table('ortu')->where('MhswID', $sourceMahasiswa->ID)->get();
                foreach ($parents as $parent) {
                    $parentData = (array) $parent;
                    unset($parentData['ID']);
                    $parentData['MhswID'] = $targetMahasiswaId;
                    DB::table('ortu')->insert($parentData);
                }

                $newUserId = DB::table('user')->insertGetId([
                    'TabelUserID' => 4,
                    'Nama' => $post['NPMBaru'],
                    'NamaEntity' => $targetMahasiswa->Nama,
                    'Password' => md5($post['NPMBaru']),
                    'akses_student' => 1,
                    'akses_elearning' => 1,
                    'EntityID' => $targetMahasiswaId,
                ]);

                DB::table('leveluser')->insert([
                    'LevelID' => 4,
                    'UserID' => $newUserId,
                ]);
            }

            $response = [];
            $responseData = [];
            $konversiId = null;

            if (count($post['MKKodeAsal'] ?? []) > 0) {
                $konversiPayload = [
                    'KodeKonversi' => $post['KodeKonversi'],
                    'MhswID' => $targetMahasiswaId,
                    'internal' => 'Ya',
                    'SemesterMulai' => 1,
                    'user' => $sessionUsername,
                    'Alasan' => $post['Alasan'] ?? '',
                    'last_update' => date('Y-m-d H:i:s'),
                ];

                if (!empty($post['ID'])) {
                    DB::table('konversi')->where('ID', $post['ID'])->update($konversiPayload);
                    $konversiId = (int) $post['ID'];
                } else {
                    $konversiId = DB::table('konversi')->insertGetId($konversiPayload);
                }

                DB::table('log_konversi')->insert([
                    'KonversiID' => $konversiId,
                    'MhswID' => $targetMahasiswa->ID,
                    'NPM' => $targetMahasiswa->NPM,
                    'Jenis' => 'tambah',
                    'Internal' => 'Ya',
                    'createdAt' => date('Y-m-d H:i:s'),
                    'UserID' => $sessionUserId,
                ]);

                $totalMkAsal = 0;
                $totalSksAsal = 0;
                $totalMkTujuan = 0;
                $totalSksTujuan = 0;
                $detailBatch = [];
                $usedDetailKurikulumIds = [];

                foreach (($post['MKKodeAsal'] ?? []) as $index => $mkKodeAsal) {
                    $detailKurikulumId = $post['DetailkurikulumID'][$index] ?? null;

                    if (in_array($detailKurikulumId, $usedDetailKurikulumIds, true)) {
                        continue;
                    }

                    $detailBatch[] = [
                        'ID' => $post['IDDetail'][$index] ?: null,
                        'MhswID' => $targetMahasiswa->ID,
                        'KonversiID' => $konversiId,
                        'MKKodeAsal' => $mkKodeAsal,
                        'NamaMKAsal' => $post['NamaMKAsal'][$index] ?? null,
                        'SKSAsal' => $post['SKSAsal'][$index] ?? null,
                        'NilaiAsal' => $post['NilaiAsal'][$index] ?? null,
                        'DetailkurikulumID' => $detailKurikulumId ?: null,
                        'NilaiKonversi' => ($post['NilaiKonversi'][$index] ?? '') !== '' ? $post['NilaiKonversi'][$index] : null,
                        'NilaiAngkaKonversi' => $dataBobot[$post['NilaiKonversi'][$index] ?? ''] ?? null,
                        'Semester' => $detailKurikulumId ? get_field($detailKurikulumId, 'detailkurikulum', 'Semester') : null,
                        'create_at' => date('Y-m-d H:i:s'),
                    ];

                    $totalMkAsal += $mkKodeAsal !== '' ? 1 : 0;
                    $totalSksAsal += (float) ($post['SKSAsal'][$index] ?? 0);
                    $totalMkTujuan += $detailKurikulumId ? 1 : 0;
                    $totalSksTujuan += (float) ($detailKurikulumId ? (get_field($detailKurikulumId, 'detailkurikulum', 'TotalSKS') ?? 0) : 0);

                    $usedDetailKurikulumIds[] = $detailKurikulumId;
                }

                foreach ($detailBatch as $detailPayload) {
                    $detailId = $detailPayload['ID'];
                    if (!empty($detailId)) {
                        DB::table('konversi_detail')->where('ID', $detailId)->update($detailPayload);
                    } else {
                        unset($detailPayload['ID']);
                        DB::table('konversi_detail')->insert($detailPayload);
                    }
                }

                $konversiUpdate = [
                    'TotalMKAsal' => $totalMkAsal,
                    'TotalSKSAsal' => $totalSksAsal,
                    'TotalMKTujuan' => $totalMkTujuan,
                    'TotalSKSTujuan' => $totalSksTujuan,
                ];

                if ($detailBatch === []) {
                    $konversiUpdate['statuskonversi'] = 1;
                }

                DB::table('konversi')->where('ID', $konversiId)->update($konversiUpdate);

                DB::table('log_konversi')->insert([
                    'KonversiID' => $konversiId,
                    'MhswID' => $targetMahasiswa->ID,
                    'NPM' => $targetMahasiswa->NPM,
                    'Jenis' => 'edit',
                    'Internal' => 'Ya',
                    'createdAt' => date('Y-m-d H:i:s'),
                    'UserID' => $sessionUserId,
                ]);

                $generateRows = DB::select(
                    "SELECT
                    NULL AS ID,
                    NULL AS TahunID,
                    NULL AS NamaTahun,
                    programstudi.Nama AS NamaProdi,
                    programstudi.ProdiID AS ProdiID,
                    jenjang.Nama AS NamaJenjang,
                    program.Nama AS Program,
                    program.ID AS ProgramID,
                    mahasiswa.NPM,
                    mahasiswa.ID as MhswID,
                    mahasiswa.Nama as NamaMahasiswa,
                    mahasiswa.ProdiID as ProdiIDMhsw,
                    detailkurikulum.MKKode,
                    detailkurikulum.Nama AS NamaMatakuliah,
                    detailkurikulum.ID AS DetailKurikulumID,
                    detailkurikulum.SKSTatapMuka,
                    detailkurikulum.SKSPraktikum,
                    detailkurikulum.SKSPraktekLap,
                    NULL AS Konsentrasi,
                    detailkurikulum.Semester AS Semester,
                    detailkurikulum.TotalSKS AS TotalSKS,
                    bobot.Bobot AS Bobot,
                    (bobot.Bobot * detailkurikulum.TotalSKS) AS NilaiBobot,
                    konversi_detail.NilaiKonversi AS NilaiHuruf,
                    0 AS NilaiAkhir,
                    NOW() AS TglInput,
                    NOW() AS TglUpdate,
                    nilai.ID as nilaiID,
                    mahasiswa.TahunMasuk,
                    konversi_detail.ID as KonversiDetailID
                    FROM konversi_detail
                    INNER JOIN detailkurikulum ON detailkurikulum.ID = konversi_detail.DetailkurikulumID
                    INNER JOIN konversi ON konversi.ID = konversi_detail.KonversiID
                    INNER JOIN mahasiswa ON konversi.MhswID = mahasiswa.ID
                    INNER JOIN programstudi ON programstudi.ID = mahasiswa.ProdiID
                    INNER JOIN jenjang ON jenjang.ID = programstudi.JenjangID
                    INNER JOIN program ON program.ID = mahasiswa.ProgramID
                    INNER JOIN bobot ON bobot.Nilai = konversi_detail.NilaiKonversi
                        AND bobot.BobotMasterID = ?
                    LEFT JOIN nilai ON nilai.NPM = mahasiswa.NPM
                        AND nilai.MKKode = detailkurikulum.MKKode
                        AND nilai.TotalSKS = detailkurikulum.TotalSKS
                        AND nilai.Semester = detailkurikulum.Semester
                    WHERE konversi_detail.KonversiID = ?
                        AND konversi_detail.generate = 0",
                    [$post['BobotMasterPilihan'] ?? '', $konversiId]
                );

                $matkulSuccess = [];
                $matkulFail = [];

                if (count($generateRows) > 0) {
                    foreach ($generateRows as $generateRow) {
                        if (empty($generateRow->nilaiID)) {
                            $inserted = DB::table('nilai')->insert([
                                'KodeTahun' => '00000',
                                'TahunID' => 0,
                                'MhswID' => $generateRow->MhswID,
                                'ProdiID' => $generateRow->ProdiIDMhsw,
                                'ProgramID' => $generateRow->ProgramID,
                                'DetailKurikulumID' => $generateRow->DetailKurikulumID,
                                'Konversi' => '1',
                                'NamaProdi' => $generateRow->NamaProdi,
                                'NamaProgram' => $generateRow->Program,
                                'NPM' => $generateRow->NPM,
                                'NamaMahasiswa' => $generateRow->NamaMahasiswa,
                                'MKKode' => $generateRow->MKKode,
                                'NamaMatakuliah' => $generateRow->NamaMatakuliah,
                                'Semester' => $generateRow->Semester,
                                'SKSTatapMuka' => $generateRow->SKSTatapMuka,
                                'SKSPraktikum' => $generateRow->SKSPraktikum,
                                'SKSPraktekLap' => $generateRow->SKSPraktekLap,
                                'TotalSKS' => $generateRow->TotalSKS,
                                'Bobot' => $generateRow->Bobot,
                                'NilaiBobot' => $generateRow->NilaiBobot,
                                'NilaiHuruf' => $generateRow->NilaiHuruf,
                                'NilaiAkhir' => $generateRow->NilaiAkhir,
                                'TahunMasuk' => $generateRow->TahunMasuk,
                                'PublishTranskrip' => 1,
                                'createAt' => date('Y-m-d H:i:s'),
                                'userID' => $sessionUserId,
                            ]);

                            if ($inserted) {
                                DB::table('konversi')->where('ID', $konversiId)->update(['statuskonversi' => 1]);
                                $matkulSuccess[] = $generateRow->MKKode;
                            } else {
                                $matkulFail[] = $generateRow->MKKode;
                            }
                        } else {
                            $matkulFail[] = $generateRow->MKKode;
                        }
                    }

                    $response = [
                        'status' => '1',
                        'matkulFail' => $matkulFail,
                        'matkulSuccess' => $matkulSuccess,
                        'message' => 'Proses generate konversi nilai !.',
                    ];
                } else {
                    $response = [
                        'status' => ($post['type'] ?? '') === '' ? '0' : '1',
                        'message' => ($post['type'] ?? '') === ''
                            ? 'Maaf mata kuliah konversi tidak ditemukan !.'
                            : 'Proses Data Berhasil !.',
                    ];
                }
            } else {
                $response = [
                    'status' => ($post['type'] ?? '') === '' ? '0' : '1',
                    'message' => ($post['type'] ?? '') === ''
                        ? 'Maaf mata kuliah konversi tidak ditemukan !.'
                        : 'Proses Data Berhasil !.',
                ];
            }

            $response['data'] = $responseData;
            $response['url'] = url('c_konversi/view/' . $konversiId);

            return $response;
        });
    }

    public function getKurikulumOptions(?string $programId, ?string $prodiId, ?string $selectedId = null): string
    {
        $query = DB::table('kurikulum')->orderBy('Nama');

        if ($programId !== null && $programId !== '') {
            $query->where('Program', $programId);
        }

        if ($prodiId !== null && $prodiId !== '') {
            $query->where('Prodi2', $prodiId);
        }

        $options = ['<option value="" selected="selected">-- Pilih Kurikulum --</option>'];

        foreach ($query->get() as $kurikulum) {
            $selected = (string) $kurikulum->ID === (string) $selectedId ? ' selected' : '';
            $options[] = '<option value="' . e($kurikulum->ID) . '"' . $selected . '>'
                . e($kurikulum->Nama) . ' ( ' . e(get_field($kurikulum->Prodi2, 'programstudi')) . ' )</option>';
        }

        return implode('', $options);
    }
}
