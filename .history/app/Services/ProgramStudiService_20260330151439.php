<?php

namespace App\Services;

use App\Models\ProgramStudi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProgramStudiService
{
    public function get_data($limit, $offset, $fakid = '', $keyword = '')
    {
        $query = ProgramStudi::query();

        if ($fakid !== null && $fakid !== '') {
            $query->where('FakultasID', $fakid);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('ProdiID', 'like', '%' . $keyword . '%')
                    ->orWhere('ProdiDiktiID', 'like', '%' . $keyword . '%');
            });
        }

        $query->orderBy('FakultasID', 'ASC')
            ->orderBy('Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function count_all($fakid = '', $keyword = '')
    {
        $query = ProgramStudi::query();

        if ($fakid !== null && $fakid !== '') {
            $query->where('FakultasID', $fakid);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('ProdiID', 'like', '%' . $keyword . '%')
                    ->orWhere('ProdiDiktiID', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return ProgramStudi::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return ProgramStudi::create($data);
    }

    public function edit($id, array $data)
    {
        return ProgramStudi::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return ProgramStudi::where('ID', $id)->delete();
    }

    public function find_duplicate($nama, $jenjangId, $id = null)
    {
        return DB::table('programstudi')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->where('JenjangID', $jenjangId)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();
    }

    public function get_ka_prodi_options()
    {
        return DB::table('dosen')
            ->orderBy('Nama', 'ASC')
            ->get();
    }

    public function attachRelations(Collection $rows)
    {
        $ids = $rows->pluck('ID')->filter()->values()->all();
        $jenjangIds = $rows->pluck('JenjangID')->filter()->values()->all();
        $kaProdiIds = $rows->pluck('KaProdiID')->filter()->values()->all();

        $jenjangMap = empty($jenjangIds)
            ? collect()
            : DB::table('jenjang')
                ->whereIn('ID', $jenjangIds)
                ->pluck('Nama', 'ID');

        $kaProdiMap = empty($kaProdiIds)
            ? collect()
            : DB::table('dosen')
                ->whereIn('ID', $kaProdiIds)
                ->pluck('Nama', 'ID');

        $mhswMap = empty($ids)
            ? collect()
            : DB::table('mahasiswa')
                ->select('ProdiID', DB::raw('MIN(ID) AS ID'))
                ->whereIn('ProdiID', $ids)
                ->groupBy('ProdiID')
                ->pluck('ID', 'ProdiID');

        $mkMap = empty($ids)
            ? collect()
            : DB::table('detailkurikulum')
                ->select('ProdiID', DB::raw('MIN(ID) AS ID'))
                ->whereIn('ProdiID', $ids)
                ->groupBy('ProdiID')
                ->pluck('ID', 'ProdiID');

        $statusMap = collect(get_all_referensi('12'))->mapWithKeys(function ($item) {
            return [$item->ref_kode => $item->ref_nama];
        });

        return $rows->map(function ($row) use ($jenjangMap, $kaProdiMap, $mhswMap, $mkMap, $statusMap) {
            $row->JenjangLabel = $jenjangMap[$row->JenjangID] ?? '';
            $row->KaProdiLabel = $kaProdiMap[$row->KaProdiID] ?? '';
            $row->MhswID = $mhswMap[$row->ID] ?? null;
            $row->MKID = $mkMap[$row->ID] ?? null;
            $row->StatusLabel = $statusMap[$row->StatusID] ?? ($row->StatusID ?? '');

            return $row;
        });
    }
}
