<?php

namespace App\Services;

use App\Models\Kuisioner;
use Illuminate\Support\Facades\DB;

class KuisionerService
{
    public function getDataMaster($kategori, $jenis, $tipe, $keyword, $limit, $offset)
    {
        $query = DB::table('m_kuisioner')
            ->select([
                'm_kuisioner.ID',
                'm_kuisioner.Pernyataan',
                'm_kuisioner.Statement',
                'm_kuisioner.TipeQuis',
                'kategori_kuisioner.Tipe',
                'kategori_kuisioner.Nama as Kategori'
            ])
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID');

        if (!empty($kategori) && $kategori !== 'null') {
            $query->where('m_kuisioner.KategoriKuisionerID', $kategori);
        }
        if (!empty($tipe) && $tipe !== 'null') {
            $query->where('kategori_kuisioner.Tipe', $tipe);
        }
        if (!empty($jenis) && $jenis !== 'null') {
            $query->where('m_kuisioner.TipeQuis', $jenis);
        }
        if (!empty($keyword) && $keyword !== 'null') {
            $query->where('m_kuisioner.Pernyataan', 'like', '%' . $keyword . '%');
        }

        $query->orderBy('m_kuisioner.Urut', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function countDataMaster($kategori, $jenis, $tipe, $keyword)
    {
        $query = DB::table('m_kuisioner')
            ->join('kategori_kuisioner', 'kategori_kuisioner.ID', '=', 'm_kuisioner.KategoriKuisionerID');

        if (!empty($kategori)) {
            $query->where('m_kuisioner.KategoriKuisionerID', $kategori);
        }
        if (!empty($tipe)) {
            $query->where('kategori_kuisioner.Tipe', $tipe);
        }
        if (!empty($jenis)) {
            $query->where('m_kuisioner.TipeQuis', $jenis);
        }
        if ($keyword) {
            $query->where('m_kuisioner.Pernyataan', 'like', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function getTipeKategori()
    {
        return DB::table('tipe_kategori_kuisioner')
            ->get()
            ->mapWithKeys(fn($item) => [$item->Kode => $item->Nama])
            ->toArray();
    }

    public function getKategoriByType($type)
    {
        return DB::table('kategori_kuisioner')
            ->where('Tipe', $type)
            ->orderBy('Urut', 'ASC')
            ->get()
            ->map(fn($item) => (array) $item)
            ->toArray();
    }

    public function getBy($where, $table, $tipe, $groupBy = null, $orderBy = null, $limit = null, $offset = null)
    {
        $query = DB::table($table);

        if (!empty($where)) {
            $query->where($where);
        }
        if (!empty($groupBy)) {
            $query->groupBy($groupBy);
        }
        if (!empty($orderBy)) {
            $query->orderBy($orderBy, 'ASC');
        }

        if ($tipe == 1) {
            $result = $query->first();
            return $result ? (object) (array) $result : null;
        } elseif ($tipe == 2) {
            return $query->limit($limit)->offset($offset)->get()->map(fn($item) => (object) (array) $item)->toArray();
        } elseif ($tipe == 3) {
            return $query->limit($limit)->offset($offset)->get()->map(fn($item) => (array) $item)->toArray();
        } elseif ($tipe == 4) {
            return $query->count();
        }
        return null;
    }

    public function add($table, array $data)
    {
        return DB::table($table)->insertGetId($data);
    }

    public function edit($where, $table, array $data)
    {
        return DB::table($table)->where($where)->update($data);
    }

    public function delete($where, $table)
    {
        return DB::table($table)->where($where)->delete();
    }

    public function cekRelasiMahasiswa($kuisionerID)
    {
        return DB::table('r_kuisioner_mahasiswa')
            ->where('Kuisioner_id', $kuisionerID)
            ->exists();
    }

    public function getDataKategori($tipe, $keyword, $limit, $offset)
    {
        $query = DB::table('kategori_kuisioner');

        if (!empty($tipe) && $tipe !== 'null') {
            $query->where('Tipe', $tipe);
        }
        if (!empty($keyword) && $keyword !== 'null') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
        }

        $query->orderBy('Urut', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function countDataKategori($tipe, $keyword)
    {
        $query = DB::table('kategori_kuisioner');

        if (!empty($tipe) && $tipe !== 'null') {
            $query->where('Tipe', $tipe);
        }
        if (!empty($keyword) && $keyword !== 'null') {
            $query->where('Nama', 'like', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function cekRelasiKategori($kategoriID)
    {
        return DB::table('m_kuisioner')
            ->where('KategoriKuisionerID', $kategoriID)
            ->exists();
    }

    public function getDataTipeKategori($keyword, $limit, $offset)
    {
        $query = DB::table('tipe_kategori_kuisioner');

        if (!empty($keyword) && $keyword !== 'null') {
            $query->where('Nama', 'like', '%' . $keyword . '%')
                  ->orWhere('Kode', 'like', '%' . $keyword . '%');
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get()->map(fn($item) => (array) $item)->toArray();
    }

    public function countDataTipeKategori($keyword)
    {
        $query = DB::table('tipe_kategori_kuisioner');

        if (!empty($keyword) && $keyword !== 'null') {
            $query->where('Nama', 'like', '%' . $keyword . '%')
                  ->orWhere('Kode', 'like', '%' . $keyword . '%');
        }

        return $query->count();
    }

    public function cekRelasiTipeKategori($kode)
    {
        return DB::table('kategori_kuisioner')
            ->where('Tipe', $kode)
            ->exists();
    }

    public function getDataMax($where, $field, $table)
    {
        $query = DB::table($table);
        if ($where) {
            $query->where($where);
        }
        return (object) ['Data' => $query->max($field)];
    }
}
