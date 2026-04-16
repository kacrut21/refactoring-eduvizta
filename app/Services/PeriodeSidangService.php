<?php

namespace App\Services;

use App\Models\PeriodeSidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PeriodeSidangService
{
    public function get_data($limit, $offset, $keyword = '', $TahunID = '', $ProgramID = '', $ProdiID = '')
    {
        $query = $this->baseQuery($keyword, $TahunID, $ProgramID, $ProdiID)
            ->orderBy('TanggalSelesai', 'DESC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function count_all($keyword = '', $TahunID = '', $ProgramID = '', $ProdiID = '')
    {
        return $this->baseQuery($keyword, $TahunID, $ProgramID, $ProdiID)->count();
    }

    public function get_id($id)
    {
        return PeriodeSidang::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return PeriodeSidang::create($data);
    }

    public function edit($id, array $data)
    {
        return PeriodeSidang::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return PeriodeSidang::where('ID', $id)->delete();
    }

    public function findDuplicate($TahunID, $ProdiID, $ProgramID, $ID = '')
    {
        return DB::table('periode_sidang')
            ->select('ID')
            ->where('TahunID', $TahunID)
            ->where('ProdiID', $ProdiID)
            ->where('ProgramID', $ProgramID)
            ->where('ID', '!=', $ID)
            ->limit(1)
            ->first();
    }

    public function updateStatus($id, $status)
    {
        return DB::table('periode_sidang')->where('ID', $id)->update(['status' => $status]);
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('Nama', 'ASC')->get();
    }

    public function getProgramOptions()
    {
        return DB::table('program')->orderBy('Nama', 'ASC')->get();
    }

    public function getProdiOptions()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }

    public function buildNamaPeriode($TahunID, $ProgramID, $ProdiID)
    {
        $tahun = get_id($TahunID, 'tahun');
        $jenjangID = get_field($ProdiID, 'programstudi', 'JenjangID');

        return 'Periode Sidang ' . ($tahun->Nama ?? '')
            . ' Program ' . get_field($ProgramID, 'program')
            . ' Prodi ' . get_field($jenjangID, 'jenjang')
            . '-' . get_field($ProdiID, 'programstudi');
    }

    protected function baseQuery($keyword = '', $TahunID = '', $ProgramID = '', $ProdiID = '')
    {
        $kar = get_id(Session::get('EntityID'), 'karyawan');
        $arrProdi = !empty($kar?->ProdiID) ? explode(',', $kar->ProdiID) : [];

        $query = PeriodeSidang::query();

        if ($keyword) {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('NamaPeriode', 'like', '%' . $keyword . '%');
            });
        }

        if ($TahunID) {
            $query->where('TahunID', $TahunID);
        }

        if ($ProgramID) {
            $query->where('ProgramID', $ProgramID);
        }

        if ($ProdiID) {
            $query->where('ProdiID', $ProdiID);
        } else {
            if (!in_array('SPR', explode(',', (string) Session::get('LevelKode')), true) && !empty($arrProdi)) {
                $query->whereIn('ProdiID', $arrProdi);
            }
        }

        return $query;
    }
}
