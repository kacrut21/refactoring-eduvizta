<?php

namespace App\Services;

use App\Models\JenisPendaftaran;
use Illuminate\Support\Facades\DB;

class JenisPendaftaranService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = JenisPendaftaran::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
        }

        $query->orderBy('ID', 'ASC');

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
        $query = JenisPendaftaran::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return JenisPendaftaran::where('ID', $id)->first();
    }

    public function find_duplicate($nama, $id = null)
    {
        return DB::table('jenis_pendaftaran')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return JenisPendaftaran::create($data);
    }

    public function edit($id, array $data)
    {
        return JenisPendaftaran::where('ID', $id)->update($data);
    }

    public function change_status($id, $aktif)
    {
        return JenisPendaftaran::where('ID', $id)->update(['Aktif' => $aktif]);
    }

    public function delete($id)
    {
        return JenisPendaftaran::where('ID', $id)->delete();
    }
}
