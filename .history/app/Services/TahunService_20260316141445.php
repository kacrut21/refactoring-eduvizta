<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class TahunService
{
    /**
     * Migrasi dari: c_tahun::changetahun()
     * Return HTML <option> list for Tahun dropdown.
     */
    public function changetahunOptions($ProgramID = '', $TahunID = '', $StatusMhswID = '')
    {
        $hasil = '';

        $tahunAktif = DB::table('tahun')->where('ProsesBuka', '1')->first();

        $query = DB::table('tahun')->orderBy('TahunID', 'DESC');

        if ($ProgramID !== '' && $ProgramID !== null) {
            $query->whereRaw("FIND_IN_SET(?, ProgramID)", [$ProgramID]);
        }

        $rows = $query->get();

        foreach ($rows as $row) {
            if ((string) $StatusMhswID === '2') {
                if ($tahunAktif && $tahunAktif->TahunID > $row->TahunID) {
                    continue;
                }
            }

            if ($TahunID) {
                $selected = ((string) $TahunID === (string) $row->ID) ? 'selected' : '';
                $aktif = ((string) $TahunID === (string) $row->ID) ? '(Aktif)' : '';
            } else {
                $selected = ((string) ($row->ProsesBuka ?? '') === '1') ? 'selected' : '';
                $aktif = ((string) ($row->ProsesBuka ?? '') === '1') ? '(Aktif)' : '';
            }

            $hasil .= '<option value="' . ($row->ID ?? '') . '" ' . $selected . '>' . ($row->Nama ?? '') . ' ' . $aktif . '</option>';
        }

        if ($hasil === '') {
            $hasil = '<option value="">Tahun Semester Tidak Ditemukan</option>';
        }

        return $hasil;
    }
}
