<?php

namespace App\Services;

use App\Models\Program;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProgramService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Program::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('ProgramID', 'like', '%' . $keyword . '%')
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
        $query = Program::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('ProgramID', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Program::where('ID', $id)->first();
    }

    public function find_duplicate($programId, $id = null)
    {
        return DB::table('program')
            ->select('ID', 'Nama')
            ->where('ProgramID', $programId)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return Program::create($data);
    }

    public function edit($id, array $data)
    {
        return Program::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Program::where('ID', $id)->delete();
    }

    public function attachUsage(Collection $programs)
    {
        $programIds = $programs->pluck('ID')->filter()->values()->all();
        if (empty($programIds)) {
            return $programs;
        }

        $mahasiswaMap = DB::table('mahasiswa')
            ->select('ProgramID', DB::raw('MIN(ID) AS ID'))
            ->whereIn('ProgramID', $programIds)
            ->groupBy('ProgramID')
            ->pluck('ID', 'ProgramID');

        $detailKurikulumMap = DB::table('detailkurikulum')
            ->select('ProgramID', DB::raw('MIN(ID) AS ID'))
            ->whereIn('ProgramID', $programIds)
            ->groupBy('ProgramID')
            ->pluck('ID', 'ProgramID');

        return $programs->map(function ($row) use ($mahasiswaMap, $detailKurikulumMap) {
            $row->MhswID = $mahasiswaMap[$row->ID] ?? null;
            $row->MKID = $detailKurikulumMap[$row->ID] ?? null;

            return $row;
        });
    }
}
