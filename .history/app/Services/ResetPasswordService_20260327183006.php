<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ResetPasswordService
{
    /**
     * Reset password user ke username (field Nama di tabel user)
     */
    public function save($ID)
    {
        $resetPassword = get_field($ID, 'user', 'Nama');
        DB::table('user')->where('ID', $ID)->update(['Password' => md5(trim($resetPassword))]);
    }

    /**
     * Reset password user di Moodle via REST API
     */
    public function save_moodle($ID, $Jenis)
    {
        $jenis = ($Jenis == 'dosen') ? 'NIP' : 'NPM';
        $setup_moodle = get_setup_app('integrasi_moodle');
        $metadata = json_decode($setup_moodle->metadata ?? '{}', true);

        if (empty($metadata['is_conected'])) {
            return ['status' => 'warning', 'message' => 'Moodle tidak terhubung'];
        }

        $moodle_url   = rtrim($metadata['url'] ?? '', '/');
        $moodle_token = $metadata['token'] ?? '';

        if (!$moodle_url || !$moodle_token) {
            return ['status' => 'warning', 'message' => 'Konfigurasi Moodle tidak lengkap'];
        }

        try {
            $username = get_field($ID, 'user', 'Nama');

            // Cari user di Moodle berdasarkan username
            $searchResponse = Http::get($moodle_url . '/webservice/rest/server.php', [
                'wstoken'            => $moodle_token,
                'wsfunction'         => 'core_user_get_users_by_field',
                'moodlewsrestformat' => 'json',
                'field'              => 'username',
                'values[0]'          => $username,
            ]);

            $users = $searchResponse->json();
            if (empty($users) || !isset($users[0]['id'])) {
                return ['status' => 'warning', 'message' => 'Data user tidak ditemukan'];
            }

            $moodleUserId = $users[0]['id'];

            // Update password di Moodle
            Http::post($moodle_url . '/webservice/rest/server.php', [
                'wstoken'            => $moodle_token,
                'wsfunction'         => 'core_user_update_users',
                'moodlewsrestformat' => 'json',
                'users[0][id]'       => $moodleUserId,
                'users[0][password]' => $username,
            ]);

            return ['status' => 'success', 'message' => 'Password Dikembalikan ke ' . $jenis];
        } catch (\Exception $e) {
            return ['status' => 'warning', 'message' => $e->getMessage()];
        }
    }

    /**
     * Get mahasiswa yang request reset (reset = '1')
     */
    public function searchreq()
    {
        return DB::table('mahasiswa')->where('reset', '1')->get();
    }

    /**
     * Get list tahun masuk untuk filter dropdown
     */
    public function getTahun()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->distinct()
            ->orderBy('TahunMasuk', 'ASC')
            ->get();
    }

    /**
     * AJAX: generate dropdown option mahasiswa berdasarkan prodi/program/angkatan
     */
    public function changemahasiswaprodi($ProgramID, $ProdiID, $Angkatan)
    {
        $Angkatan = empty($Angkatan) ? '' : $Angkatan;

        $query = DB::table('mahasiswa');
        if ($ProgramID) $query->where('ProgramID', $ProgramID);
        if ($ProdiID)   $query->where('ProdiID', $ProdiID);
        if ($Angkatan)  $query->where('TahunMasuk', $Angkatan);

        $html = "<option value=''>-- " . __('mahasiswa.select') . " " . __('mahasiswa.NPM') . " --</option>";
        foreach ($query->get() as $row) {
            $html .= "<option value='" . e($row->ID) . "'>" . e($row->NPM) . " || " . e($row->Nama) . "</option>";
        }
        return $html;
    }

    /**
     * AJAX: generate dropdown option mahasiswa pindahan
     */
    public function changemahasiswaprodipindahan($ProgramID, $ProdiID, $Angkatan)
    {
        $Angkatan = empty($Angkatan) ? '' : $Angkatan;

        $query = DB::table('mahasiswa')->where('StatusMhswID', 5); // 5 = pindahan, sesuaikan dengan DB
        if ($ProgramID) $query->where('ProgramID', $ProgramID);
        if ($ProdiID)   $query->where('ProdiID', $ProdiID);
        if ($Angkatan)  $query->where('TahunMasuk', $Angkatan);

        $html = "<option value=''>-- " . __('mahasiswa.select') . " " . __('mahasiswa.NPM') . " --</option>";
        foreach ($query->get() as $row) {
            $html .= "<option value='" . e($row->ID) . "'>" . e($row->NPM) . " || " . e($row->Nama) . "</option>";
        }
        return $html;
    }

    /**
     * AJAX: get biodata mahasiswa by ID (format pipe-delimited)
     */
    public function biodata($key)
    {
        $data  = DB::table('mahasiswa')->where('ID', $key)->get();
        $hasil = '';
        foreach ($data as $row) {
            $foto   = empty($row->Foto)
                ? assets() . 'images/default_mahasiswa.png'
                : assets() . 'mahasiswa/foto/' . $row->Foto;
            $hasil .= $row->ID . '|' . $row->NPM . '|' . $row->Nama . '|' . $foto;
        }
        return $hasil;
    }

    /**
     * AJAX: get extended biodata mahasiswa by NPM (format pipe-delimited)
     */
    public function biodata2($key)
    {
        $row = DB::table('mahasiswa')->where('NPM', $key)->first();
        if (!$row) return '';

        $foto = empty($row->Foto)
            ? assets() . 'images/default_mahasiswa.png'
            : assets() . 'mahasiswa/foto/' . $row->Foto;

        $t = DB::selectOne(
            "SELECT * FROM tahun WHERE ProsesBuka='1' AND FIND_IN_SET(?, ProgramID)",
            [$row->ProgramID]
        );

        return $row->ID . '|' . $row->NPM . '|' . $row->Nama . '|' . $foto . '|'
            . get_field($row->ProgramID, 'program') . '|'
            . get_field($row->ProdiID, 'programstudi') . '|'
            . $row->TahunMasuk . '|'
            . get_field($t->ID ?? null, 'tahun') . '|'
            . get_field($row->JenjangID, 'jenjang');
    }

    /**
     * AJAX: get mahasiswa list by ID untuk lihat_mahasiswa
     */
    public function lihat_mahasiswa($MhswID)
    {
        if (!$MhswID) return collect();
        return DB::table('mahasiswa')->where('ID', $MhswID)->get();
    }

    /**
     * Cetak per prodi — return data untuk PDF
     */
    public function cetakper_data($ID, $tahun)
    {
        $query  = DB::table('mahasiswa')
            ->where('ProdiID', $ID)
            ->where('TahunMasuk', $tahun)
            ->orderByRaw('NPM ASC, Nama ASC')
            ->get();
        $fakid  = get_field($ID, 'programstudi', 'FakultasID');
        return [
            'query' => $query,
            'ID'    => strtoupper(get_field($ID, 'programstudi')),
            'fak'   => strtoupper(get_field($fakid, 'fakultas')),
        ];
    }

    /**
     * Get data mahasiswa untuk PDF/Excel (StatusMhswID = 3)
     */
    public function pdf_data($ProdiID = '')
    {
        $query = DB::table('mahasiswa')->where('StatusMhswID', 3);
        if ($ProdiID) $query->where('ProdiID', $ProdiID);
        return $query->get();
    }

    /**
     * Count mahasiswa per prodi (untuk searchmahasiswaperprodi)
     */
    public function count_mahasiswaperprodi($ProgramID = '', $ProdiID = '', $StatusMhswID = '', $TahunMasuk = '', $JenjangID = '', $keyword = '')
    {
        $query = DB::table('mahasiswa');
        if ($ProgramID)   $query->where('ProgramID', $ProgramID);
        if ($ProdiID)     $query->where('ProdiID', $ProdiID);
        if ($StatusMhswID) $query->where('StatusMhswID', $StatusMhswID);
        if ($TahunMasuk)  $query->where('TahunMasuk', $TahunMasuk);
        if ($JenjangID)   $query->where('JenjangID', $JenjangID);
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'like', "%{$keyword}%")
                  ->orWhere('NPM', 'like', "%{$keyword}%");
            });
        }
        return $query->count();
    }

    /**
     * Get mahasiswa per prodi data (untuk searchmahasiswaperprodi)
     */
    public function get_mahasiswaperprodi($limit, $offset, $ProgramID = '', $ProdiID = '', $StatusMhswID = '', $TahunMasuk = '', $JenjangID = '', $keyword = '')
    {
        $query = DB::table('mahasiswa');
        if ($ProgramID)   $query->where('ProgramID', $ProgramID);
        if ($ProdiID)     $query->where('ProdiID', $ProdiID);
        if ($StatusMhswID) $query->where('StatusMhswID', $StatusMhswID);
        if ($TahunMasuk)  $query->where('TahunMasuk', $TahunMasuk);
        if ($JenjangID)   $query->where('JenjangID', $JenjangID);
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('Nama', 'like', "%{$keyword}%")
                  ->orWhere('NPM', 'like', "%{$keyword}%");
            });
        }
        if ($limit) {
            $query->take($limit)->skip($offset ?: 0);
        }
        return $query->get();
    }
}
