<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MonitoringBimbinganProposalService
{
    public function getBaseQuery($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '', $isCount = false)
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
            ->leftJoin('bimbingan_proposal', 'bimbingan_proposal.SkripsiID', '=', 'skripsi.ID')
            ->where('detailkurikulum.JenisMKID', '4')
            ->whereNotNull('skripsi.PembimbingProposal');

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
            $query->where(function ($q) use ($keyword) {
                $q->where('mahasiswa.Nama', 'LIKE', '%' . $keyword . '%')
                  ->orWhere('mahasiswa.NPM', 'LIKE', '%' . $keyword . '%');
            });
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
                skripsi.PembimbingProposal,
                program.Nama as NamaProgram,
                CONCAT(jenjang.Nama, ' ', programstudi.Nama) AS NamaProdi,
                rencanastudi.approval AS Approval,
                rencanastudi.ID AS rencanastudiID,
                CONCAT(detailkurikulum.MKKode, ' | ', detailkurikulum.Nama) AS NamaMK,
                skripsi.Judul,
                skripsi.StatusBimbingan_proposal,
                COUNT(bimbingan_proposal.ID) as JumlahBimbingan,
                MIN(bimbingan_proposal.Tanggal) as TanggalMulai,
                MAX(bimbingan_proposal.Tanggal) as TanggalSelesai
            ")
            ->groupBy('mahasiswa.ID')
            ->orderBy('mahasiswa.NPM', 'ASC');
        } else {
            $query->selectRaw('mahasiswa.ID')->groupBy('mahasiswa.ID');
        }

        return $query;
    }

    public function countData($TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '')
    {
        $query = $this->getBaseQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, true);
        return $query->get()->count();
    }

    public function getData($limit, $offset, $TahunMasuk = '', $TahunID = '', $ProgramID = '', $ProdiID = '', $keyword = '')
    {
        $query = $this->getBaseQuery($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, false);
        return $query->limit($limit)->offset($offset)->get();
    }

    public function getAngkatanOptions()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->whereNotNull('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->groupBy('TahunMasuk')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')
            ->select('ID', 'TahunID', 'Nama', 'Semester', 'ProsesBuka')
            ->orderBy('TahunID', 'DESC')
            ->get();
    }

    public function getBimbinganLogs($SkripsiID)
    {
        $skripsi = DB::table('skripsi')->where('ID', $SkripsiID)->first();
        $getBimbinganProposal = [];

        if (is_object($skripsi)) {
            $getBimbinganProposal = DB::table('bimbingan_proposal')
                ->where('SkripsiID', $skripsi->ID)
                ->orderBy('Tanggal', 'ASC')
                ->get();
        }

        return [
            'skripsi' => $skripsi,
            'getBimbinganProposal' => $getBimbinganProposal
        ];
    }
}
