<?php

namespace App\Services;

use App\Models\Jenjang;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class JenjangService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Jenjang::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('JenjangID', 'like', '%' . $keyword . '%')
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
        $query = Jenjang::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('JenjangID', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Jenjang::where('ID', $id)->first();
    }

    public function find_duplicate($jenjangId, $id = null)
    {
        return DB::table('jenjang')
            ->select('ID', 'Nama')
            ->where('JenjangID', $jenjangId)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return Jenjang::create($data);
    }

    public function edit($id, array $data)
    {
        return Jenjang::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Jenjang::where('ID', $id)->delete();
    }

    public function attachUsage(Collection $rows)
    {
        $ids = $rows->pluck('ID')->filter()->values()->all();
        if (empty($ids)) {
            return $rows;
        }

        $prodiMap = DB::table('programstudi')
            ->select('JenjangID', DB::raw('MIN(ID) AS ID'))
            ->whereIn('JenjangID', $ids)
            ->groupBy('JenjangID')
            ->pluck('ID', 'JenjangID');

        return $rows->map(function ($row) use ($prodiMap) {
            $row->ProdiID = $prodiMap[$row->ID] ?? null;

            return $row;
        });
    }
}
