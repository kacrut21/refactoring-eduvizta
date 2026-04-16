<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ListPengajuanSidangService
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
                  skripsi.ID as SkripsiID,
                  skripsi.PembimbingSkripsi,
                  skripsi.PembimbingProposal,
                  program.Nama as NamaProgram,
                  concat(jenjang.Nama,' ',programstudi.Nama) AS NamaProdi,
                  rencanastudi.approval AS Approval,
                  rencanastudi.ID AS rencanastudiID,
                  CONCAT(
                    detailkurikulum.MKKode,
                    ' | ',
                    detailkurikulum.Nama
                  ) AS NamaMK,
                  skripsi.MengajukanSidang,
                  skripsi.TanggalMengajukanSidang,
                  skripsi.Judul,
                  skripsi.BerkasSkripsi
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

    public function editPembimbingSkripsi($krsID, $PembimbingID, $userID)
    {
        $krs = DB::table('rencanastudi')->where('ID', $krsID)->first();
        if (!$krs) return 'notfound';

        $mahasiswa = DB::table('mahasiswa')->where('ID', $krs->MhswID)->first();
        if (!$mahasiswa) return 'notfound';

        $cek_skripsi = DB::table('skripsi')
            ->where('MhswID', $krs->MhswID)
            ->where('TahunID', $krs->TahunID)
            ->first();

        $upd = [
            'PembimbingSkripsi' => $PembimbingID,
            'LastUpdateUserID' => $userID,
        ];

        if ($cek_skripsi && $cek_skripsi->ID) {
            DB::table('skripsi')->where('ID', $cek_skripsi->ID)->update($upd);
        } else {
            $upd['KRSID'] = $krs->ID;
            $upd['TahunID'] = $krs->TahunID;
            $upd['MhswID'] = $mahasiswa->ID;
            $upd['NIM'] = $mahasiswa->NPM;
            $upd['ProdiID'] = $mahasiswa->ProdiID;
            $upd['JenjangID'] = $mahasiswa->JenjangID;
            $upd['ProgramID'] = $mahasiswa->ProgramID;
            $upd['TahunMasuk'] = $mahasiswa->TahunMasuk;
            $upd['NamaLengkap'] = $mahasiswa->Nama;
            $upd['HP'] = $mahasiswa->HP;
            $upd['user_id'] = $userID;
            DB::table('skripsi')->insert($upd);
        }

        return 'success';
    }

    public function editPembimbingProposal($krsID, $PembimbingID, $userID)
    {
        $krs = DB::table('rencanastudi')->where('ID', $krsID)->first();
        if (!$krs) return 'notfound';

        $mahasiswa = DB::table('mahasiswa')->where('ID', $krs->MhswID)->first();
        if (!$mahasiswa) return 'notfound';

        $cek_skripsi = DB::table('skripsi')
            ->where('MhswID', $krs->MhswID)
            ->where('TahunID', $krs->TahunID)
            ->first();

        $upd = [
            'PembimbingProposal' => $PembimbingID,
            'LastUpdateUserID' => $userID,
        ];

        if ($cek_skripsi && $cek_skripsi->ID) {
            DB::table('skripsi')->where('ID', $cek_skripsi->ID)->update($upd);
        } else {
            $upd['KRSID'] = $krs->ID;
            $upd['TahunID'] = $krs->TahunID;
            $upd['MhswID'] = $mahasiswa->ID;
            $upd['NIM'] = $mahasiswa->NPM;
            $upd['ProdiID'] = $mahasiswa->ProdiID;
            $upd['JenjangID'] = $mahasiswa->JenjangID;
            $upd['ProgramID'] = $mahasiswa->ProgramID;
            $upd['NamaLengkap'] = $mahasiswa->Nama;
            $upd['HP'] = $mahasiswa->HP;
            $upd['user_id'] = $userID;
            DB::table('skripsi')->insert($upd);
        }

        return 'success';
    }
}
