<?php

namespace App\Services;

use App\Models\StatusMahasiswa;
use Illuminate\Support\Facades\DB;

class StatusMahasiswaService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = StatusMahasiswa::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('KdStatus', 'like', '%' . $keyword . '%')
                    ->orWhere('KodeDikti', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%');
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
        $query = StatusMahasiswa::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('KdStatus', 'like', '%' . $keyword . '%')
                    ->orWhere('KodeDikti', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return StatusMahasiswa::where('ID', $id)->first();
    }

    public function find_duplicate($kodeDikti, $id = null)
    {
        return DB::table('statusmahasiswa')
            ->select('ID', 'Nama')
            ->where('KodeDikti', $kodeDikti)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function get_last_kd_status()
    {
        return DB::table('statusmahasiswa')
            ->selectRaw('KdStatus AS kode')
            ->orderByRaw('CAST(KdStatus AS UNSIGNED) DESC')
            ->first();
    }

    public function get_kd_status_by_id($id)
    {
        return DB::table('statusmahasiswa')
            ->select('KdStatus')
            ->where('ID', $id)
            ->first();
    }

    public function add(array $data)
    {
        return StatusMahasiswa::create($data);
    }

    public function edit($id, array $data)
    {
        return StatusMahasiswa::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return StatusMahasiswa::where('ID', $id)->delete();
    }
}
