<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class IjazahMahasiswaService
{
    public function getProgramList()
    {
        return DB::table('program')->orderBy('Nama', 'ASC')->get();
    }

    public function getProgramStudiList()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }

    public function getTahunList()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->whereNotNull('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->distinct()
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function countLulus($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '')
    {
        return $this->baseLulusQuery($programID, $prodiID, $tahunMasuk, $keyword)
            ->count('mahasiswa.ID');
    }

    public function getDataLulus($limit, $offset, $programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '')
    {
        $query = $this->baseLulusQuery($programID, $prodiID, $tahunMasuk, $keyword)
            ->orderBy('mahasiswa.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function getMahasiswaById($mhswID)
    {
        return DB::table('mahasiswa')->where('ID', $mhswID)->first();
    }

    public function getIdentitas()
    {
        return DB::table('identitas')->limit(1)->first();
    }

    public function updateMahasiswaIjazah($mhswID, array $data)
    {
        return DB::table('mahasiswa')->where('ID', $mhswID)->update($data);
    }

    protected function baseLulusQuery($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '')
    {
        $userID = Session::get('UserID');
        $user = $userID ? DB::table('user')->where('ID', $userID)->first() : null;
        $arrProgram = !empty($user?->ProgramID) ? explode(',', $user->ProgramID) : [];
        $arrProdi = !empty($user?->ProdiID) ? explode(',', $user->ProdiID) : [];
        $levelKode = explode(',', (string) Session::get('LevelKode'));

        $query = DB::table('mahasiswa')
            ->select('mahasiswa.*')
            ->where('mahasiswa.jenis_mhsw', 'mhsw')
            ->where('mahasiswa.StatusMhswID', '1');

        if ($programID !== null && $programID !== '') {
            $query->where('mahasiswa.ProgramID', $programID);
        } elseif (!in_array('SPR', $levelKode, true) && !empty($arrProgram)) {
            $query->whereIn('mahasiswa.ProgramID', $arrProgram);
        }

        if ($prodiID !== null && $prodiID !== '') {
            $query->where('mahasiswa.ProdiID', $prodiID);
        } elseif (!in_array('SPR', $levelKode, true) && !empty($arrProdi)) {
            $query->whereIn('mahasiswa.ProdiID', $arrProdi);
        }

        if ($tahunMasuk !== null && $tahunMasuk !== '') {
            $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('mahasiswa.NPM', 'like', '%' . $keyword . '%')
                    ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query;
    }
}