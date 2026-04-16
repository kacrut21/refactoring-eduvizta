<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ApprovalPengajuanProposalService
{
    public function countData($type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword)
    {
        $query = $this->getBaseQuery($type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword);
        return $query->count('mahasiswa.ID');
    }

    public function getData($limit, $offset, $type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword)
    {
        $query = $this->getBaseQuery($type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword);
        
        $query->selectRaw('
            mahasiswa.ID as MhswID,
            program.Nama as namaProgram,
            CONCAT(jenjang.Nama, " | ", programstudi.Nama) as namaProdi,
            "" as namaKelas,
            kurikulum.Nama as namaKurikulum,
            mahasiswa.TahunMasuk as tahunMasuk,
            mahasiswa.StatusPindahan as statusPindahan,
            mahasiswa.NPM as npm,
            mahasiswa.Nama as namaMahasiswa,
            pengajuan_proposal.*
        ');

        return $query->limit($limit)->offset($offset)->get();
    }

    private function getBaseQuery($type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword)
    {
        $levelKode = explode(',', Session::get('LevelKode', ''));
        $entityID = Session::get('EntityID');
        $kar = DB::table('karyawan')->where('ID', $entityID)->first();
        
        $arrProdi = [];
        if ($kar && $kar->ProdiID) {
            $arrProdi = explode(",", $kar->ProdiID);
        }

        $query = DB::table('mahasiswa')
            ->join('pengajuan_proposal', 'mahasiswa.ID', '=', 'pengajuan_proposal.MhswID')
            ->leftJoin('program', 'program.ID', '=', 'mahasiswa.ProgramID')
            ->leftJoin('programstudi', 'programstudi.ID', '=', 'mahasiswa.ProdiID')
            ->leftJoin('jenjang', 'programstudi.JenjangID', '=', 'jenjang.ID')
            ->leftJoin('kurikulum', 'kurikulum.ID', '=', 'mahasiswa.KurikulumID');

        if (!empty($programID)) {
            $query->where('mahasiswa.ProgramID', $programID);
        }
        if (!empty($prodiID)) {
            $query->where('mahasiswa.ProdiID', $prodiID);
        } else {
            if (!in_array('SPR', $levelKode)) {
                $query->whereIn('mahasiswa.ProdiID', $arrProdi);
            }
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
        if (!empty($tahunID)) {
            $query->where('pengajuan_proposal.TahunID', $tahunID);
        }
        if (!empty($keyword)) {
            $query->where(function($q) use ($keyword) {
                $q->where('mahasiswa.NPM', 'LIKE', "%{$keyword}%")
                  ->orWhere('mahasiswa.Nama', 'LIKE', "%{$keyword}%");
            });
        }

        if ($type == 'perpustakaan') {
            // custom logic perpus
        }

        $query->orderBy('mahasiswa.NPM', 'ASC');
        $query->groupBy('pengajuan_proposal.ID');

        return $query;
    }

    public function processApproval($id, $ApprovalPerpus, $userID)
    {
        return DB::table('pengajuan_proposal')
            ->where('ID', $id)
            ->update([
                'ApprovalPerpus' => $ApprovalPerpus,
                'LastUpdateUserID' => $userID
            ]);
    }

    public function processApprovalBulk($ids, $ApprovalPerpus, $userID)
    {
        return DB::table('pengajuan_proposal')
            ->whereIn('ID', $ids)
            ->update([
                'ApprovalPerpus' => $ApprovalPerpus,
                'LastUpdateUserID' => $userID
            ]);
    }

    public function getKurikulum($programID, $prodiID)
    {
        $query = DB::table('kurikulum')
            ->select('kurikulum.ID as kurikulumID', 'kurikulum.Nama as namaKurikulum');

        if (!empty($programID)) {
            $query->whereRaw("FIND_IN_SET(?, kurikulum.Program)", [$programID]);
        }
        if (!empty($prodiID)) {
            $query->whereRaw("FIND_IN_SET(?, kurikulum.Prodi2)", [$prodiID]);
        } else {
            $identitas = DB::table('programstudi')->pluck('ID')->toArray();
            if(!empty($identitas)) {
                $regex = ",(" . implode('|', $identitas) . "),";
                $query->whereRaw("CONCAT(',', Prodi2, ',') REGEXP ?", [$regex]);
            }
        }

        return $query->orderBy('kurikulum.Nama', 'ASC')->get();
    }

    public function getKelas($prodiID)
    {
        return DB::table('kelas')
            ->select('kelas.ID as kelasID', 'kelas.Nama as namaKelas')
            ->where('ProdiID', $prodiID)
            ->orWhere('ProdiID', 0)
            ->orderBy('kelas.Nama', 'ASC')
            ->get();
    }

    public function getTahunMasuk($programID = '', $prodiID = '', $kurikulumID = '')
    {
        $query = DB::table('mahasiswa')
            ->selectRaw('DISTINCT TahunMasuk as tahunMasuk')
            ->whereNotNull('TahunMasuk')
            ->where('TahunMasuk', '!=', '');

        if (!empty($programID)) {
            $query->where('ProgramID', $programID);
        }
        if (!empty($prodiID)) {
            $query->where('ProdiID', $prodiID);
        }
        if (!empty($kurikulumID)) {
            $query->where('KurikulumID', $kurikulumID);
        }

        return $query->orderBy('TahunMasuk', 'DESC')->get();
    }
}
