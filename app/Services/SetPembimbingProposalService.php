<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SetPembimbingProposalService
{
    /**
     * Get accessible Prodi array based on User Level and Karyawan entity
     */
    protected function getAccessibleProdi()
    {
        $entityID = Session::get('EntityID');
        $levelKode = Session::get('LevelKode', '');
        $karyawan = DB::table('karyawan')->where('ID', $entityID)->first();

        $arrProdi = [];
        if ($karyawan && $karyawan->ProdiID) {
            $arrProdi = explode(',', $karyawan->ProdiID);
        }

        $levelArray = explode(',', $levelKode);
        $isSuperAdmin = in_array('SPR', $levelArray);

        return [
            'isSuperAdmin' => $isSuperAdmin,
            'arrProdi' => $arrProdi
        ];
    }

    /**
     * Helper to build base query for Dosen Proposal with optional counts
     */
    protected function buildDosenQuery($prodiID = '', $keyword = '', $tahunID = '', $isCount = false)
    {
        $access = $this->getAccessibleProdi();

        $query = DB::table('dosen as b');

        if (!$isCount) {
            $query->selectRaw('b.ID, b.NIDN, b.Nama, b.NIP, b.Title, b.Gelar, COUNT(a.ID) AS jumlah');
        } else {
            $query->selectRaw('b.ID');
        }

        $query->leftJoin('skripsi as a', function ($join) use ($tahunID) {
            $join->on(DB::raw('FIND_IN_SET(b.ID, a.PembimbingProposal)'), '>', DB::raw('0'))
                 ->where('a.TahunID', '=', $tahunID);
        });

        // Filters
        if ($prodiID) {
            $query->where('b.ProdiID', $prodiID);
        } else {
            if (!$access['isSuperAdmin'] && !empty($access['arrProdi'])) {
                $query->whereIn('b.ProdiID', $access['arrProdi']);
            }
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('b.Nama', 'LIKE', '%' . addslashes($keyword) . '%')
                  ->orWhere('b.NIDN', 'LIKE', '%' . addslashes($keyword) . '%');
            });
        }

        $query->groupBy('b.ID');

        if (!$isCount) {
            $query->orderBy('b.Nama', 'ASC');
        }

        return $query;
    }

    public function getDosenListCount($prodiID = '', $keyword = '', $tahunID = '')
    {
        $query = $this->buildDosenQuery($prodiID, $keyword, $tahunID, true);
        return $query->get()->count();
    }

    public function getDosenList($limit = 100, $offset = 0, $prodiID = '', $keyword = '', $tahunID = '')
    {
        $query = $this->buildDosenQuery($prodiID, $keyword, $tahunID, false);
        
        if ($limit !== null && $limit !== '') {
            $query->limit($limit)->offset($offset);
        }

        return $query->get();
    }

    public function getDosenById($dosenID)
    {
        return DB::table('dosen')->where('ID', $dosenID)->first();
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

    public function getAllDosenOptions()
    {
        return DB::table('dosen')->orderBy('Nama', 'ASC')->get();
    }

    public function getProgramOptions()
    {
        return DB::table('program')->orderBy('ID', 'ASC')->get();
    }

    public function getProdiOptions()
    {
        return DB::table('programstudi')->orderBy('ID', 'ASC')->get();
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('ID', 'DESC')->get();
    }

    public function getMahasiswaBimbinganProposal($dosenID, $tahunID, $prodiID = '', $tahunMasuk = '')
    {
        $query = DB::table('skripsi as a')
            ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
            ->select('a.*', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.JenjangID', 'b.TahunMasuk')
            ->where('a.PembimbingProposal', $dosenID)
            ->where('a.TahunID', $tahunID);

        if ($prodiID) {
            $query->where('b.ProdiID', $prodiID);
        }

        if ($tahunMasuk) {
            $query->where('b.TahunMasuk', $tahunMasuk);
        }

        return $query->groupBy('a.MhswID')->orderBy('b.NPM', 'ASC')->get();
    }

    protected function buildAvailableMahasiswaQuery($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $tahunID = '')
    {
        $JenisMKID = 4; // Identical behavior back-ported from CI3 Setup
        
        return DB::table('mahasiswa')
            ->join('rencanastudi', function ($join) use ($tahunID) {
                $join->on('rencanastudi.MhswID', '=', 'mahasiswa.ID')
                    ->where('rencanastudi.TahunID', '=', $tahunID);
            })
            ->join('detailkurikulum', function ($join) use ($JenisMKID) {
                $join->on('detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
                    ->where('detailkurikulum.JenisMKID', '=', $JenisMKID);
            })
            ->leftJoin('skripsi', function ($join) use ($tahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $tahunID);
            })
            ->leftJoin('dosen', 'dosen.ID', '=', 'skripsi.PembimbingProposal')
            ->selectRaw('skripsi.*, rencanastudi.ID as ID_krs, mahasiswa.NPM, mahasiswa.Nama, mahasiswa.TahunMasuk, mahasiswa.ProdiID, mahasiswa.ProgramID, mahasiswa.JenjangID, mahasiswa.ID as MahasiswaID')
            ->whereNull('dosen.ID')
            ->when($prodiID, function ($q) use ($prodiID) {
                return $q->where('mahasiswa.ProdiID', $prodiID);
            })
            ->when($programID, function ($q) use ($programID) {
                return $q->where('mahasiswa.ProgramID', $programID);
            })
            ->when($tahunMasuk, function ($q) use ($tahunMasuk) {
                return $q->where('mahasiswa.TahunMasuk', $tahunMasuk);
            })
            ->when($keyword, function ($q) use ($keyword) {
                return $q->where(function ($w) use ($keyword) {
                    $w->where('mahasiswa.Nama', 'LIKE', '%' . $keyword . '%')
                      ->orWhere('mahasiswa.NPM', 'LIKE', '%' . $keyword . '%');
                });
            })
            ->groupBy('mahasiswa.ID')
            ->orderBy('mahasiswa.NPM', 'ASC');
    }

    public function getAvailableMahasiswaCount($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $tahunID = '')
    {
        return $this->buildAvailableMahasiswaQuery($programID, $prodiID, $tahunMasuk, $keyword, $tahunID)
            ->get()->count();
    }

    public function getAvailableMahasiswa($offset = 0, $limit = 10, $programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $tahunID = '')
    {
        return $this->buildAvailableMahasiswaQuery($programID, $prodiID, $tahunMasuk, $keyword, $tahunID)
            ->offset($offset)->limit($limit)->get();
    }

    protected function buildAssignedMahasiswaQuery($pembimbingID = '', $keyword = '', $tahunID = '')
    {
        $JenisMKID = 4;
        
        return DB::table('mahasiswa')
            ->join('rencanastudi', function ($join) use ($tahunID) {
                $join->on('rencanastudi.MhswID', '=', 'mahasiswa.ID')
                    ->where('rencanastudi.TahunID', '=', $tahunID);
            })
            ->join('detailkurikulum', function ($join) use ($JenisMKID) {
                $join->on('detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
                    ->where('detailkurikulum.JenisMKID', '=', $JenisMKID);
            })
            ->join('skripsi', function ($join) use ($tahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $tahunID);
            })
            ->join('dosen', 'dosen.ID', '=', 'skripsi.PembimbingProposal')
            ->selectRaw('skripsi.*, rencanastudi.ID as ID_krs, mahasiswa.NPM, mahasiswa.Nama, mahasiswa.TahunMasuk, mahasiswa.ProdiID, mahasiswa.ProgramID, mahasiswa.JenjangID, mahasiswa.ID as MahasiswaID')
            ->where('dosen.ID', $pembimbingID)
            ->when($keyword, function ($q) use ($keyword) {
                return $q->where(function ($w) use ($keyword) {
                    $w->where('mahasiswa.Nama', 'LIKE', '%' . $keyword . '%')
                      ->orWhere('mahasiswa.NPM', 'LIKE', '%' . $keyword . '%');
                });
            })
            ->groupBy('skripsi.ID')
            ->orderBy('mahasiswa.NPM', 'ASC');
    }

    public function getAssignedMahasiswaCount($pembimbingID = '', $keyword = '', $tahunID = '')
    {
        return $this->buildAssignedMahasiswaQuery($pembimbingID, $keyword, $tahunID)
            ->get()->count();
    }

    public function getAssignedMahasiswa($offset = 0, $limit = 10, $pembimbingID = '', $keyword = '', $tahunID = '')
    {
        return $this->buildAssignedMahasiswaQuery($pembimbingID, $keyword, $tahunID)
            ->offset($offset)->limit($limit)->get();
    }

    public function assignPembimbing(array $ids, $pembimbingID)
    {
        $userID = Session::get('UserID');
        
        foreach ($ids as $id_mhsw_proposal) {
            $exp = explode("_", $id_mhsw_proposal);
            $KRSID = $exp[0];
            $rowID = $exp[1] ?? '';

            $skripsi = DB::table('skripsi')->where('ID', $rowID)->first();

            if ($skripsi) {
                DB::table('skripsi')->where('ID', $skripsi->ID)->update([
                    'PembimbingProposal' => $pembimbingID
                ]);
            } else {
                $krs = DB::table('rencanastudi')->where('ID', $KRSID)->first();
                if ($krs) {
                    $mahasiswa = DB::table('mahasiswa')->where('ID', $krs->MhswID)->first();
                    
                    if ($mahasiswa) {
                        DB::table('skripsi')->insert([
                            'KRSID' => $krs->ID ?? null,
                            'TahunID' => $krs->TahunID ?? null,
                            'MhswID' => $mahasiswa->ID,
                            'NIM' => $mahasiswa->NPM ?? null,
                            'ProdiID' => $mahasiswa->ProdiID ?? null,
                            'JenjangID' => $mahasiswa->JenjangID ?? null,
                            'ProgramID' => $mahasiswa->ProgramID ?? null,
                            'TahunMasuk' => $mahasiswa->TahunMasuk ?? null,
                            'PembimbingProposal' => $pembimbingID,
                            'NamaLengkap' => $mahasiswa->Nama ?? null,
                            'HP' => $mahasiswa->HP ?? null,
                            'user_id' => $userID,
                            'LastUpdateUserID' => $userID
                        ]);
                    }
                }
            }
        }
    }

    public function clearPembimbing(array $ids)
    {
        $userID = Session::get('UserID');

        foreach ($ids as $id_mhsw_proposal) {
            $exp = explode("_", $id_mhsw_proposal);
            $rowID = $exp[1] ?? '';

            $skripsi = DB::table('skripsi')->where('ID', $rowID)->first();
            if ($skripsi) {
                DB::table('skripsi')->where('ID', $skripsi->ID)->update([
                    'PembimbingProposal' => null,
                    'LastUpdateUserID' => $userID
                ]);
            }
        }
    }
}
