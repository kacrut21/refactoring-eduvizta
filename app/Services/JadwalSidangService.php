<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class JadwalSidangService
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
                  skripsi.JamSelesaiSidang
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

    public function editJadwalSidang($skripsiID, $PengujiList, $TanggalSidang, $JamMulaiSidang, $JamSelesaiSidang, $userID)
    {
        $skripsi = DB::table('skripsi')->where('ID', $skripsiID)->first();
        if (!$skripsi) return 'notfound';

        // Update jadwal fields
        DB::table('skripsi')->where('ID', $skripsi->ID)->update([
            'TanggalSidang' => $TanggalSidang,
            'JamMulaiSidang' => $JamMulaiSidang,
            'JamSelesaiSidang' => $JamSelesaiSidang,
            'LastUpdateUserID' => $userID,
        ]);

        // Process penguji list
        $input_penguji_dosen = [];
        $i = 1;

        if (!empty($PengujiList)) {
            foreach ($PengujiList as $dosenID) {
                if (empty($dosenID)) {
                    $i++;
                    continue;
                }

                $existing = DB::table('penguji_sidang')
                    ->where('SkripsiID', $skripsi->ID)
                    ->where('DosenID', $dosenID)
                    ->first();

                $dosen = DB::table('dosen')
                    ->select('ID', 'Nama', 'Title', 'Gelar')
                    ->where('ID', $dosenID)
                    ->first();

                if ($dosen) {
                    $input_dosen = [
                        'SkripsiID' => $skripsi->ID,
                        'JenjangID' => $skripsi->JenjangID,
                        'MhswID' => $skripsi->MhswID,
                        'TahunID' => $skripsi->TahunID,
                        'DosenID' => $dosen->ID,
                        'NamaDosen' => $dosen->Nama,
                        'TitleDosen' => $dosen->Title,
                        'GelarDosen' => $dosen->Gelar,
                        'Urut' => $i,
                    ];

                    if ($existing) {
                        DB::table('penguji_sidang')->where('ID', $existing->ID)->update($input_dosen);
                    } else {
                        DB::table('penguji_sidang')->insert($input_dosen);
                    }
                }
                $i++;
            }
        }

        // Delete penguji not in the list
        $validDosenIDs = array_filter($PengujiList ?? [], function ($v) { return !empty($v); });
        if (empty($validDosenIDs)) {
            $validDosenIDs = ['0'];
        }
        DB::table('penguji_sidang')
            ->whereNotIn('DosenID', $validDosenIDs)
            ->where('SkripsiID', $skripsi->ID)
            ->delete();

        return 'success';
    }
}
