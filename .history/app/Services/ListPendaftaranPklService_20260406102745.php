<?php

namespace App\Services;

use App\Models\MahasiswaPkl;
use Illuminate\Support\Facades\DB;

class ListPendaftaranPklService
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

    public function getDataPengajuanMahasiswaPKL($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
    {
        $query = $this->basePengajuanQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
            ->orderBy('mahasiswa_pkl.NamaIndustri', 'ASC')
            ->groupBy('mahasiswa_pkl.user_id');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function countDataPengajuanMahasiswaPKL($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
    {
        return $this->basePengajuanQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
            ->groupBy('mahasiswa_pkl.user_id')
            ->get()
            ->count();
    }

    public function getDetailMahasiswaPkl($userId, $periodePKLID)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->get();
    }

    public function getPengajuanRow($userId, $periodePKLID)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->first();
    }

    public function getPembimbingModalData($userId, $periodePKLID)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->first();
    }

    public function getDosenOptions()
    {
        return DB::table('dosen')->orderBy('Nama', 'ASC')->get();
    }

    public function updatePembimbing($userId, $periodePKLID, $pembimbingPKL)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->update(['PembimbingPKL' => $pembimbingPKL]);
    }

    public function updateProposalApproval($userId, $periodePKLID, $approve)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->update(['Approve' => $approve]);
    }

    public function updateFileSurat($userId, $periodePKLID, $fileSurat)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->update(['FileSurat' => $fileSurat]);
    }

    public function deletePengajuanByUserAndPeriode($userId, $periodePKLID)
    {
        return DB::table('mahasiswa_pkl')
            ->where('user_id', $userId)
            ->where('PeriodePKLID', $periodePKLID)
            ->delete();
    }

    public function getMahasiswaPklById($id)
    {
        return MahasiswaPkl::where('ID', $id)->first();
    }

    public function hasNilaiPkl($mhswIdKelompok, $periodePKLID)
    {
        if (empty($mhswIdKelompok) || empty($periodePKLID)) {
            return false;
        }

        $row = DB::selectOne("SELECT ID from nilai_pkl where MhswID in ($mhswIdKelompok) and PeriodePKLID = ? limit 1", [$periodePKLID]);

        return !empty($row?->ID);
    }

    public function getUserDisplay($userId)
    {
        $user = get_id($userId, 'user');
        if (!$user) {
            return '';
        }

        $tableMap = [1 => 'karyawan', 2 => 'dosen', 4 => 'mahasiswa'];
        $table = $tableMap[$user->TabelUserID] ?? null;
        if (!$table) {
            return '';
        }

        $select = $user->TabelUserID == 4 ? 'NPM as Kode,Nama' : 'NIP as Kode,Nama';
        $entity = DB::table($table)->selectRaw($select)->where('ID', $user->EntityID)->first();
        if (!$entity) {
            return '';
        }

        return '<b>' . $entity->Kode . '</b><br>' . $entity->Nama . ' (' . $table . ')';
    }

    public function getPembimbingDisplay($dosenId)
    {
        $dos = DB::table('dosen')->select('ID', 'Nama', 'Title', 'Gelar')->where('ID', $dosenId)->first();
        if (!$dos) {
            return '';
        }

        return trim(($dos->Title ?? '') . ' ' . ($dos->Nama ?? '') . ' ' . ($dos->Gelar ?? ''));
    }

    protected function basePengajuanQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID)
    {
        $query = DB::table('mahasiswa')
            ->select('mahasiswa_pkl.*')
            ->join('mahasiswa_pkl', function ($join) use ($tahunID) {
                $join->on('mahasiswa.ID', '=', 'mahasiswa_pkl.MhswID');
                if (!empty($tahunID)) {
                    $join->where('mahasiswa_pkl.TahunID', '=', $tahunID);
                }
            });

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
                $builder->where('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa_pkl.NamaIndustri', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa_pkl.AlamatIndustri', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($periodePKLID)) {
            $query->where('mahasiswa_pkl.PeriodePKLID', $periodePKLID);
        }

        return $query;
    }
}