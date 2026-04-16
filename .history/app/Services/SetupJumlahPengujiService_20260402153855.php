<?php

namespace App\Services;

use App\Models\SetupJumlahPenguji;
use Illuminate\Support\Facades\DB;

class SetupJumlahPengujiService
{
    protected array $jenjangIds = [20, 21, 22, 23, 30, 35, 40];

    public function get_data($limit, $offset, $JenjangID = '')
    {
        $query = SetupJumlahPenguji::query();

        if ($JenjangID !== null && $JenjangID !== '') {
            $query->where('JenjangID', $JenjangID);
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function count_all($JenjangID = '')
    {
        $query = SetupJumlahPenguji::query();

        if ($JenjangID !== null && $JenjangID !== '') {
            $query->where('JenjangID', $JenjangID);
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return SetupJumlahPenguji::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return SetupJumlahPenguji::create($data);
    }

    public function edit($id, array $data)
    {
        return SetupJumlahPenguji::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return SetupJumlahPenguji::where('ID', $id)->delete();
    }

    public function findDuplicate($JenjangID, $ID = '')
    {
        return DB::table('setup_jumlah_penguji')
            ->select('ID')
            ->where('JenjangID', $JenjangID)
            ->where('ID', '!=', $ID)
            ->limit(1)
            ->first();
    }

    public function getJenjangOptions()
    {
        return DB::table('jenjang')
            ->whereIn('ID', $this->jenjangIds)
            ->orderBy('ID', 'ASC')
            ->get();
    }

    public function getPengujiSidangIdByJenjang($jenjangId)
    {
        $row = DB::table('penguji_sidang')
            ->select('ID')
            ->where('JenjangID', $jenjangId)
            ->first();

        return $row->ID ?? null;
    }
}