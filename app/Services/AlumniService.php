<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class AlumniService
{
    /**
     * Function for get data dan pagination 
     */
    public function get_data($limit, $offset, $ProgramID, $ProdiID, $TahunID, $Status, $keyword = '')
    {
        $query = $this->build_query($ProgramID, $ProdiID, $TahunID, $Status, $keyword);

        $query->select('m.ID', 'm.Nama', 'm.NPM', 'm.Foto', 'm.Kelamin', 'm.ProgramID', 'm.ProdiID', 'm.JenjangID', 'm.StatusMhswID', 'm.KonsentrasiID', 'ksm.TahunID', 'alumni_tbl_tracer_default.id AS id_tracer');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    /**
     * Specialized query for PDF/Excel to avoid memory issues
     */
    public function get_data_export($ProgramID, $ProdiID, $TahunID, $Status, $keyword = '')
    {
        $query = $this->build_query($ProgramID, $ProdiID, $TahunID, $Status, $keyword);
        
        // Only select necessary columns for export
        $query->select('m.Nama', 'm.NPM', 'm.TahunMasuk', 'm.ProgramID', 'm.ProdiID', 'm.JenjangID', 'm.StatusMhswID');
        
        // Limit export to avoid timeout, CI3 usually doesn't limit but for safety in Laravel:
        return $query->limit(2000)->get()->map(fn($item) => (array) $item)->toArray();
    }

    private function build_query($ProgramID, $ProdiID, $TahunID, $Status, $keyword = '')
    {
        // Subquery for latest status
        $subQuery = DB::table('keteranganstatusmahasiswa')
            ->select(DB::raw('MAX(ID) as LatestID'), 'MhswID')
            ->where('StatusMahasiswaID', '1') // 1 is usually Lulus in this context
            ->whereNotNull('TahunID')
            ->where('TahunID', '<>', '')
            ->where('TahunID', '<>', '0')
            ->groupBy('MhswID');

        $query = DB::table('mahasiswa as m')
            ->joinSub($subQuery, 'latest_status', function ($join) {
                $join->on('m.ID', '=', 'latest_status.MhswID');
            })
            ->leftJoin('keteranganstatusmahasiswa as ksm', 'ksm.ID', '=', 'latest_status.LatestID')
            ->leftJoin('alumni_tbl_tracer_default', 'alumni_tbl_tracer_default.nim', '=', 'm.NPM')
            ->where('m.StatusMhswID', '1'); // In CI3 this was '1'

        if (!empty($ProgramID)) {
            $query->where("m.ProgramID", $ProgramID);
        }

        if (!empty($ProdiID)) {
            $query->where("m.ProdiID", $ProdiID);
        }

        if (!empty($TahunID)) {
            $query->where("ksm.TahunID", $TahunID);
        }

        if (!empty($Status)) {
            if ($Status == '1') {
                $query->whereNotNull("alumni_tbl_tracer_default.id");
            } else {
                $query->whereNull("alumni_tbl_tracer_default.id");
            }
        }

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where("m.Nama", 'like', "%{$keyword}%")
                  ->orWhere("m.NPM", 'like', "%{$keyword}%");
            });
        }

        return $query;
    }

    public function count_all($ProgramID, $ProdiID, $TahunID, $Status, $keyword = '')
    {
        return $this->build_query($ProgramID, $ProdiID, $TahunID, $Status, $keyword)->count();
    }

    public function get_id($id)
    {
        $result = DB::table('alumni')->where('MhswID', $id)->first();
        return $result ? (array) $result : null;
    }

    public function add($data)
    {
        return DB::table('alumni')->insert($data);
    }

    public function edit($id, $data)
    {
        return DB::table('alumni')->where('MhswID', $id)->update($data);
    }

    public function delete($id)
    {
        return DB::table('alumni')->where('MhswID', $id)->delete();
    }

    public function get_tahun_alumni()
    {
        return DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->whereNotNull('NPM')
            ->where('TahunMasuk', '!=', '')
            ->where('StatusMhswID', '1')
            ->distinct()
            ->orderBy('TahunMasuk', 'DESC')
            ->get()
            ->map(fn($item) => (array) $item)
            ->toArray();
    }

    public function get_tracer($npm)
    {
        $result = DB::table('alumni_tbl_formulir_fill')
            ->where("idmember", $npm)
            ->first();
        return $result ? (object) (array) $result : null;
    }

    public function get_formulir_tracer($id)
    {
        $result = DB::table('alumni_tbl_formulir')
            ->where("id", $id)
            ->first();
        return $result ? (object) (array) $result : null;
    }

    public function get_new_tracer($npm)
    {
        $result = DB::table('alumni_tbl_tracer_new')
            ->where("f1_npm", $npm)
            ->first();
        return $result ? (object) (array) $result : null;
    }

    public function get_program_options()
    {
        return DB::table('program')->orderBy('Nama', 'ASC')->get();
    }

    public function get_prodi_options()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }
}
