<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SetPembimbingPklService
{
    public function getProdiOptions()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('TahunID', 'DESC')->get();
    }

    public function getPeriodeOptions($tahunID = '')
    {
        $periodeList = DB::table('periode_pkl')
            ->when($tahunID, function ($query) use ($tahunID) {
                $query->where('TahunID', $tahunID);
            })
            ->orderBy('NamaPeriode', 'ASC')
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

    public function getAngkatanOptions()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->groupBy('TahunMasuk')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();
    }

    public function getProgramOptions()
    {
        return DB::table('program')->orderBy('Nama', 'ASC')->get();
    }

    public function countAllDosen($prodiID = '', $keyword = '', $tahunID = '', $periodePKLID = '')
    {
        return $this->buildDosenQuery($prodiID, $keyword, $tahunID, $periodePKLID)->get()->count();
    }

    public function getDosenList($limit, $offset, $prodiID = '', $keyword = '', $tahunID = '', $periodePKLID = '')
    {
        return $this->buildDosenQuery($prodiID, $keyword, $tahunID, $periodePKLID)
            ->offset((int) $offset)
            ->limit((int) $limit)
            ->get();
    }

    public function getDosenById($id)
    {
        return DB::table('dosen')->where('ID', $id)->first();
    }

    public function getAllDosenOptions()
    {
        return DB::table('dosen')->orderBy('Nama', 'ASC')->get();
    }

    public function getAvailableMahasiswa($offset, $programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $periodePKLID = '')
    {
        $query = $this->buildAvailableMahasiswaQuery($programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID);
        $count = (clone $query)->get()->count();
        $limit = $count > 0 ? $count : 10;

        return [
            'rows' => $query->offset((int) $offset)->limit($limit)->get(),
            'count' => $count,
            'limit' => $limit,
        ];
    }

    public function getAssignedMahasiswa($offset, $pembimbingID = '', $keyword = '', $periodePKLID = '')
    {
        $query = $this->buildAssignedMahasiswaQuery($pembimbingID, $keyword, $periodePKLID);
        $count = (clone $query)->get()->count();
        $limit = $count > 0 ? $count : 10;

        return [
            'rows' => $query->offset((int) $offset)->limit($limit)->get(),
            'count' => $count,
            'limit' => $limit,
        ];
    }

    public function getStatusBimbinganList($pemid, $periodePKLID, $prodiID = '', $tahunMasuk = '')
    {
        return DB::table('mahasiswa_pkl as a')
            ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
            ->select('a.*', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.KelasID', 'b.TahunMasuk')
            ->where('a.PembimbingPKL', $pemid)
            ->where('a.PeriodePKLID', $periodePKLID)
            ->when($prodiID, function ($query) use ($prodiID) {
                $query->where('b.ProdiID', $prodiID);
            })
            ->when($tahunMasuk, function ($query) use ($tahunMasuk) {
                $query->where('b.TahunMasuk', $tahunMasuk);
            })
            ->groupBy('a.MhswID', 'a.ID', 'a.MhswIDKelompok', 'a.TahunID', 'a.PeriodePKLID', 'a.NamaIndustri', 'a.AlamatIndustri', 'a.PembimbingPKL', 'a.Approve', 'a.ProposalPKL', 'a.FileSurat', 'a.NIM', 'a.user_id', 'a.mhsw_yang_mengajukan', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.KelasID', 'b.TahunMasuk')
            ->orderBy('b.NPM', 'ASC')
            ->get();
    }

    public function assignPembimbing(array $ids, $pembimbingID)
    {
        foreach ($ids as $id) {
            $mahasiswaPkl = DB::table('mahasiswa_pkl')->where('ID', $id)->first();
            if (!$mahasiswaPkl) {
                continue;
            }

            DB::table('mahasiswa_pkl')
                ->where('PeriodePKLID', $mahasiswaPkl->PeriodePKLID)
                ->where('mhsw_yang_mengajukan', $mahasiswaPkl->mhsw_yang_mengajukan)
                ->update(['PembimbingPKL' => $pembimbingID]);
        }
    }

    public function clearPembimbing(array $ids)
    {
        foreach ($ids as $id) {
            $mahasiswaPkl = DB::table('mahasiswa_pkl')->where('ID', $id)->first();
            if (!$mahasiswaPkl) {
                continue;
            }

            DB::table('mahasiswa_pkl')
                ->where('PeriodePKLID', $mahasiswaPkl->PeriodePKLID)
                ->where('mhsw_yang_mengajukan', $mahasiswaPkl->mhsw_yang_mengajukan)
                ->update(['PembimbingPKL' => null]);
        }
    }

    protected function buildDosenQuery($prodiID = '', $keyword = '', $tahunID = '', $periodePKLID = '')
    {
        return DB::table('dosen as b')
            ->leftJoin('mahasiswa_pkl as a', function ($join) use ($tahunID, $periodePKLID) {
                $join->on('a.PembimbingPKL', '=', 'b.ID');
                if (!empty($tahunID)) {
                    $join->where('a.TahunID', '=', $tahunID);
                }
                if (!empty($periodePKLID)) {
                    $join->where('a.PeriodePKLID', '=', $periodePKLID);
                }
            })
            ->selectRaw('b.ID, b.NIDN, b.Nama, b.NIP, b.Title, b.Gelar, COUNT(a.ID) AS jumlah')
            ->when($this->getScopedProdiIds() && !$prodiID && !$this->isSpr(), function ($query) {
                $query->whereIn('b.ProdiID', $this->getScopedProdiIds());
            })
            ->when($prodiID, function ($query) use ($prodiID) {
                $query->where('b.ProdiID', $prodiID);
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('b.Nama', 'like', '%' . addslashes($keyword) . '%')
                        ->orWhere('b.NIDN', 'like', '%' . addslashes($keyword) . '%');
                });
            })
            ->groupBy('b.ID', 'b.NIDN', 'b.Nama', 'b.NIP', 'b.Title', 'b.Gelar')
            ->orderBy('b.Nama', 'ASC');
    }

    protected function buildAvailableMahasiswaQuery($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $periodePKLID = '')
    {
        return DB::table('mahasiswa_pkl')
            ->join('mahasiswa', function ($join) use ($periodePKLID) {
                $join->on('mahasiswa_pkl.MhswID', '=', 'mahasiswa.ID');
                if (!empty($periodePKLID)) {
                    $join->where('mahasiswa_pkl.PeriodePKLID', '=', $periodePKLID);
                }
            })
            ->leftJoin('dosen', 'dosen.ID', '=', 'mahasiswa_pkl.PembimbingPKL')
            ->selectRaw('mahasiswa_pkl.*, count(*) as jumlah')
            ->whereNull('dosen.ID')
            ->when($programID, function ($query) use ($programID) {
                $query->where('mahasiswa.ProgramID', $programID);
            })
            ->when($prodiID, function ($query) use ($prodiID) {
                $query->where('mahasiswa.ProdiID', $prodiID);
            })
            ->when($tahunMasuk, function ($query) use ($tahunMasuk) {
                $query->where('mahasiswa.TahunMasuk', $tahunMasuk);
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('mahasiswa_pkl.NamaIndustri', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%');
                });
            })
            ->groupBy('mahasiswa_pkl.mhsw_yang_mengajukan')
            ->orderBy('mahasiswa.NPM', 'ASC');
    }

    protected function buildAssignedMahasiswaQuery($pembimbingID = '', $keyword = '', $periodePKLID = '')
    {
        return DB::table('mahasiswa_pkl')
            ->join('mahasiswa', function ($join) use ($periodePKLID) {
                $join->on('mahasiswa_pkl.MhswID', '=', 'mahasiswa.ID');
                if (!empty($periodePKLID)) {
                    $join->where('mahasiswa_pkl.PeriodePKLID', '=', $periodePKLID);
                }
            })
            ->join('dosen', 'dosen.ID', '=', 'mahasiswa_pkl.PembimbingPKL')
            ->selectRaw('mahasiswa_pkl.*, count(*) as jumlah')
            ->when($pembimbingID, function ($query) use ($pembimbingID) {
                $query->where('dosen.ID', $pembimbingID);
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('mahasiswa_pkl.NamaIndustri', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%');
                });
            })
            ->groupBy('mahasiswa_pkl.mhsw_yang_mengajukan')
            ->orderBy('mahasiswa.NPM', 'ASC');
    }

    protected function getScopedProdiIds()
    {
        $entityID = Session::get('EntityID');
        $kar = $entityID ? get_id($entityID, 'karyawan') : null;
        if (!$kar || empty($kar->ProdiID)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $kar->ProdiID))));
    }

    protected function isSpr()
    {
        $levelKode = Session::get('LevelKode', '');
        return in_array('SPR', array_filter(array_map('trim', explode(',', (string) $levelKode))), true);
    }
}