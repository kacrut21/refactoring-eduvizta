<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SetYudisiumService
{
    public function getData($limit, $offset, $TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $TanggalYudisium = '', $NilaiHuruf = '')
    {
        $whr = "";
        if ($TahunMasuk) { $whr .= " AND mahasiswa.TahunMasuk='" . addslashes($TahunMasuk) . "' "; }
        if ($TahunID)    { $whr .= " AND tahun.ID='" . addslashes($TahunID) . "' "; }
        if ($ProgramID)  { $whr .= " AND mahasiswa.ProgramID='" . addslashes($ProgramID) . "' "; }
        if ($ProdiID)    { $whr .= " AND mahasiswa.ProdiID='" . addslashes($ProdiID) . "' "; }
        if ($keyword)    { $whr .= " AND (mahasiswa.Nama LIKE '%" . addslashes($keyword) . "%' OR mahasiswa.NPM LIKE '%" . addslashes($keyword) . "%' )"; }
        if ($TanggalYudisium) { $whr .= " AND skripsi.TanggalYudisium='" . addslashes($TanggalYudisium) . "'"; }
        if ($NilaiHuruf) { $whr .= " AND skripsi.NilaiHuruf='" . addslashes($NilaiHuruf) . "'"; }

        $sql = "SELECT
                  rencanastudi.ID, mahasiswa.ID AS MhswID, detailkurikulum.ID AS DetailKurikulumID,
                  tahun.Nama AS NamaTahun, mahasiswa.NPM, mahasiswa.KonsentrasiID, mahasiswa.Nama,
                  mahasiswa.TempatLahir, mahasiswa.TanggalLahir, mahasiswa.HP, mahasiswa.JenjangID,
                  skripsi.ID as SkripsiID, skripsi.PembimbingSkripsi, skripsi.PembimbingProposal,
                  program.Nama as NamaProgram,
                  concat(jenjang.Nama,' ',programstudi.Nama) AS NamaProdi,
                  rencanastudi.approval AS Approval, rencanastudi.ID AS rencanastudiID,
                  CONCAT(detailkurikulum.MKKode, ' | ', detailkurikulum.Nama) AS NamaMK,
                  skripsi.MengajukanSidang, skripsi.TanggalMengajukanSidang, skripsi.Judul,
                  skripsi.BerkasSkripsi, skripsi.TanggalSidang, skripsi.JamMulaiSidang, skripsi.JamSelesaiSidang,
                  skripsi.NilaiHuruf, skripsi.NilaiAkhir, skripsi.PublishNilaiMahasiswa,
                  skripsi.TanggalYudisium, skripsi.LulusSidang, skripsi.NoSKYudisium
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
                  skripsi.PublishNilaiMahasiswa ='1'
                  and skripsi.MengajukanSidang='1' and pengajuan_proposal.StatusLulus='1' and skripsi.StatusBimbingan_proposal='1' and skripsi.StatusBimbingan_skripsi='1'
                  and detailkurikulum.JenisMKID='4' {$whr}
                  GROUP BY mahasiswa.ID order by mahasiswa.NPM limit {$limit} offset {$offset}";

        return DB::select($sql);
    }

    public function countData($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $TanggalYudisium = '', $NilaiHuruf = '')
    {
        $whr = "";
        if ($TahunMasuk) { $whr .= " AND mahasiswa.TahunMasuk='" . addslashes($TahunMasuk) . "' "; }
        if ($TahunID)    { $whr .= " AND tahun.ID='" . addslashes($TahunID) . "' "; }
        if ($ProgramID)  { $whr .= " AND mahasiswa.ProgramID='" . addslashes($ProgramID) . "' "; }
        if ($ProdiID)    { $whr .= " AND mahasiswa.ProdiID='" . addslashes($ProdiID) . "' "; }
        if ($keyword)    { $whr .= " AND (mahasiswa.Nama LIKE '%" . addslashes($keyword) . "%' OR mahasiswa.NPM LIKE '%" . addslashes($keyword) . "%' )"; }
        if ($TanggalYudisium) { $whr .= " AND skripsi.TanggalYudisium='" . addslashes($TanggalYudisium) . "'"; }
        if ($NilaiHuruf) { $whr .= " AND skripsi.NilaiHuruf='" . addslashes($NilaiHuruf) . "'"; }

        $sql = "SELECT count(*) as jml from ( SELECT rencanastudi.ID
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
                  skripsi.PublishNilaiMahasiswa ='1'
                  and skripsi.MengajukanSidang='1' and pengajuan_proposal.StatusLulus='1' and skripsi.StatusBimbingan_proposal='1' and skripsi.StatusBimbingan_skripsi='1'
                  and detailkurikulum.JenisMKID='4' {$whr}
                  GROUP BY mahasiswa.ID order by mahasiswa.NPM) a";

        $result = DB::select($sql);
        return $result[0]->jml ?? 0;
    }

    public function getDataTahunSemester()
    {
        return DB::table('tahun')->select('ID', 'TahunID', 'Nama', 'Semester', 'ProsesBuka')->orderBy('TahunID', 'DESC')->get();
    }

    public function getDataTahunAngkatan()
    {
        return DB::table('mahasiswa')->select('TahunMasuk')->where('TahunMasuk', '!=', '')->groupBy('TahunMasuk')->orderBy('TahunMasuk', 'DESC')->get();
    }

    public function setLulus($selected, $status_lulus, $tanggal_yudisium, $userID)
    {
        $success = 0;
        $arr_tahun = [];
        $arr_nama_status = [];

        foreach ($selected as $idData) {
            $skripsi = DB::table('skripsi')->where('ID', $idData)->first();
            if (!$skripsi) continue;

            $MhswID = $skripsi->MhswID;
            $TahunID = $skripsi->TahunID;

            if (!isset($arr_tahun[$TahunID])) {
                $arr_tahun[$TahunID] = DB::table('tahun')->where('ID', $TahunID)->first();
            }
            $tahun = $arr_tahun[$TahunID];

            $mhsw = DB::table('mahasiswa')->select('ID', 'NPM', 'Nama', 'ProdiID', 'ProgramID', 'TahunMasuk')->where('ID', $MhswID)->first();
            if (!$mhsw) continue;

            $update = ['LulusSidang' => $status_lulus];
            if ($tanggal_yudisium) {
                $update['TanggalYudisium'] = $tanggal_yudisium;
            }
            if ($status_lulus == 2) {
                $update['TanggalYudisium'] = null;
            }

            $StatusMhswID = ($status_lulus == 1) ? 1 : 3;

            if (!isset($arr_nama_status[$StatusMhswID])) {
                $arr_nama_status[$StatusMhswID] = get_field($StatusMhswID, 'statusmahasiswa');
            }
            $NamaStatus = $arr_nama_status[$StatusMhswID];

            $updateData = DB::table('skripsi')->where('ID', $idData)->update($update);
            if ($updateData !== false) {
                $upd_m = ['StatusMhswID' => $StatusMhswID, 'Wisuda' => ($status_lulus == 1) ? '1' : '0'];
                DB::table('mahasiswa')->where('ID', $skripsi->MhswID)->update($upd_m);

                $input = [
                    'ProdiID' => $mhsw->ProdiID,
                    'TahunID' => $tahun->ID ?? $TahunID,
                    'MhswID' => $MhswID,
                    'StatusMahasiswaID' => $StatusMhswID,
                    'Status' => $NamaStatus,
                    'Nomor_Surat' => '',
                    'Mulai_Semester' => $tahun->TahunID ?? '',
                    'Akhir_Semester' => $tahun->TahunID ?? '',
                    'Alasan' => 'Diubah di menu set kelulusan sidang',
                    'Tgl' => $tanggal_yudisium,
                ];
                $insert = DB::table('keteranganstatusmahasiswa')->insert($input);

                if ($insert) {
                    DB::table('log_set_status')->insert([
                        'MhswID' => $mhsw->ID,
                        'NPM' => $mhsw->NPM,
                        'TahunID' => $tahun->ID ?? $TahunID,
                        'StatusMhswID' => $StatusMhswID,
                        'Status' => $NamaStatus,
                        'createdAt' => date('Y-m-d H:i:s'),
                        'UserID' => $userID,
                    ]);
                }

                log_akses('Update', 'Melakukan Set Mahasiswa Lulus ' . ($skripsi->NIM ?? ''));
                $success++;
            }
        }

        return $success;
    }

    public function simpanSkl($ID, $NoSurat, $TanggalSurat)
    {
        DB::table('skripsi')->where('ID', $ID)->update([
            'NoSKYudisium' => $NoSurat,
            'TanggalYudisium' => $TanggalSurat,
        ]);
    }
}
