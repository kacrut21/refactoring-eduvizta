<?php

namespace App\Services;

use App\Models\JenisSekolah;
use Illuminate\Support\Facades\DB;

class JenisSekolahService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = JenisSekolah::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('KdJenSekolah', 'like', '%' . $keyword . '%');
            });
        }

        $query->orderBy('KdJenSekolah', 'ASC');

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
        $query = JenisSekolah::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('KdJenSekolah', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return JenisSekolah::where('ID', $id)->first();
    }

    public function get_jurusan_sekolah()
    {
        return DB::table('jurusansekolah')->get();
    }

    public function find_duplicate($nama, $id = null)
    {
        return DB::table('jenissekolah')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return JenisSekolah::create($data);
    }

    public function edit($id, array $data)
    {
        return JenisSekolah::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return JenisSekolah::where('ID', $id)->delete();
    }
}
