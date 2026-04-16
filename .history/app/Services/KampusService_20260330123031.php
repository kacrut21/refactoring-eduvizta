<?php

namespace App\Services;

use App\Models\Kampus;
use Illuminate\Support\Facades\DB;

class KampusService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Kampus::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('Alamat', 'like', '%' . $keyword . '%')
                    ->orWhere('Kota', 'like', '%' . $keyword . '%');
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
        $query = Kampus::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('Alamat', 'like', '%' . $keyword . '%')
                    ->orWhere('Kota', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Kampus::where('ID', $id)->first();
    }

    public function find_duplicate($nama, $id = null)
    {
        return DB::table('kampus')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return Kampus::create($data);
    }

    public function edit($id, array $data)
    {
        return Kampus::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Kampus::where('ID', $id)->delete();
    }

    public function get_identitas_options()
    {
        return DB::table('identitas')
            ->orderBy('NamaPT', 'ASC')
            ->get();
    }
}
