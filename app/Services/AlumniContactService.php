<?php

namespace App\Services;

use App\Models\AlumniContact;
use Illuminate\Support\Facades\DB;

class AlumniContactService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniContact::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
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

    public function count_all($keyword = '')
    {
        $query = AlumniContact::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniContact::where('id', $id)->first();
    }

    public function delete($id)
    {
        return AlumniContact::where('id', $id)->delete();
    }
}
