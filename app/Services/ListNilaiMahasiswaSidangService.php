<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ListNilaiMahasiswaSidangService
{
    public function getData($limit, $offset, $TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '')
    {
        $whr = "";
        if ($TahunMasuk) {
            $whr .= " AND mahasiswa.TahunMasuk='" . addslashes($TahunMasuk) . "' ";
        }
        if ($TahunID) {
            $whr .= " AND tahun.ID='" . addslashes($TahunID) . "' ";
        }
        if ($ProgramID) {
            $whr .= " AND mahasiswa.ProgramID='" . addslashes($ProgramID) . "' ";
        }
        if ($ProdiID) {
            $whr .= " AND mahasiswa.ProdiID='" . addslashes($ProdiID) . "' ";
        }
        if ($keyword) {
            $whr .= " AND (mahasiswa.Nama LIKE '%" . addslashes($keyword) . "%' OR mahasiswa.NPM LIKE '%" . addslashes($keyword) . "%' )";
        }

        $sql = "SELECT
                  rencanastudi.ID,
                  mahasiswa.ID AS MhswID,
                  detailkurikulum.ID AS DetailKurikulumID,
                  tahun.Nama AS NamaTahun,
                  mahasiswa.NPM,
                  mahasiswa.KonsentrasiID,
                  mahasiswa.Nama,
                  mahasiswa.JenjangID,
                  skripsi.ID as SkripsiID,
                  skripsi.PembimbingSkripsi,
                  skripsi.PembimbingProposal,
                  program.Nama as NamaProgram,
                  concat(jenjang.Nama,' ',programstudi.Nama) AS NamaProdi,
                  rencanastudi.approval AS Approval,
                  rencanastudi.ID AS rencanastudiID,
                  CONCAT(detailkurikulum.MKKode, ' | ', detailkurikulum.Nama) AS NamaMK,
                  skripsi.MengajukanSidang,
                  skripsi.TanggalMengajukanSidang,
                  skripsi.Judul,
                  skripsi.BerkasSkripsi,
                  skripsi.TanggalSidang,
                  skripsi.JamMulaiSidang,
                  skripsi.JamSelesaiSidang,
                  skripsi.NilaiHuruf,
                  skripsi.NilaiAkhir,
                  skripsi.PublishNilaiMahasiswa,
                  skripsi.LulusSidang
                  FROM mahasiswa
                  INNER JOIN rencanastudi ON rencanastudi.MhswID=mahasiswa.ID
                  INNER JOIN program ON program.ID=mahasiswa.ProgramID
                  INNER JOIN programstudi ON programstudi.ID=mahasiswa.ProdiID
                  INNER JOIN jenjang ON jenjang.ID=mahasiswa.JenjangID
                  INNER JOIN detailkurikulum ON detailkurikulum.ID = rencanastudi.DetailKurikulumID
                  INNER JOIN tahun ON rencanastudi.TahunID=tahun.ID
                  INNER JOIN skripsi ON skripsi.MhswID=mahasiswa.ID and skripsi.TahunID=tahun.ID
                  INNER JOIN pengajuan_proposal on pengajuan_proposal.SkripsiID=skripsi.ID
                  WHERE
                  skripsi.MengajukanSidang='1' and pengajuan_proposal.StatusLulus='1' and skripsi.StatusBimbingan_proposal='1' and skripsi.StatusBimbingan_skripsi='1'
                  and detailkurikulum.JenisMKID='4' {$whr}
                  GROUP BY mahasiswa.ID order by mahasiswa.NPM limit {$limit} offset {$offset}";

        return DB::select($sql);
    }

    public function countData($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '')
    {
        $whr = "";
        if ($TahunMasuk) {
            $whr .= " AND mahasiswa.TahunMasuk='" . addslashes($TahunMasuk) . "' ";
        }
        if ($TahunID) {
            $whr .= " AND tahun.ID='" . addslashes($TahunID) . "' ";
        }
        if ($ProgramID) {
            $whr .= " AND mahasiswa.ProgramID='" . addslashes($ProgramID) . "' ";
        }
        if ($ProdiID) {
            $whr .= " AND mahasiswa.ProdiID='" . addslashes($ProdiID) . "' ";
        }
        if ($keyword) {
            $whr .= " AND (mahasiswa.Nama LIKE '%" . addslashes($keyword) . "%' OR mahasiswa.NPM LIKE '%" . addslashes($keyword) . "%' )";
        }

        $sql = "SELECT count(*) as jml from ( SELECT
                  rencanastudi.ID
                  FROM mahasiswa
                  INNER JOIN rencanastudi ON rencanastudi.MhswID=mahasiswa.ID
                  INNER JOIN program ON program.ID=mahasiswa.ProgramID
                  INNER JOIN programstudi ON programstudi.ID=mahasiswa.ProdiID
                  INNER JOIN jenjang ON jenjang.ID=mahasiswa.JenjangID
                  INNER JOIN detailkurikulum ON detailkurikulum.ID = rencanastudi.DetailKurikulumID
                  INNER JOIN tahun ON rencanastudi.TahunID=tahun.ID
                  INNER JOIN skripsi ON skripsi.MhswID=mahasiswa.ID and skripsi.TahunID=tahun.ID
                  INNER JOIN pengajuan_proposal on pengajuan_proposal.SkripsiID=skripsi.ID
                  WHERE
                  skripsi.MengajukanSidang='1' and pengajuan_proposal.StatusLulus='1' and skripsi.StatusBimbingan_proposal='1' and skripsi.StatusBimbingan_skripsi='1'
                  and detailkurikulum.JenisMKID='4' {$whr}
                  GROUP BY mahasiswa.ID order by mahasiswa.NPM) a";

        $result = DB::select($sql);
        return $result[0]->jml ?? 0;
    }

    public function getDataTahunSemester()
    {
        return DB::table('tahun')
            ->select('ID', 'TahunID', 'Nama', 'Semester', 'ProsesBuka')
            ->orderBy('TahunID', 'DESC')
            ->get();
    }

    public function getDataTahunAngkatan()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->groupBy('TahunMasuk')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function publishKeMahasiswa($selected, $status_publish, $userID)
    {
        $success = 0;
        $arr_bobot = [];
        $detailkurikulum_arr = [];
        $prodi_arr = [];
        $program_arr = [];
        $nama_jenjang_arr = [];
        $tahun_arr = [];

        foreach ($selected as $ID) {
            $skripsi = DB::table('skripsi')->where('ID', $ID)->first();
            if (!$skripsi) continue;

            $KRSID = $skripsi->KRSID;
            $MhswID = $skripsi->MhswID;
            $tahunID = $skripsi->TahunID;

            $mahasiswa = DB::table('mahasiswa')
                ->select('ID', 'NPM', 'Nama', 'ProgramID', 'ProdiID', 'JenjangID', 'TahunMasuk')
                ->where('ID', $MhswID)
                ->first();

            if (!$mahasiswa) continue;

            $ProdiID = $mahasiswa->ProdiID;
            $TahunMasuk = $mahasiswa->TahunMasuk;

            if (!isset($arr_bobot[$ProdiID][$TahunMasuk])) {
                $arr_bobot[$ProdiID][$TahunMasuk] = get_bobot_angka($MhswID);
            }
            $get_bobot_angka = $arr_bobot[$ProdiID][$TahunMasuk];

            if ($status_publish == 1) {
                $rencanastudi = DB::table('rencanastudi')->where('ID', $KRSID)->first();
                if (!$rencanastudi) continue;

                if (!isset($detailkurikulum_arr[$rencanastudi->DetailKurikulumID])) {
                    $detailkurikulum_arr[$rencanastudi->DetailKurikulumID] = DB::table('detailkurikulum')->where('ID', $rencanastudi->DetailKurikulumID)->first();
                }
                if (!isset($program_arr[$mahasiswa->ProgramID])) {
                    $program_arr[$mahasiswa->ProgramID] = DB::table('program')->where('ID', $mahasiswa->ProgramID)->first();
                }
                if (!isset($prodi_arr[$mahasiswa->ProdiID])) {
                    $prodi_arr[$mahasiswa->ProdiID] = DB::table('programstudi')->where('ID', $mahasiswa->ProdiID)->first();
                }
                if (!isset($nama_jenjang_arr[$mahasiswa->JenjangID])) {
                    $nama_jenjang_arr[$mahasiswa->JenjangID] = get_field($mahasiswa->JenjangID, 'jenjang');
                }
                if (!isset($tahun_arr[$tahunID])) {
                    $tahun_arr[$tahunID] = DB::table('tahun')->where('ID', $tahunID)->first();
                }

                $det = $detailkurikulum_arr[$rencanastudi->DetailKurikulumID];
                $program = $program_arr[$mahasiswa->ProgramID];
                $prodi = $prodi_arr[$mahasiswa->ProdiID];
                $nama_jenjang = $nama_jenjang_arr[$mahasiswa->JenjangID];
                $kode_tahun = $tahun_arr[$tahunID]->TahunID ?? '';

                $NilaiHuruf = $skripsi->NilaiHuruf;
                $bobot = (isset($get_bobot_angka[$NilaiHuruf]) && $get_bobot_angka[$NilaiHuruf]) ? $get_bobot_angka[$NilaiHuruf]->Bobot : 0;

                $input = [
                    'rencanastudiID' => $KRSID,
                    'MhswID' => $MhswID,
                    'NPM' => $mahasiswa->NPM,
                    'NamaMahasiswa' => $mahasiswa->Nama,
                    'ProgramID' => $program->ID ?? null,
                    'ProdiID' => $prodi->ID ?? null,
                    'NamaProdi' => $nama_jenjang . ' | ' . ($prodi->Nama ?? ''),
                    'NamaProgram' => $program->Nama ?? '',
                    'TahunMasuk' => $mahasiswa->TahunMasuk,
                    'DetailKurikulumID' => $det->ID ?? null,
                    'MKKode' => $det->MKKode ?? '',
                    'NamaMataKuliah' => $det->Nama ?? '',
                    'TotalSKS' => $det->TotalSKS ?? 0,
                    'SKSTatapMuka' => $det->SKSTatapMuka ?? 0,
                    'SKSPraktikum' => $det->SKSPraktikum ?? 0,
                    'SKSPraktekLap' => $det->SKSPraktekLap ?? 0,
                    'Semester' => $det->Semester ?? '',
                    'TahunID' => $tahunID,
                    'KodeTahun' => $kode_tahun,
                    'NilaiAkhir' => $skripsi->NilaiAkhir,
                    'NilaiHuruf' => $NilaiHuruf,
                    'Bobot' => $bobot,
                    'NilaiBobot' => $bobot * ($det->TotalSKS ?? 0),
                    'ValidasiDosen' => 1,
                    'PublishTranskrip' => 1,
                    'PublishKHS' => 1,
                    'UserID' => $userID,
                ];

                $cek = DB::table('nilai')->where('rencanastudiID', $rencanastudi->ID)->first();
                if (empty($cek)) {
                    DB::table('nilai')->insert($input);
                } else {
                    DB::table('nilai')->where('ID', $cek->ID)->update($input);
                }
                $success++;
            } else {
                DB::table('nilai')->where('rencanastudiID', $KRSID)->where('MhswID', $MhswID)->delete();
                $success++;
            }

            DB::table('skripsi')->where('ID', $skripsi->ID)->update(['PublishNilaiMahasiswa' => $status_publish]);
            DB::table('nilai_sidang')->where('SkripsiID', $skripsi->ID)->update([
                'Publish' => $status_publish,
                'WaktuPublish' => date('Y-m-d H:i:s'),
            ]);
        }

        return $success;
    }
}
