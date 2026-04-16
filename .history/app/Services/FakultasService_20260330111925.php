<?php

namespace App\Services;

use App\Models\Fakultas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FakultasService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Fakultas::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('FakultasID', 'like', '%' . $keyword . '%')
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
        $query = Fakultas::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('FakultasID', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Fakultas::where('ID', $id)->first();
    }

    public function find_duplicate($fakultasId, $id = null)
    {
        return DB::table('fakultas')
            ->select('ID', 'Nama')
            ->where('FakultasID', $fakultasId)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function add(array $data)
    {
        return Fakultas::create($data);
    }

    public function edit($id, array $data)
    {
        return Fakultas::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Fakultas::where('ID', $id)->delete();
    }

    public function get_identitas_options()
    {
        return DB::table('identitas')
            ->orderBy('NamaPT', 'ASC')
            ->get();
    }

    public function get_karyawan_options()
    {
        return DB::table('karyawan')
            ->orderBy('Nama', 'ASC')
            ->get();
    }

    public function attachRelations(Collection $rows)
    {
        $ids = $rows->pluck('ID')->filter()->values()->all();
        $dekanIds = $rows->pluck('Dekan')->filter()->values()->all();

        $prodiMap = empty($ids)
            ? collect()
            : DB::table('programstudi')
                ->select('FakultasID', DB::raw('MIN(ID) AS ID'))
                ->whereIn('FakultasID', $ids)
                ->groupBy('FakultasID')
                ->pluck('ID', 'FakultasID');

        $dekanMap = empty($dekanIds)
            ? collect()
            : DB::table('karyawan')
                ->whereIn('ID', $dekanIds)
                ->get()
                ->keyBy('ID');

        return $rows->map(function ($row) use ($prodiMap, $dekanMap) {
            $row->ProdiID = $prodiMap[$row->ID] ?? null;
            $row->DekanLabel = $this->formatKaryawanName($dekanMap[$row->Dekan] ?? null);

            return $row;
        });
    }

    public function formatKaryawanName($row)
    {
        if (!$row) {
            return '';
        }

        $title = !empty($row->Title) ? $row->Title . ' ' : '';
        $nama = $row->Nama ?? '';
        $gelar = !empty($row->Gelar) ? ', ' . $row->Gelar : '';

        return trim($title . $nama . $gelar);
    }
}
