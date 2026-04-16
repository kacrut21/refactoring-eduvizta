<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RekapPembimbingService
{
    protected PembimbingService $pembimbingService;

    public function __construct(PembimbingService $pembimbingService)
    {
        $this->pembimbingService = $pembimbingService;
    }

    /**
     * Migrasi dari: c_rekap_pembimbing::search()/pdf()/excel() data builder
     */
    public function build_rekap_data($limit, $offset, $prodiId = '', $keyword = '', $programId = '', $tahunMasuk = '', $tahunIdMulaiBerlaku = '', $removeSlashesDosen = false)
    {
        $query = $this->pembimbingService->get_data_rekap($limit, $offset, $prodiId, $keyword);

        $list_mhsw = [];
        $list_dosen = [];
        $list_cek_dosen = [];
        $list_prodi = [];
        $list_jenjang = [];

        foreach ($query as $row) {
            $list_dosen[$row->PembimbingID] = $row->PembimbingID;
        }

        if (count($list_dosen) > 0) {
            $querymahasiswa = DB::table('setpembimbing as a')
                ->select('a.ID', 'b.ID as IDMhsw', 'b.NPM', 'b.Nama', 'b.ProdiID', 'b.JenjangID', 'b.TahunMasuk', 'a.DosenID')
                ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
                ->whereNotIn('b.StatusMhswID', ['1', '2', '4', '6', '7'])
                ->whereIn('a.DosenID', $list_dosen);

            if ($programId) {
                $querymahasiswa->where('b.ProgramID', $programId);
            }
            if ($tahunMasuk) {
                $querymahasiswa->where('b.TahunMasuk', $tahunMasuk);
            }
            if ($tahunIdMulaiBerlaku) {
                $querymahasiswa->where('a.TahunIDMulaiBerlaku', $tahunIdMulaiBerlaku);
            }

            $querymahasiswa = $querymahasiswa
                ->groupBy('a.MhswID')
                ->orderBy('a.NPM')
                ->get();

            foreach ($querymahasiswa as $qm) {
                $list_mhsw[$qm->DosenID][] = $qm;

                if (!isset($list_prodi[$qm->ProdiID])) {
                    $list_prodi[$qm->ProdiID] = get_field($qm->ProdiID, 'programstudi');
                }
                if (!isset($list_jenjang[$qm->JenjangID])) {
                    $list_jenjang[$qm->JenjangID] = get_field($qm->JenjangID, 'jenjang');
                }
            }

            $cek_dosen = DB::table('dosen')
                ->select('ID', 'Nama', 'Title', 'Gelar', 'NIDN')
                ->whereIn('ID', $list_dosen)
                ->get();

            foreach ($cek_dosen as $cd) {
                if ($removeSlashesDosen) {
                    $cd->Nama = removeslashes($cd->Nama);
                }
                $list_cek_dosen[$cd->ID] = $cd;
            }
        }

        if (!empty($programId) || !empty($tahunMasuk) || !empty($tahunIdMulaiBerlaku)) {
            $result_query = [];
            foreach ($query as $row) {
                if (!empty($list_mhsw[$row->PembimbingID]) && count($list_mhsw[$row->PembimbingID]) > 0) {
                    $result_query[] = $row;
                }
            }
        } else {
            $result_query = $query;
        }

        return [
            'query' => $result_query,
            'list_mhsw' => $list_mhsw,
            'list_cek_dosen' => $list_cek_dosen,
            'list_prodi' => $list_prodi,
            'list_jenjang' => $list_jenjang,
        ];
    }
}
