<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DosenService
{
    /**
     * Migrasi dari: m_dosen::tampil()
     * Menampilkan data dosen dengan filter dan pagination
     */
    public function get_data($limit, $offset, $prodi = '', $jabatan = '', $status = '', $cari = '', $status_aktif = '')
    {
        $user_id = Session::get('UserID');
        $user    = DB::table('user')->where('ID', $user_id)->first();

        $arrProdi = [];
        if ($user && $user->ProdiID) {
            $arrProdi = explode(',', $user->ProdiID);
        }

        $levelKode = explode(',', Session::get('LevelKode') ?? '');

        $query = DB::table('dosen')->select('dosen.*');

        if ($prodi) {
            $query->whereIn('dosen.ProdiID', explode(',', $prodi));
        } else {
            if (!in_array('SPR', $levelKode) && count($arrProdi) > 0) {
                $query->where(function ($q) use ($arrProdi) {
                    $q->whereIn('dosen.ProdiID', $arrProdi)
                      ->orWhereNull('dosen.ProdiID')
                      ->orWhere('dosen.ProdiID', '')
                      ->orWhere('dosen.ProdiID', 0)
                      ->orWhere('dosen.ProdiID', '0');
                });
            }
        }

        if ($jabatan) {
            $query->where('dosen.JabatanID', $jabatan);
        }

        // CI3: if($status && false) — intentionally disabled, preserved as comment
        // if ($status) $query->where('dosen.StatusPegawai', $status);

        if ($status_aktif) {
            $query->where('dosen.StatusAktif', $status_aktif);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('dosen.Nama', 'LIKE', "%{$cari}%")
                  ->orWhere('dosen.NIP', 'LIKE', "%{$cari}%");
            });
        }

        $query->orderBy('dosen.Nama', 'ASC')
              ->groupBy('dosen.ID');

        if ($limit !== null && $limit !== '') {
            $query->take($limit);
            if ($offset !== null && $offset !== '') {
                $query->skip($offset);
            }
        }

        $results = $query->get();

        foreach ($results as $row) {
            $row->Nama = stripslashes($row->Nama ?? '');
        }

        return $results;
    }

    /**
     * Migrasi dari: m_dosen::count_all()
     */
    public function count_all($prodi = '', $jabatan = '', $status = '', $cari = '', $status_aktif = '')
    {
        $user_id = Session::get('UserID');
        $user    = DB::table('user')->where('ID', $user_id)->first();

        $arrProdi = [];
        if ($user && $user->ProdiID) {
            $arrProdi = explode(',', $user->ProdiID);
        }

        $levelKode = explode(',', Session::get('LevelKode') ?? '');

        $query = DB::table('dosen')->select('dosen.*');

        if ($prodi) {
            $query->whereIn('dosen.ProdiID', explode(',', $prodi));
        } else {
            if (!in_array('SPR', $levelKode) && count($arrProdi) > 0) {
                $query->where(function ($q) use ($arrProdi) {
                    $q->whereIn('dosen.ProdiID', $arrProdi)
                      ->orWhereNull('dosen.ProdiID')
                      ->orWhere('dosen.ProdiID', '')
                      ->orWhere('dosen.ProdiID', 0)
                      ->orWhere('dosen.ProdiID', '0');
                });
            }
        }

        if ($jabatan) {
            $query->where('dosen.JabatanID', $jabatan);
        }

        // CI3: if($status && false) — intentionally disabled
        // if ($status) $query->where('dosen.StatusPegawai', $status);

        if ($status_aktif) {
            $query->where('dosen.StatusAktif', $status_aktif);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('dosen.Nama', 'LIKE', "%{$cari}%")
                  ->orWhere('dosen.NIP', 'LIKE', "%{$cari}%");
            });
        }

        $query->orderBy('dosen.Nama', 'ASC')
              ->groupBy('dosen.ID');

        return $query->get()->count();
    }

    /**
     * Migrasi dari: m_dosen::get_id()
     */
    public function get_id($id)
    {
        return DB::table('dosen')->where('ID', $id)->first();
    }

    /**
     * Migrasi dari: m_dosen::add()
     */
    public function add($data)
    {
        return DB::table('dosen')->insertGetId($data);
    }

    /**
     * Migrasi dari: m_dosen::edit()
     */
    public function edit($id, $data)
    {
        return DB::table('dosen')->where('ID', $id)->update($data);
    }

    /**
     * Migrasi dari: m_dosen::delete()
     */
    public function delete($id)
    {
        return DB::table('dosen')->where('ID', $id)->delete();
    }

    /**
     * Migrasi dari: c_dosen::json_dosen()
     * Mengembalikan data dosen untuk Select2 (id = Nama)
     */
    public function json_dosen($search = '', $page = 0)
    {
        $limit  = 30;
        $offset = ($limit * $page);

        $query = DB::table('dosen')
            ->select('dosen.ID', 'dosen.NIP', 'dosen.Nama', 'dosen.Foto', 'dosen.Kelamin')
            ->where(function ($q) use ($search) {
                $q->where('dosen.NIP', 'LIKE', "%{$search}%")
                  ->orWhere('dosen.Nama', 'LIKE', "%{$search}%");
            })
            ->where('dosen.Status', 'A')
            ->orderBy('dosen.NIP');

        $total = $query->count();
        $dosen = $query->skip($offset)->take($limit)->get();

        return [
            'data'        => $dosen,
            'total_count' => $total,
        ];
    }

    /**
     * Migrasi dari: c_dosen::json_dosen_id()
     * Mengembalikan data dosen untuk Select2 (id = ID)
     */
    public function json_dosen_id($search = '', $page = 0)
    {
        $limit  = 30;
        $offset = ($limit * $page);

        $query = DB::table('dosen')
            ->select('dosen.ID', 'dosen.NIP', 'dosen.Nama', 'dosen.Foto', 'dosen.Kelamin')
            ->where(function ($q) use ($search) {
                $q->where('dosen.NIP', 'LIKE', "%{$search}%")
                  ->orWhere('dosen.Nama', 'LIKE', "%{$search}%");
            })
            ->where('dosen.Status', 'A')
            ->orderBy('dosen.NIP');

        $total = $query->count();
        $dosen = $query->skip($offset)->take($limit)->get();

        return [
            'data'        => $dosen,
            'total_count' => $total,
        ];
    }

    /**
     * Migrasi dari: m_dosen::generate()
     * Generate data dosen ke moodle via stored procedure
     */
    public function generate()
    {
        // CI3 original: call_sp / proc_mdl_user — tetap dipertahankan logikanya
        $angkatan = 0;
        $prodiid  = 0;
        $status   = 2;

        // Panggil fungsi helper global proc_mdl_user jika tersedia
        if (function_exists('proc_mdl_user')) {
            return proc_mdl_user($angkatan, $prodiid, $status);
        }

        return null;
    }

    /**
     * Migrasi dari: m_dosen::generate_user_library()
     * Generate data dosen ke perpustakaan via stored procedure
     */
    public function generate_user_library()
    {
        $angkatan = 0;
        $prodiid  = 0;
        $status   = 2;

        // Panggil fungsi helper global proc_generate_perpus jika tersedia
        if (function_exists('proc_generate_perpus')) {
            return proc_generate_perpus($angkatan, $prodiid, $status);
        }

        return null;
    }

    /**
     * Cek apakah ID_finger sudah dipakai dosen lain
     */
    public function cek_finger_duplicate($ID_finger, $excludeID)
    {
        return DB::table('dosen')
            ->where('ID_finger', $ID_finger)
            ->where('ID', '!=', $excludeID)
            ->value('ID');
    }

    /**
     * Ambil data user berdasarkan EntityID dan TabelUserID=2 (dosen)
     */
    public function get_user_by_entity($entityID)
    {
        return DB::table('user')
            ->where('EntityID', $entityID)
            ->where('TabelUserID', 2)
            ->first();
    }

    /**
     * Ambil data dosen sudah ada dari NIP (untuk upload excel)
     */
    public function get_by_nip($nip)
    {
        return DB::table('dosen')->where('NIP', $nip)->first();
    }

    /**
     * Ambil data ref_status_aktif_pegawai sebagai key-value array
     */
    public function get_ref_status_aktif_pegawai()
    {
        $refs  = DB::table('ref_status_aktif_pegawai')->get();
        $result = [];
        foreach ($refs as $row) {
            $result[$row->ID] = $row->Nama;
        }
        return $result;
    }

    /**
     * Cek apakah dosen punya transaksi jadwal atau pembimbing
     * Dipakai di s_dosen untuk warna baris tabel
     */
    public function cek_transaksi_dosen($dosenID)
    {
        $jadwalID = DB::table('jadwal')
            ->where(function ($q) use ($dosenID) {
                $q->where('DosenID', $dosenID)
                  ->orWhereRaw("FIND_IN_SET(?, DosenAnggota)", [$dosenID]);
            })
            ->value('ID');

        $pembimbingID = DB::table('pembimbing')
            ->where('PembimbingID', $dosenID)
            ->value('ID');

        return [
            'JadwalID'     => $jadwalID,
            'PembimbingID' => $pembimbingID,
        ];
    }
}
