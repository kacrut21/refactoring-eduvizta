<?php

namespace App\Services;

use App\Models\Agama;
use Illuminate\Support\Facades\DB;

class AgamaService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Agama::query();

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
        $query = Agama::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Agama::where('ID', $id)->first();
    }

    public function find_duplicate($nama, $id = null)
    {
        return DB::table('agama')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return Agama::create($data);
    }

    public function edit($id, array $data)
    {
        return Agama::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Agama::where('ID', $id)->delete();
    }
}
