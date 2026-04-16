<?php

namespace App\Services;

use App\Models\AlumniDaftaralumni;
use Illuminate\Support\Facades\DB;

class AlumniDaftaralumniService
{
    /**
     * Function for get data dan pagination 
     */
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniDaftaralumni::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('NIM', 'like', "%{$keyword}%")
                  ->orWhere('Nama', 'like', "%{$keyword}%");
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    /**
     * Function for count all total row data
     */
    public function count_all($keyword = '')
    {
        $query = AlumniDaftaralumni::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('NIM', 'like', "%{$keyword}%")
                  ->orWhere('Nama', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    /**
     * Function for get data with id
     */
    public function get_id($id)
    {
        return AlumniDaftaralumni::find($id);
    }

    /**
     * Function for add data
     */
    public function add($data)
    {
        return AlumniDaftaralumni::create($data);
    }

    /**
     * Function for edit data
     */
    public function edit($id, $data)
    {
        $item = AlumniDaftaralumni::find($id);
        if ($item) {
            return $item->update($data);
        }
        return false;
    }

    /**
     * Function for delete/remove data
     */
    public function delete($id)
    {
        return AlumniDaftaralumni::where('ID', $id)->delete();
    }
}
