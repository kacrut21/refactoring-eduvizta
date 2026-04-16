<?php

namespace App\Services;

use App\Models\AlumniFormulir;
use Illuminate\Support\Facades\DB;

class AlumniFormulirService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = DB::table('alumni_tbl_formulir');

        if ($keyword) {
            $query->where('judulform', 'like', "%{$keyword}%");
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function count_all($keyword = '')
    {
        $query = DB::table('alumni_tbl_formulir');

        if ($keyword) {
            $query->where('judulform', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return DB::table('alumni_tbl_formulir')->where('id', $id)->first();
    }

    public function getDataNew($limit, $offset, $keyword, $prodi, $tahun)
    {
        $query = DB::table('alumni_tbl_tracer_default')
            ->select("alumni_tbl_tracer_default.*")
            ->join("mahasiswa", "mahasiswa.NPM", "=", "alumni_tbl_tracer_default.nim");

        if ($prodi) $query->where('mahasiswa.ProdiID', $prodi);
        if ($tahun) $query->where('alumni_tbl_tracer_default.tahunlulus', $tahun);
        
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('alumni_tbl_tracer_default.nama', 'like', "%{$keyword}%")
                  ->orWhere('alumni_tbl_tracer_default.nim', 'like', "%{$keyword}%");
            });
        }

        $query->where('type', '1')
              ->orderBy('alumni_tbl_tracer_default.created_at', 'ASC')
              ->groupBy("mahasiswa.id");

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function count_all_new($keyword, $prodi, $tahun)
    {
        // Untuk count dengan groupBy, Laravel query builder count() mungkin butuh penyesuaian
        $query = DB::table('alumni_tbl_tracer_default')
            ->join("mahasiswa", "mahasiswa.NPM", "=", "alumni_tbl_tracer_default.nim");

        if ($prodi) $query->where('mahasiswa.ProdiID', $prodi);
        if ($tahun) $query->where('alumni_tbl_tracer_default.tahunlulus', $tahun);
        
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('alumni_tbl_tracer_default.nama', 'like', "%{$keyword}%")
                  ->orWhere('alumni_tbl_tracer_default.nim', 'like', "%{$keyword}%");
            });
        }

        $query->where('type', '1');

        return $query->distinct('mahasiswa.id')->count('mahasiswa.id');
    }

    public function getDataNew2($limit, $offset, $keyword, $prodi, $tahun, $type)
    {
        $query = DB::table('alumni_tbl_tracer_default')
            ->select("alumni_tbl_tracer_default.*")
            ->join("mahasiswa", "mahasiswa.NPM", "=", "alumni_tbl_tracer_default.nim");

        if ($prodi) $query->where('mahasiswa.ProdiID', $prodi);
        if ($tahun) $query->where('alumni_tbl_tracer_default.tahunlulus', $tahun);
        
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('alumni_tbl_tracer_default.nama', 'like', "%{$keyword}%")
                  ->orWhere('alumni_tbl_tracer_default.nim', 'like', "%{$keyword}%");
            });
        }

        $query->where('type', $type)
              ->orderBy('alumni_tbl_tracer_default.created_at', 'ASC')
              ->groupBy("mahasiswa.id");

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function count_all_new2($keyword, $prodi, $tahun, $type)
    {
        $query = DB::table('alumni_tbl_tracer_default')
            ->join("mahasiswa", "mahasiswa.NPM", "=", "alumni_tbl_tracer_default.nim");

        if ($prodi) $query->where('mahasiswa.ProdiID', $prodi);
        if ($tahun) $query->where('alumni_tbl_tracer_default.tahunlulus', $tahun);
        
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('alumni_tbl_tracer_default.nama', 'like', "%{$keyword}%")
                  ->orWhere('alumni_tbl_tracer_default.nim', 'like', "%{$keyword}%");
            });
        }

        $query->where('type', $type);

        return $query->distinct('mahasiswa.id')->count('mahasiswa.id');
    }

    public function add($data)
    {
        return DB::table('alumni_tbl_formulir')->insertGetId($data);
    }

    public function edit($id, $data)
    {
        if (isset($data['status']) && (string)$data['status'] === '1') {
            DB::table('alumni_tbl_formulir')->update(['status' => '0']);
        }
        return DB::table('alumni_tbl_formulir')->where('id', $id)->update($data);
    }

    public function delete($id)
    {
        return DB::table('alumni_tbl_formulir')->where('id', $id)->delete();
    }

    public function delete_tracer_alumni($id)
    {
        return DB::table('alumni_tbl_tracer_default')->where('id', $id)->delete();
    }
}
