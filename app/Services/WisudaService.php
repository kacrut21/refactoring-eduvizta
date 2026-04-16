<?php

namespace App\Services;

use App\Models\Wisuda;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WisudaService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Wisuda::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('NamaPeriode', 'like', '%' . $keyword . '%');
            });
        }

        $query->orderBy('TanggalWisuda', 'DESC');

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
        $query = Wisuda::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('NamaPeriode', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Wisuda::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return Wisuda::create($data);
    }

    public function edit($id, array $data)
    {
        return Wisuda::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Wisuda::where('ID', $id)->delete();
    }

    public function updateStatus($id, $status)
    {
        return Wisuda::where('ID', $id)->update(['status' => $status]);
    }

    public function getActivePeriod()
    {
        return DB::table('wisuda')->where('status', '1')->first();
    }

    public function getJumlahPesertaLayakBelumDaftar()
    {
        return DB::table('mahasiswa')
            ->leftJoin('wisudawan', 'wisudawan.MhswID', '=', 'mahasiswa.ID')
            ->whereNull('wisudawan.ID')
            ->where('mahasiswa.Wisuda', '1')
            ->count('mahasiswa.ID');
    }

    public function attachRelations(Collection $rows)
    {
        return $rows->map(function ($row) {
            $row->KuotaTerisi = $row->KuotaTerisi ?? 0;

            return $row;
        });
    }

    public function getPesertaLulusByPeriode($periodeWisuda)
    {
        return DB::table('mahasiswa')
            ->select('mahasiswa.*')
            ->join('wisudawan', function ($join) use ($periodeWisuda) {
                $join->on('wisudawan.MhswID', '=', 'mahasiswa.ID')
                    ->where('wisudawan.PeriodeWisuda', '=', $periodeWisuda);
            })
            ->where('mahasiswa.Wisuda', '1')
            ->where('wisudawan.StatusBayar', '1')
            ->get();
    }

    public function insertKeteranganStatusMahasiswa(array $data)
    {
        return DB::table('keteranganstatusmahasiswa')->insert($data);
    }

    public function updateUserLock($mhswId, $lock)
    {
        return DB::table('user')
            ->where('TabelUserID', '4')
            ->where('EntityID', $mhswId)
            ->update(['Lock' => $lock]);
    }

    public function updateMahasiswaStatus($mhswId, $statusMhswId)
    {
        return DB::table('mahasiswa')
            ->where('ID', $mhswId)
            ->update(['StatusMhswID' => $statusMhswId]);
    }
}