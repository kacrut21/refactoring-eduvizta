<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SetPembimbingSkripsiService
{
    public function getProdiOptions()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('TahunID', 'DESC')->get();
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

    public function countAllDosen($prodiID = '', $keyword = '', $tahunID = '')
    {
        return $this->buildDosenQuery($prodiID, $keyword, $tahunID)->get()->count();
    }

    public function getDosenList($limit, $offset, $prodiID = '', $keyword = '', $tahunID = '')
    {
        return $this->buildDosenQuery($prodiID, $keyword, $tahunID)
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

    public function getAvailableMahasiswa($offset, $programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $tahunID = '')
    {
        $query = $this->buildAvailableMahasiswaQuery($programID, $prodiID, $tahunMasuk, $keyword, $tahunID);
        $count = (clone $query)->get()->count();
        $limit = $count > 0 ? $count : 10;

        return [
            'rows' => $query->offset((int) $offset)->limit($limit)->get(),
            'count' => $count,
            'limit' => $limit,
        ];
    }

    public function getAssignedMahasiswa($offset, $pembimbingID = '', $keyword = '', $tahunID = '')
    {
        $query = $this->buildAssignedMahasiswaQuery($pembimbingID, $keyword, $tahunID);
        $count = (clone $query)->get()->count();
        $limit = $count > 0 ? $count : 10;

        return [
            'rows' => $query->offset((int) $offset)->limit($limit)->get(),
            'count' => $count,
            'limit' => $limit,
        ];
    }

    public function getStatusBimbinganList($pemid, $tahunID, $prodiID = '', $tahunMasuk = '')
    {
        return DB::table('skripsi as a')
            ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
            ->select('a.*', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.JenjangID', 'b.TahunMasuk')
            ->where('a.PembimbingSkripsi', $pemid)
            ->where('a.TahunID', $tahunID)
            ->when($prodiID, function ($query) use ($prodiID) {
                $query->where('b.ProdiID', $prodiID);
            })
            ->when($tahunMasuk, function ($query) use ($tahunMasuk) {
                $query->where('b.TahunMasuk', $tahunMasuk);
            })
            ->groupBy('a.MhswID', 'a.ID', 'a.TahunID', 'a.PembimbingSkripsi', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.JenjangID', 'b.TahunMasuk') // strict grouping fallback
            ->orderBy('b.NPM', 'ASC')
            ->get();
    }

    public function assignPembimbing(array $ids, $pembimbingID)
    {
        $userID = Session::get('UserID');
        
        foreach ($ids as $id_mhsw_skripsi) {
            $exp = explode("_", $id_mhsw_skripsi);
            $KRSID = $exp[0];
            $rowID = $exp[1] ?? '';

            $skripsi = DB::table('skripsi')->where('ID', $rowID)->first();

            if ($skripsi) {
                DB::table('skripsi')->where('ID', $skripsi->ID)->update([
                    'PembimbingSkripsi' => $pembimbingID
                ]);
            } else {
                $krs = DB::table('rencanastudi')->where('ID', $KRSID)->first();
                if ($krs) {
                    $mahasiswa = DB::table('mahasiswa')->where('ID', $krs->MhswID)->first();

                    if ($mahasiswa) {
                        DB::table('skripsi')->insert([
                            'KRSID' => $krs->ID,
                            'TahunID' => $krs->TahunID,
                            'MhswID' => $mahasiswa->ID,
                            'NIM' => $mahasiswa->NPM,
                            'ProdiID' => $mahasiswa->ProdiID,
                            'JenjangID' => $mahasiswa->JenjangID,
                            'ProgramID' => $mahasiswa->ProgramID,
                            'TahunMasuk' => $mahasiswa->TahunMasuk,
                            'PembimbingSkripsi' => $pembimbingID,
                            'NamaLengkap' => $mahasiswa->Nama,
                            'HP' => $mahasiswa->HP,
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

        foreach ($ids as $id_mhsw_skripsi) {
            $exp = explode("_", $id_mhsw_skripsi);
            $rowID = $exp[1] ?? '';

            $skripsi = DB::table('skripsi')->where('ID', $rowID)->first();
            if ($skripsi) {
                DB::table('skripsi')->where('ID', $skripsi->ID)->update([
                    'PembimbingSkripsi' => null,
                    'LastUpdateUserID' => $userID
                ]);
            }
        }
    }

    protected function buildDosenQuery($prodiID = '', $keyword = '', $tahunID = '')
    {
        return DB::table('dosen as b')
            ->leftJoin('skripsi as a', function ($join) use ($tahunID) {
                $join->on(DB::raw('FIND_IN_SET(b.ID, a.PembimbingSkripsi)'), '>', DB::raw('0'))
                     ->where('a.TahunID', '=', $tahunID);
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

    protected function buildAvailableMahasiswaQuery($programID = '', $prodiID = '', $tahunMasuk = '', $keyword = '', $tahunID = '')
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
            ->leftJoin('skripsi', function ($join) use ($tahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $tahunID);
            })
            ->leftJoin('dosen', 'dosen.ID', '=', 'skripsi.PembimbingSkripsi')
            ->whereNull('dosen.ID')
            ->selectRaw('skripsi.*, rencanastudi.ID as ID_krs, mahasiswa.NPM, mahasiswa.Nama, mahasiswa.TahunMasuk, mahasiswa.ProdiID, mahasiswa.ProgramID, mahasiswa.JenjangID, mahasiswa.ID as MahasiswaID')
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
                    $builder->where('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%');
                });
            })
            ->groupBy('mahasiswa.ID', 'skripsi.ID', 'rencanastudi.ID')
            ->orderBy('mahasiswa.NPM', 'ASC');
    }

    protected function buildAssignedMahasiswaQuery($pembimbingID = '', $keyword = '', $tahunID = '')
    {
        $JenisMKID = 4;

        return DB::table('mahasiswa')
            ->join('skripsi', function ($join) use ($tahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $tahunID);
            })
            ->join('rencanastudi', function ($join) use ($tahunID) {
                $join->on('rencanastudi.MhswID', '=', 'mahasiswa.ID')
                    ->where('rencanastudi.TahunID', '=', $tahunID);
            })
            ->join('detailkurikulum', function ($join) use ($JenisMKID) {
                $join->on('detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
                    ->where('detailkurikulum.JenisMKID', '=', $JenisMKID);
            })
            ->join('dosen', 'dosen.ID', '=', 'skripsi.PembimbingSkripsi')
            ->where('dosen.ID', $pembimbingID)
            ->selectRaw('skripsi.*, rencanastudi.ID as ID_krs, mahasiswa.NPM, mahasiswa.Nama, mahasiswa.TahunMasuk, mahasiswa.ProdiID, mahasiswa.ProgramID, mahasiswa.JenjangID, mahasiswa.ID as MahasiswaID')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('mahasiswa.Nama', 'like', '%' . $keyword . '%')
                        ->orWhere('mahasiswa.NPM', 'like', '%' . $keyword . '%');
                });
            })
            ->groupBy('skripsi.ID', 'mahasiswa.ID', 'rencanastudi.ID')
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
