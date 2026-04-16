<?php

namespace App\Services;

use App\Models\Pekerjaan;
use Illuminate\Support\Facades\DB;

class PekerjaanService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Pekerjaan::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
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
        $query = Pekerjaan::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Pekerjaan::where('ID', $id)->first();
    }

    public function find_duplicate($nama, $id = null)
    {
        return DB::table('pekerjaan')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return Pekerjaan::create($data);
    }

    public function edit($id, array $data)
    {
        return Pekerjaan::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Pekerjaan::where('ID', $id)->delete();
    }
}
