<?php

namespace App\Services;

use App\Models\MahasiswaKkn;
use Illuminate\Support\Facades\DB;

class ListPendaftaranKknService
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
        return DB::table('semuatahun')->orderBy('TahunID', 'DESC')->get();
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
        $query = DB::table('periode_kkn');
        if ($tahunID) {
            $query->where('TahunID', $tahunID);
        }

        return $query->get();
    }

    public function getDataPengajuanMahasiswaKKN($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval)
    {
        $query = $this->basePengajuanQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval)
            ->orderBy('mahasiswa_kkn.NamaTempatKKN', 'ASC')
            ->groupBy('mahasiswa_kkn.user_id');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function countDataPengajuanMahasiswaKKN($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval)
    {
        return $this->basePengajuanQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval)
            ->groupBy('mahasiswa_kkn.user_id')
            ->get()
            ->count();
    }

    public function getDetailMahasiswaKkn($userId, $periodeKKNID)
    {
        return DB::table('mahasiswa_kkn')
            ->where('user_id', $userId)
            ->where('PeriodeKKNID', $periodeKKNID)
            ->get();
    }

    public function updateApprove($userId, $periodeKKNID, $approve)
    {
        return DB::table('mahasiswa_kkn')
            ->where('user_id', $userId)
            ->where('PeriodeKKNID', $periodeKKNID)
            ->update(['Approve' => $approve]);
    }

    public function getPengajuanRow($userId, $periodeKKNID)
    {
        return DB::table('mahasiswa_kkn')
            ->where('user_id', $userId)
            ->where('PeriodeKKNID', $periodeKKNID)
            ->first();
    }

    public function deletePengajuanByUserAndPeriode($userId, $periodeKKNID)
    {
        return DB::table('mahasiswa_kkn')
            ->where('user_id', $userId)
            ->where('PeriodeKKNID', $periodeKKNID)
            ->delete();
    }

    public function getMahasiswaKknById($id)
    {
        return MahasiswaKkn::where('ID', $id)->first();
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
        $dos = DB::table('dosen')->select('ID', 'Title', 'Gelar', 'Nama')->where('ID', $dosenId)->first();
        if (!$dos) {
            return '';
        }

        return trim(($dos->Title ?? '') . ' ' . ($dos->Nama ?? '') . ' ' . ($dos->Gelar ?? ''));
    }

    public function hasNilaiKkn($mhswIdKelompok, $periodeKKNID)
    {
        if (empty($mhswIdKelompok) || empty($periodeKKNID)) {
            return false;
        }

        $row = DB::selectOne("SELECT ID from nilai_kkn where MhswID in ($mhswIdKelompok) and PeriodeKKNID = ? limit 1", [$periodeKKNID]);

        return !empty($row?->ID);
    }

    protected function basePengajuanQuery($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval)
    {
        $query = DB::table('mahasiswa')
            ->select('mahasiswa_kkn.*')
            ->join('mahasiswa_kkn', function ($join) use ($tahunID) {
                $join->on('mahasiswa.ID', '=', 'mahasiswa_kkn.MhswID');
                if (!empty($tahunID)) {
                    $join->where('mahasiswa_kkn.TahunID', '=', $tahunID);
                }
            });

        if (!empty($programID)) {
            $query->where('mahasiswa.ProgramID', $programID);
        }
        if (!empty($prodiID)) {
            $query->where('mahasiswa.ProdiID', $prodiID);
        }
        if (!empty($tahunID)) {
            $query->where('mahasiswa_kkn.TahunID', $tahunID);
        }
        if (!empty($tahunMasuk)) {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }
        if (!empty($keyword)) {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('mahasiswa_kkn.NamaTempatKKN', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa_kkn.AlamatTempatKKN', 'like', '%' . $keyword . '%');
            });
        }
        if (!empty($periodeKKNID)) {
            $query->where('mahasiswa_kkn.PeriodeKKNID', $periodeKKNID);
        }
        if (!empty($approval)) {
            $app = ($approval === 'on') ? 1 : 0;
            $query->where('mahasiswa_kkn.Approve', $app);
        }

        return $query;
    }
}
