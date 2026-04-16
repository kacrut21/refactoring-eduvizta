<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CekAmbilKrsKomprehensifService
{
    protected string $table = 'cek_ambil_krs_khusus';
    protected string $jenis = 'Komprehensif';

    public function count_all($keyword = '', $programID = '', $prodiID = '')
    {
        return $this->baseQuery($keyword, $programID, $prodiID)
            ->count(DB::raw('distinct cek_ambil_krs_khusus.ID'));
    }

    public function get_data($limit = null, $offset = null, $keyword = '', $programID = '', $prodiID = '')
    {
        $query = $this->baseQuery($keyword, $programID, $prodiID)
            ->orderBy('cek_ambil_krs_khusus.ProgramID', 'ASC')
            ->orderBy('cek_ambil_krs_khusus.ProdiID', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function get_id($id)
    {
        return DB::table($this->table)->where('ID', $id)->first();
    }

    public function add(array $data)
    {
        $id = DB::table($this->table)->insertGetId($data);

        return $this->get_id($id);
    }

    public function edit($id, array $data)
    {
        return DB::table($this->table)->where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return DB::table($this->table)->where('ID', $id)->delete();
    }

    public function findDuplicate($programID, $prodiID, $id = null)
    {
        return DB::table($this->table)
            ->select('ID', 'ProgramID', 'ProdiID')
            ->where('Jenis', $this->jenis)
            ->where('ProgramID', $programID)
            ->where('ProdiID', $prodiID)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function getProgramOptions()
    {
        return DB::table('program')->orderBy('Nama', 'ASC')->get();
    }

    public function getProdiOptions()
    {
        return DB::table('programstudi')->orderBy('Nama', 'ASC')->get();
    }

    public function getJenisMatakuliahOptions()
    {
        return DB::table('jenismatakuliah')->orderBy('Nama', 'ASC')->get();
    }

    protected function baseQuery($keyword = '', $programID = '', $prodiID = '')
    {
        $kar = get_id(Session::get('EntityID'), 'karyawan');
        $arrProdi = !empty($kar?->ProdiID) ? explode(',', $kar->ProdiID) : [];
        $levelKode = explode(',', (string) Session::get('LevelKode'));

        $query = DB::table($this->table)
            ->select($this->table . '.*')
            ->join('program', $this->table . '.ProgramID', '=', 'program.ID')
            ->join('programstudi', $this->table . '.ProdiID', '=', 'programstudi.ID')
            ->where($this->table . '.Jenis', $this->jenis)
            ->groupBy($this->table . '.ID');

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('programstudi.Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('program.Nama', 'like', '%' . $keyword . '%');
            });
        }

        if ($programID !== null && $programID !== '') {
            $query->where($this->table . '.ProgramID', $programID);
        }

        if ($prodiID !== null && $prodiID !== '') {
            $query->whereIn($this->table . '.ProdiID', explode(',', $prodiID));
        } elseif (!in_array('SPR', $levelKode, true) && !empty($arrProdi)) {
            $query->whereIn($this->table . '.ProdiID', $arrProdi);
        }

        return $query;
    }
}
