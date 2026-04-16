<?php

namespace App\Services;

use App\Models\Pembimbing;
use App\Models\SetPembimbing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PembimbingService
{
    /**
     * Migrasi dari: m_pembimbing::get_data()
     * Function for get data dan pagination
     */
    public function get_data($limit, $offset, $ProdiID = '', $keyword = '', $approval = '')
    {
        $user = DB::table('user')->where('ID', Session::get('UserID'))->first();

        $arrProdi = null;
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('pembimbing as a')
            ->select(
                'a.*',
                'b.Nama as nama_dosen',
                'b.NIP as nip_dosen',
                'b.NIDN as nidn_dosen',
                DB::raw('count(c.ID) as jumlah')
            )
            ->join('dosen as b', 'a.PembimbingID', '=', 'b.ID')
            ->leftJoin('setpembimbing as c', 'c.PembimbingID', '=', 'a.ID');

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        } else {
            $levelKode = explode(',', Session::get('LevelKode') ?? '');
            if (!in_array('SPR', $levelKode) && $arrProdi) {
                $query->where(function ($q) use ($arrProdi) {
                    $q->whereIn('b.ProdiID', $arrProdi)
                      ->orWhereNull('b.ProdiID')
                      ->orWhere('b.ProdiID', '')
                      ->orWhere('b.ProdiID', 0)
                      ->orWhere('b.ProdiID', '0');
                });
            }
        }

        if ($approval !== "" && $approval !== null) {
            $query->where('a.approval', $approval);
        }

        if ($keyword) {
            $query->where('b.Nama', 'LIKE', "%{$keyword}%");
        }

        $query->groupBy('a.ID')
              ->orderBy('b.Nama');

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query->get();
    }

    /**
     * Migrasi dari: m_pembimbing::get_jum_mhsw()
     */
    public function get_jum_mhsw($PembimbingID)
    {
        return DB::selectOne("SELECT COUNT(ID) as jum FROM setpembimbing WHERE PembimbingID = ?", [$PembimbingID]);
    }

    /**
     * Migrasi dari: m_pembimbing::count_all()
     * Function for count all total row data
     */
    public function count_all($ProdiID = '', $keyword = '', $approval = '')
    {
        $user = DB::table('user')->where('ID', Session::get('UserID'))->first();

        $arrProdi = null;
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('pembimbing as a')
            ->select('a.ID')
            ->join('dosen as b', 'a.PembimbingID', '=', 'b.ID')
            ->leftJoin('setpembimbing as c', 'c.PembimbingID', '=', 'a.ID');

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        } else {
            $levelKode = explode(',', Session::get('LevelKode') ?? '');
            if (!in_array('SPR', $levelKode) && $arrProdi) {
                $query->where(function ($q) use ($arrProdi) {
                    $q->whereIn('b.ProdiID', $arrProdi)
                      ->orWhereNull('b.ProdiID')
                      ->orWhere('b.ProdiID', '')
                      ->orWhere('b.ProdiID', 0)
                      ->orWhere('b.ProdiID', '0');
                });
            }
        }

        if ($approval !== "" && $approval !== null) {
            $query->where('a.approval', $approval);
        }

        if ($keyword) {
            $query->where('b.Nama', 'LIKE', "%{$keyword}%");
        }

        $query->groupBy('a.ID')
              ->orderBy('b.Nama');

        return $query->get()->count();
    }

    /**
     * Migrasi dari: m_pembimbing::get_data_rekap()
     * Function for get data dan pagination (rekap)
     */
    public function get_data_rekap($limit, $offset, $ProdiID = '', $keyword = '')
    {
        $user = DB::table('user')->where('ID', Session::get('UserID'))->first();

        $arrProdi = null;
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('pembimbing as a')
            ->select(
                'a.*',
                'b.Nama as nama_dosen',
                'b.NIP as nip_dosen',
                'b.NIDN as nidn_dosen'
            )
            ->join('dosen as b', 'a.PembimbingID', '=', 'b.ID');

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        } else {
            $levelKode = explode(',', Session::get('LevelKode') ?? '');
            if (!in_array('SPR', $levelKode) && $arrProdi) {
                $query->where(function ($q) use ($arrProdi) {
                    $q->whereIn('b.ProdiID', $arrProdi)
                      ->orWhereNull('b.ProdiID')
                      ->orWhere('b.ProdiID', '')
                      ->orWhere('b.ProdiID', 0)
                      ->orWhere('b.ProdiID', '0');
                });
            }
        }

        if ($keyword) {
            $query->where('b.Nama', 'LIKE', "%{$keyword}%");
        }

        $query->groupBy('a.ID')
              ->orderBy('b.Nama');

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        return $query->get();
    }

    /**
     * Migrasi dari: m_pembimbing::count_all_rekap()
     * Function for count all total row data (rekap)
     */
    public function count_all_rekap($ProdiID = '', $keyword = '')
    {
        $user = DB::table('user')->where('ID', Session::get('UserID'))->first();

        $arrProdi = null;
        if ($user && $user->ProdiID) {
            $arrProdi = explode(",", $user->ProdiID);
        }

        $query = DB::table('pembimbing as a')
            ->select('a.ID')
            ->join('dosen as b', 'a.PembimbingID', '=', 'b.ID');

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        } else {
            $levelKode = explode(',', Session::get('LevelKode') ?? '');
            if (!in_array('SPR', $levelKode) && $arrProdi) {
                $query->where(function ($q) use ($arrProdi) {
                    $q->whereIn('b.ProdiID', $arrProdi)
                      ->orWhereNull('b.ProdiID')
                      ->orWhere('b.ProdiID', '')
                      ->orWhere('b.ProdiID', 0)
                      ->orWhere('b.ProdiID', '0');
                });
            }
        }

        if ($keyword) {
            $query->where('b.Nama', 'LIKE', "%{$keyword}%");
        }

        $query->groupBy('a.ID')
              ->orderBy('b.Nama');

        return $query->get()->count();
    }

    /**
     * Migrasi dari: m_pembimbing::get_id()
     * Function for get data with id
     */
    public function get_id($id)
    {
        return Pembimbing::where('ID', $id)->first();
    }

    /**
     * Migrasi dari: m_pembimbing::add()
     * Function for add data
     */
    public function add($data)
    {
        return DB::table('pembimbing')->insert($data);
    }

    /**
     * Migrasi dari: m_pembimbing::edit()
     * Function for edit data
     */
    public function edit($id, $data)
    {
        return DB::table('pembimbing')->where('ID', $id)->update($data);
    }

    /**
     * Migrasi dari: m_pembimbing::delete()
     * Function for delete/remove data
     */
    public function delete($id)
    {
        return DB::table('pembimbing')->where('ID', $id)->delete();
    }

    /**
     * Migrasi dari: m_pembimbing::get_dosen()
     */
    public function get_dosen($ID = '')
    {
        $query = DB::table('dosen')
            ->whereRaw("ID NOT IN(SELECT PembimbingID FROM pembimbing WHERE PembimbingID IS NOT NULL)");

        if ($ID) {
            $query->orWhere('ID', $ID);
        }

        return $query->get();
    }

    /**
     * Migrasi dari: m_setpembimbing::add()
     * Function for add data setpembimbing
     */
    public function add_setpembimbing($data)
    {
        return DB::table('setpembimbing')->insert($data);
    }

    /**
     * Migrasi dari: c_setpembimbing::delete()
     */
    public function delete_setpembimbing_multiple($PembimbingID, $checkid = [])
    {
        if (empty($PembimbingID) || empty($checkid) || !is_array($checkid)) {
            return 0;
        }

        return DB::table('setpembimbing')
            ->where('PembimbingID', $PembimbingID)
            ->whereIn('MhswID', $checkid)
            ->delete();
    }

    /**
     * Migrasi dari: c_pembimbing::search_statusbimbingan() — query logic
     */
    public function get_statusbimbingan($dos, $ProdiID = '', $KelasID = '', $TahunMasuk = '')
    {
        $query = DB::table('setpembimbing as a')
            ->select('a.*', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.KelasID', 'b.TahunMasuk')
            ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
            ->whereNotIn('b.StatusMhswID', ['1', '4', '6', '7'])
            ->where('a.DosenID', $dos)
            ->where('b.jenis_mhsw', 'mhsw');

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        }

        if ($KelasID) {
            $query->where('b.KelasID', $KelasID);
        }

        if ($TahunMasuk) {
            $query->where('b.TahunMasuk', $TahunMasuk);
        }

        $query->groupBy('a.MhswID')
              ->orderBy('a.NPM');

        return $query->get();
    }

    /**
     * Migrasi dari: c_pembimbing::pdf22() / excel22() — query logic
     */
    public function get_bimbingan_data($dos, $ProdiID = '', $KelasID = '', $TahunMasuk = '', $includeJenisMhsw = false)
    {
        $query = DB::table('setpembimbing as a')
            ->select('a.*', 'b.Nama', 'b.NPM', 'b.ProdiID', 'b.ID as MhswIDN')
            ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
            ->whereNotIn('b.StatusMhswID', ['1', '4', '6', '7'])
            ->where('a.DosenID', $dos);

        if ($ProdiID) {
            $query->where('b.ProdiID', $ProdiID);
        }

        if ($KelasID && $KelasID != 'undefined' && $KelasID != '' && $KelasID != 'null') {
            $query->where('b.KelasID', $KelasID);
        }

        if ($TahunMasuk) {
            $query->where('b.TahunMasuk', $TahunMasuk);
        }

        if ($includeJenisMhsw) {
            $query->where('b.jenis_mhsw', 'mhsw');
        }

        $query->groupBy('a.MhswID')
              ->orderBy('a.NPM');

        return $query->get();
    }

    /**
     * Migrasi dari: c_pembimbing::paging() — query logic
     */
    public function get_mahasiswa_belum_set($keyword = '', $ProdiID = '', $ProgramID = '', $TahunMasuk = '', $offset = 0, $limit = 10)
    {
        $query = DB::table('mahasiswa')
            ->whereRaw("ID NOT IN(SELECT MhswID FROM setpembimbing)")
            ->whereIn('StatusMhswID', [3, 2])
            ->where('jenis_mhsw', 'mhsw');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'LIKE', "%{$keyword}%")
                  ->orWhere('NPM', 'LIKE', "%{$keyword}%");
            });
        }

        if ($ProdiID) {
            $query->where('ProdiID', $ProdiID);
        }

        if ($ProgramID) {
            $query->where('ProgramID', $ProgramID);
        }

        if ($TahunMasuk) {
            $query->where('TahunMasuk', $TahunMasuk);
        }

        $query->orderBy('NPM', 'ASC');

        $jml = $query->count();

        // CI3: $limit = $jml (override limit dengan total)
        $limit = $jml;

        $results = $query->skip($offset)->take($limit > 0 ? $limit : 1)->get();

        return [
            'jml' => $jml,
            'query' => $results,
        ];
    }

    /**
     * Migrasi dari: c_pembimbing::paging() — count
     */
    public function count_mahasiswa_belum_set($keyword = '', $ProdiID = '', $ProgramID = '', $TahunMasuk = '')
    {
        $query = DB::table('mahasiswa')
            ->whereRaw("ID NOT IN(SELECT MhswID FROM setpembimbing)")
            ->whereIn('StatusMhswID', [3, 2])
            ->where('jenis_mhsw', 'mhsw');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'LIKE', "%{$keyword}%")
                  ->orWhere('NPM', 'LIKE', "%{$keyword}%");
            });
        }

        if ($ProdiID) {
            $query->where('ProdiID', $ProdiID);
        }

        if ($ProgramID) {
            $query->where('ProgramID', $ProgramID);
        }

        if ($TahunMasuk) {
            $query->where('TahunMasuk', $TahunMasuk);
        }

        return $query->count();
    }

    /**
     * Migrasi dari: c_pembimbing::paging2() — query logic
     */
    public function get_mahasiswa_sudah_set($PembimbingID, $keyword = '', $offset = 0, $limit = 10)
    {
        $query = DB::table('mahasiswa')
            ->whereRaw("ID IN (SELECT MhswID FROM setpembimbing WHERE PembimbingID = ?)", [$PembimbingID])
            ->whereNotIn('StatusMhswID', ['1', '4', '6', '7'])
            ->where('jenis_mhsw', 'mhsw');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'LIKE', "%{$keyword}%")
                  ->orWhere('NPM', 'LIKE', "%{$keyword}%");
            });
        }

        $query->orderBy('NPM', 'ASC');

        $jml = $query->count();

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        $results = $query->get();

        return [
            'jml' => $jml,
            'query' => $results,
        ];
    }

    /**
     * Migrasi dari: c_pembimbing::changedosenpembimbing() — query logic
     */
    public function get_dosen_by_type($PembimbingType, $ID = '')
    {
        $pembimbingIDs = DB::table('pembimbing')
            ->where('PembimbingType', $PembimbingType)
            ->pluck('PembimbingID')
            ->toArray();

        $query = DB::table('dosen');

        if (!empty($pembimbingIDs)) {
            $query->whereNotIn('ID', $pembimbingIDs);
        }

        return $query->get();
    }

    /**
     * Migrasi dari: c_pembimbing::changeApproval() — query logic
     */
    public function changeApproval($ID, $Status)
    {
        return DB::table('pembimbing')->where('ID', $ID)->update(['approval' => $Status]);
    }

    /**
     * Migrasi dari: c_pembimbing::tools_update_tahun_berlaku() — query logic
     */
    public function tools_update_tahun_berlaku()
    {
        $query = DB::table('setpembimbing')
            ->whereNull('TahunIDMulaiBerlaku')
            ->get();

        foreach ($query as $row) {
            $mhsw = get_id($row->MhswID, 'mahasiswa');
            if ($mhsw) {
                $kode_tahun = $mhsw->TahunMasuk . $mhsw->SemesterMasuk;
                $tahun = DB::table('tahun')->where('TahunID', $kode_tahun)->first();

                if ($tahun) {
                    DB::table('setpembimbing')
                        ->where('ID', $row->ID)
                        ->update(['TahunIDMulaiBerlaku' => $tahun->ID]);
                }
            }
        }

        return "finish";
    }

    /**
     * Migrasi dari: c_pembimbing::save() — business logic
     */
    public function save($save, $inputData)
    {
        $PembimbingID = $inputData['PembimbingID'] ?? '';
        $ID = $inputData['ID'] ?? null;

        $input = [];
        $input['PembimbingID'] = $PembimbingID;
        $input['Nama'] = get_field($PembimbingID, 'dosen', 'Nama');

        if ($save == 1) {
            $this->add($input);
            log_akses('Tambah', 'Menambah Data Pembimbing Dengan NIP ' . get_field($PembimbingID, 'pembimbing', 'PembimbingID'));
        }

        if ($save == 2) {
            $note = $inputData['note'] ?? '';
            log_akses('Ubah', $note);
            $this->edit($ID, $input);
        }

        if ($save == 3) {
            $checkID1 = $inputData['checkID1'] ?? [];
            $DosenID = get_field($PembimbingID, 'pembimbing', 'PembimbingID');
            $tahunaktif = DB::table('tahun')->where('ProsesBuka', 1)->first();
            $tahunaktifID = $tahunaktif ? $tahunaktif->ID : '';

            $input2 = [];
            $input2['PembimbingID'] = $PembimbingID;
            $input2['DosenID'] = $DosenID;

            foreach ($checkID1 as $mhs) {
                $input2['MhswID'] = $mhs;
                $input2['TahunIDMulaiBerlaku'] = $tahunaktifID;
                $input2['NPM'] = get_field($mhs, 'mahasiswa', 'NPM');
                $this->add_setpembimbing($input2);
            }
        }
    }

    /**
     * Migrasi dari: c_pembimbing::delete() — business logic
     */
    public function delete_multiple($checkid)
    {
        if (is_array($checkid)) {
            for ($x = 0; $x < count($checkid); $x++) {
                log_akses('Hapus', 'Menghapus Data Pembimbing Dengan NIP ' . get_field($checkid[$x], 'dosen', 'NIP'));
                $this->delete($checkid[$x]);
            }
        }
    }
}
