<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SetDosenKbkService
{
    public function getProdiOptions()
    {
        return DB::table('programstudi')->get();
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('TahunID', 'DESC')->get();
    }

    public function get_data($limit, $offset, $ProdiID = '', $keyword = '', $TahunID = '')
    {
        $query = $this->buildBaseQuery($ProdiID, $keyword, $TahunID);

        $query->orderBy('b.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int)$limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int)$offset);
            }
        }

        return $query->get();
    }

    public function count_all($ProdiID = '', $keyword = '', $TahunID = '')
    {
        return $this->buildBaseQuery($ProdiID, $keyword, $TahunID)->count(DB::raw('DISTINCT b.ID'));
    }

    protected function buildBaseQuery($ProdiID, $keyword, $TahunID)
    {
        $kar = get_id(Session::get('EntityID'), 'karyawan');
        $arrProdi = $kar && $kar->ProdiID ? explode(',', $kar->ProdiID) : [];

        $query = DB::table('karyawan as b')
            ->join('user', function ($join) {
            $join->on('user.EntityID', '=', 'b.ID')
                ->where('user.TabelUserID', '=', 1);
        })
            ->join('leveluser', function ($join) {
            $join->on('user.ID', '=', 'leveluser.UserID')
                ->where('leveluser.LevelID', '=', 19);
        })
            ->leftJoin('skripsi as a', function ($join) use ($TahunID) {
            $join->on('a.DosenKBK', '=', 'b.ID')
                ->where('a.TahunID', '=', $TahunID);
        })
            ->select(
            'b.ID',
            DB::raw("'' as NIDN"),
            'b.Nama',
            'b.NIP',
            'b.Title',
            'b.Gelar',
            DB::raw('COUNT(a.ID) as jumlah')
        )
            ->groupBy('b.ID');

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        }
        else {
            $levelKode = explode(',', (string)Session::get('LevelKode'));
            if (!in_array('SPR', $levelKode)) {
                $query->whereIn('b.ProdiID', $arrProdi);
            }
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('b.Nama', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('b.NIP', 'LIKE', '%' . $keyword . '%');
            });
        }

        return $query;
    }

    public function search_statusbimbingan($dos, $TahunID, $ProdiID = '', $TahunMasuk = '')
    {
        $query = DB::table('skripsi as a')
            ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
            ->select('a.*', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.JenjangID', 'b.TahunMasuk')
            ->where('a.DosenKBK', $dos)
            ->where('a.TahunID', $TahunID);

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        }
        if ($TahunMasuk) {
            $query->where('b.TahunMasuk', $TahunMasuk);
        }

        return $query->groupBy('a.MhswID')->orderBy('b.NPM', 'ASC')->get();
    }

    public function paging_mahasiswa($limit, $offset, $keyword, $ProdiID, $ProgramID, $TahunMasuk, $TahunID, $tipe, $PembimbingID = '')
    {
        $JenisMKID = 4;

        $query = DB::table('mahasiswa')
            ->join('rencanastudi', function ($join) use ($TahunID) {
            $join->on('rencanastudi.MhswID', '=', 'mahasiswa.ID')
                ->where('rencanastudi.TahunID', '=', $TahunID);
        })
            ->join('detailkurikulum', function ($join) use ($JenisMKID) {
            $join->on('detailkurikulum.ID', '=', 'rencanastudi.DetailKurikulumID')
                ->where('detailkurikulum.JenisMKID', '=', $JenisMKID);
        });

        if ($tipe == '1') {
            $query->leftJoin('skripsi', function ($join) use ($TahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $TahunID);
            })
                ->leftJoin('dosen', 'dosen.ID', '=', 'skripsi.DosenKBK')
                ->whereNull('dosen.ID');
        }
        else {
            $query->join('skripsi', function ($join) use ($TahunID) {
                $join->on('skripsi.MhswID', '=', 'mahasiswa.ID')
                    ->where('skripsi.TahunID', '=', $TahunID);
            })
                ->join('dosen', 'dosen.ID', '=', 'skripsi.DosenKBK')
                ->where('dosen.ID', $PembimbingID);
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('mahasiswa.Nama', 'LIKE', "%$keyword%")
                    ->orWhere('mahasiswa.NPM', 'LIKE', "%$keyword%");
            });
        }
        if ($ProdiID) {
            $query->where('mahasiswa.ProdiID', $ProdiID);
        }
        if ($ProgramID) {
            $query->where('mahasiswa.ProgramID', $ProgramID);
        }
        if ($TahunMasuk) {
            $query->where('mahasiswa.TahunMasuk', $TahunMasuk);
        }

        $query->select(
            'skripsi.ID as ID',
            'skripsi.TahunID',
            'skripsi.MhswID',
            'skripsi.NIM',
            'skripsi.DosenKBK',
            'rencanastudi.ID as ID_krs',
            'mahasiswa.NPM',
            'mahasiswa.Nama',
            'mahasiswa.TahunMasuk',
            'mahasiswa.ProdiID',
            'mahasiswa.ProgramID',
            'mahasiswa.JenjangID'
        )
            ->groupBy('skripsi.ID', 'mahasiswa.ID', 'rencanastudi.ID')
            ->orderBy('mahasiswa.NPM', 'ASC');

        $countQuery = DB::table(DB::raw("({$query->toSql()}) as sub"))
            ->mergeBindings($query);
        $jml = $countQuery->count();

        if ($limit !== null && $limit !== '') {
            $query->take((int)$limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int)$offset);
            }
        }

        return ['jml' => $jml, 'data' => $query->get()];
    }

    public function save_bulk($DosenKBK, $checkID1)
    {
        foreach ($checkID1 as $id_mhsw_proposal) {
            $exp = explode("_", $id_mhsw_proposal);
            $KRSID = $exp[0];
            $rowID = $exp[1] ?? '';

            $skripsi = DB::table('skripsi')->where('ID', $rowID)->first();

            if ($skripsi) {
                DB::table('skripsi')->where('ID', $skripsi->ID)->update([
                    'DosenKBK' => $DosenKBK
                ]);
            }
            else {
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
                            'DosenKBK' => $DosenKBK,
                            'NamaLengkap' => $mahasiswa->Nama,
                            'HP' => $mahasiswa->HP,
                            'user_id' => Session::get('UserID'),
                            'LastUpdateUserID' => Session::get('UserID')
                        ]);
                    }
                }
            }
        }
    }

    public function delete_bulk($checkID2)
    {
        foreach ($checkID2 as $id_mhsw_proposal) {
            $exp = explode("_", $id_mhsw_proposal);
            $rowID = $exp[1] ?? '';

            $skripsi = DB::table('skripsi')->where('ID', $rowID)->first();
            if ($skripsi) {
                DB::table('skripsi')->where('ID', $skripsi->ID)->update([
                    'DosenKBK' => null,
                    'LastUpdateUserID' => Session::get('UserID')
                ]);
            }
        }
    }
}
