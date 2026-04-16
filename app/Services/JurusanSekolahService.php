<?php

namespace App\Services;

use App\Models\JurusanSekolah;
use Illuminate\Support\Facades\DB;

class JurusanSekolahService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = JurusanSekolah::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('Kode', 'like', '%' . $keyword . '%');
            });
        }

        $query->orderBy('Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function count_all($keyword = '')
    {
        $query = JurusanSekolah::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('Kode', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return JurusanSekolah::where('ID', $id)->first();
    }

    public function get_program_studi()
    {
        return DB::table('programstudi')->get();
    }

    public function find_duplicate($nama, $id = null)
    {
        return DB::table('jurusansekolah')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return JurusanSekolah::create($data);
    }

    public function edit($id, array $data)
    {
        return JurusanSekolah::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return JurusanSekolah::where('ID', $id)->delete();
    }
}
