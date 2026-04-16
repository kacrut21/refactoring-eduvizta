<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ApprovalDosenKbkService
{
    public function getBaseQuery($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $DosenKBK = '', $isCount = false)
    {
        $query = DB::table('mahasiswa')
            ->join('rencanastudi', 'rencanastudi.MhswID', '=', 'mahasiswa.ID')
            ->join('program', 'program.ID', '=', 'mahasiswa.ProgramID')
            ->join('programstudi', 'programstudi.ID', '=', 'mahasiswa.ProdiID')
            ->join('jenjang', 'jenjang.ID', '=', 'mahasiswa.JenjangID')
            ->join('detailkurikulum', 'detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
            ->join('tahun', 'tahun.ID', '=', 'rencanastudi.TahunID')
            ->join('skripsi', function ($join) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                     ->on('skripsi.TahunID', '=', 'tahun.ID');
            })
            ->leftJoin('setpembimbing', 'setpembimbing.MhswID', '=', 'mahasiswa.ID')
            ->leftJoin('dosen', 'dosen.ID', '=', 'setpembimbing.DosenID')
            ->where('detailkurikulum.JenisMKID', '4')
            ->whereNotNull('skripsi.DosenKBK')
            ->where('skripsi.DosenKBK', '!=', '0')
            ->where('skripsi.DosenKBK', '!=', '');

        if ($TahunMasuk) {
            $query->where('mahasiswa.TahunMasuk', $TahunMasuk);
        }
        if ($TahunID) {
            $query->where('tahun.ID', $TahunID);
        }
        if ($ProgramID) {
            $query->where('mahasiswa.ProgramID', $ProgramID);
        }
        if ($ProdiID) {
            $query->where('mahasiswa.ProdiID', $ProdiID);
        }
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('mahasiswa.Nama', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('mahasiswa.NPM', 'LIKE', '%' . $keyword . '%');
            });
        }
        if ($DosenKBK) {
            $query->where('skripsi.DosenKBK', $DosenKBK);
        }

        if (!$isCount) {
            $query->selectRaw("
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
                skripsi.DosenKBK,
                skripsi.ApprovalDosenKBK,
                program.Nama as NamaProgram,
                CONCAT(jenjang.Nama, ' ', programstudi.Nama) AS NamaProdi,
                rencanastudi.approval AS Approval,
                rencanastudi.ID AS rencanastudiID,
                CONCAT(IFNULL(dosen.Title,''), ' ', dosen.Nama, ' ', IFNULL(dosen.Gelar,'')) AS Pembimbing,
                CONCAT(detailkurikulum.MKKode, ' | ', detailkurikulum.Nama) AS NamaMK
            ")
            ->groupBy('mahasiswa.ID')
            ->orderBy('mahasiswa.NPM', 'ASC');
        } else {
            $query->selectRaw('mahasiswa.ID')->groupBy('mahasiswa.ID');
        }

        return $query;
    }

    public function countData($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $DosenKBK = '')
    {
        $query = $this->getBaseQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $DosenKBK, true);
        return $query->get()->count();
    }

    public function getData($limit, $offset, $TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $DosenKBK = '')
    {
        $query = $this->getBaseQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $DosenKBK, false);
        return $query->limit($limit)->offset($offset)->get();
    }

    public function getDosenKbkList()
    {
        $kar = DB::table('karyawan')->where('ID', Session::get('EntityID'))->first();
        $khusus = 0;

        $query = DB::table('karyawan as b')
            ->selectRaw("b.ID, b.Nama, b.NIP, '' as NIDN, b.Title, b.Gelar, COUNT(a.MhswID) as JumlahBimbingan")
            ->leftJoin('skripsi as a', 'a.DosenKBK', '=', 'b.ID')
            ->join('user', function($join) {
                $join->on('user.EntityID', '=', 'b.ID')
                     ->where('user.TabelUserID', 1);
            })
            ->join('leveluser', function($join) {
                $join->on('leveluser.UserID', '=', 'user.ID')
                     ->where('leveluser.LevelID', 90);
            })
            ->where('b.Nama', 'NOT LIKE', '%-%')
            ->groupBy('b.ID')
            ->orderBy('b.Nama', 'ASC');

        $levelUserArr = explode(',', Session::get('LevelUser', ''));
        if (in_array('90', $levelUserArr) && is_object($kar)) {
            $query->where('a.DosenKBK', $kar->ID);
            $khusus = 1;
        }

        return [
            'khusus' => $khusus,
            'list' => $query->get()
        ];
    }

    public function getDosenKbkArrayForSearch($TahunID = '')
    {
        $query = DB::table('karyawan as b')
            ->selectRaw("b.ID, b.Nama, b.NIP, '' as NIDN, b.Title, b.Gelar, COUNT(a.MhswID) as JumlahBimbingan")
            ->leftJoin('skripsi as a', function($join) use ($TahunID) {
                $join->on('a.DosenKBK', '=', 'b.ID');
                if ($TahunID) {
                    $join->where('a.TahunID', $TahunID);
                }
            })
            ->join('user', function($join) {
                $join->on('user.EntityID', '=', 'b.ID')
                     ->where('user.TabelUserID', 1);
            })
            ->join('leveluser', function($join) {
                $join->on('leveluser.UserID', '=', 'user.ID')
                     ->where('leveluser.LevelID', 19);
            })
            ->where('b.Nama', 'NOT LIKE', '%-%')
            ->groupBy('b.ID')
            ->orderBy('b.Nama', 'ASC');

        $list = $query->get();
        $arr = [];
        foreach ($list as $l) {
            $arr[$l->ID] = $l;
        }
        return $arr;
    }

    public function processApproval($selectedIds, $status_approve)
    {
        $success = 0;
        if (!empty($selectedIds)) {
            foreach ($selectedIds as $skripsi_id) {
                $run = DB::table('skripsi')->where('ID', $skripsi_id)->update([
                    'ApprovalDosenKBK' => $status_approve
                ]);
                if ($run) {
                    $success++;
                }
            }
        }
        return $success;
    }
}
