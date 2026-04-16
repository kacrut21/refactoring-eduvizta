<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RekapPembimbingSkripsiService
{
    protected DosenService $dosenService;

    public function __construct(DosenService $dosenService)
    {
        $this->dosenService = $dosenService;
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::filter() via m_dosen::tampil()
     */
    public function get_data($limit, $offset, $prodi = '', $jabatan = '', $status = '', $cari = '')
    {
        return $this->dosenService->get_data($limit, $offset, $prodi, $jabatan, $status, $cari);
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::filter() via m_dosen::count_all()
     */
    public function count_all($prodi = '', $jabatan = '', $status = '', $cari = '')
    {
        return $this->dosenService->count_all($prodi, $jabatan, $status, $cari);
    }

    /**
     * Migrasi dari query di s_rekap_pembimbingskripsi.php
     * Mengambil 1 data tugas akhir per dosen sesuai urutan approve legacy.
     */
    public function get_preview_mahasiswa_map($query)
    {
        $result = [];

        foreach ($query as $row) {
            $result[$row->ID] = DB::table('tugasakhir as a')
                ->select(
                    'a.ID',
                    'b.ID as IDMhsw',
                    'b.NPM',
                    'b.Nama',
                    'b.ProdiID',
                    'b.JenjangID',
                    'b.TahunMasuk',
                    'a.Judul'
                )
                ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
                ->join('pembimbing_skripsi as c', 'a.Pembimbing1', '=', 'c.ID')
                ->where('c.PembimbingID', $row->ID)
                ->orderByRaw('FIELD(a.approve,1,0,2) ASC')
                ->limit(1)
                ->get();
        }

        return $result;
    }

    /**
     * Migrasi dari query di p/ex_rekap_pembimbingskripsi.php
     * Mengambil semua mahasiswa bimbingan sesuai query legacy export.
     */
    public function get_export_mahasiswa_map($query)
    {
        $result = [];

        foreach ($query as $row) {
            $result[$row->ID] = DB::table('tugasakhir as a')
                ->select(
                    'a.ID',
                    'b.ID as IDMhsw',
                    'b.NPM',
                    'b.Nama',
                    'b.ProdiID',
                    'b.JenjangID',
                    'b.TahunMasuk',
                    'a.Judul'
                )
                ->join('mahasiswa as b', 'a.MhswID', '=', 'b.ID')
                ->where('a.Pembimbing1', $row->ID)
                ->get();
        }

        return $result;
    }
}
