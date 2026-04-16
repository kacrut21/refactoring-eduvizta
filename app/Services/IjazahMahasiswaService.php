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

    public function count_all_lulus($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '')
    {
        return $this->baseLulusQuery($programID, $prodiID, $tahunMasuk, $keyword)
            ->count('mahasiswa.ID');
    }

    public function get_data_lulus($limit = null, $offset = null, $programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '')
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

    public function getPenandatangan()
    {
        return [
            'ketua' => DB::table('karyawan')->where('Jabatan1', 1)->first(),
            'wakilKetua' => DB::table('karyawan')->where('Jabatan1', 2)->first(),
        ];
    }

    public function updateMahasiswaIjazah($mhswID, array $data)
    {
        return DB::table('mahasiswa')->where('ID', $mhswID)->update($data);
    }

    public function buildCetakData($mhswID, array $overrides = [])
    {
        $row = $this->getMahasiswaById($mhswID);

        if (!$row) {
            return null;
        }

        $identitas = $this->getIdentitas();
        $prodi = get_id($row->ProdiID, 'programstudi');
        $fakultas = $prodi ? get_id($prodi->FakultasID, 'fakultas') : null;
        $penandatangan = $this->getPenandatangan();

        return array_merge([
            'MhswID' => $row->ID,
            'NoIjazah' => $row->NoIjazahNasional,
            'NoSeriIjazah' => $row->NoSeriIjazah,
            'NoSK' => $row->NoSK,
            'TanggalLulus' => $row->TanggalLulus,
            'TanggalCetak' => '',
            'TahunID' => '',
            'NPM' => $row->NPM,
            'Nama' => ucwords($row->Nama),
            'ProdiID' => $row->ProdiID,
            'ProgramID' => $row->ProgramID,
            'JenjangID' => $row->JenjangID,
            'TempatLahir' => ucwords(strtolower((string) $row->TempatLahir)),
            'TanggalLahir' => $row->TanggalLahir,
            'TahunMasuk' => $row->TahunMasuk,
            'NoIdentitas' => $row->NoIdentitas,
            'TanggalMasuk' => $row->TanggalMasuk,
            'PEMBID' => $row->PembimbingID,
            'Tahun' => '',
            'NamaFakultas' => $fakultas->Nama ?? '',
            'NamaFakultasInggris' => $fakultas->NamaInggris ?? '',
            'idDekan' => $fakultas->Dekan ?? null,
            'Dekan' => !empty($fakultas?->Dekan) ? get_id($fakultas->Dekan, 'karyawan') : null,
            'prodi' => $prodi,
            'fakultas' => $fakultas,
            'query' => view_khs($row->ID),
            'ips' => view_ips($row->ID),
            'ipk' => view_ipk($row->ID),
            'semester' => get_semester_khs($row->ID),
            'identitas' => $identitas,
            'img' => $identitas->Gambar ?? '',
            'NoSKPT' => $identitas->NoSKPT ?? '',
            'TglSKPT' => $identitas->TglSKPT ?? '',
            'ketua' => $penandatangan['ketua'],
            'wakilKetua' => $penandatangan['wakilKetua'],
        ], $overrides);
    }

    public function buildBatchCetakData($prodiID = '', $tahunMasuk = '', $tanggalCetak = '')
    {
        $rows = $this->get_data_lulus(null, null, '', $prodiID, $tahunMasuk, '');
        $dataMahasiswa = [];

        foreach ($rows as $row) {
            $dataMahasiswa[$row->ID] = $this->buildCetakData($row->ID, [
                'TanggalCetak' => $tanggalCetak,
            ]);
        }

        return [
            'data_mahasiswa' => $dataMahasiswa,
            'identitas' => $this->getIdentitas(),
        ];
    }

    protected function baseLulusQuery($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '')
    {
        $userID = Session::get('UserID');
        $user = $userID ? DB::table('user')->where('ID', $userID)->first() : null;
        $arrProgram = !empty($user?->ProgramID) ? array_filter(array_map('trim', explode(',', $user->ProgramID))) : [];
        $arrProdi = !empty($user?->ProdiID) ? array_filter(array_map('trim', explode(',', $user->ProdiID))) : [];
        $levelKode = array_filter(array_map('trim', explode(',', (string) Session::get('LevelKode'))));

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
