<?php

namespace App\Services;

use App\Models\TempatKkn;
use Illuminate\Support\Facades\DB;

class TempatKknService
{
    public function get_data($limit, $offset, $keyword = '', $TahunID = '', $StatusPublish = '')
    {
        $query = $this->baseQuery($keyword, $TahunID, $StatusPublish)
            ->orderBy('tempat_kkn.Nama', 'ASC')
            ->orderBy('dosen.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);

            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function count_all($keyword = '', $TahunID = '', $StatusPublish = '')
    {
        return $this->baseCountQuery($keyword, $TahunID, $StatusPublish)->count();
    }

    public function get_id($id)
    {
        return TempatKkn::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return TempatKkn::create($data);
    }

    public function edit($id, array $data)
    {
        return TempatKkn::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return TempatKkn::where('ID', $id)->delete();
    }

    public function findDuplicate($tahunID, $nama, $dosenID, $id = '')
    {
        return DB::table('tempat_kkn')
            ->select('ID', 'Nama')
            ->where('TahunID', $tahunID)
            ->where('Nama', $nama)
            ->where('DosenID', $dosenID)
            ->where('ID', '!=', $id)
            ->first();
    }

    public function updateStatus($id, $status)
    {
        return DB::table('tempat_kkn')->where('ID', $id)->update(['StatusPublish' => $status]);
    }

    public function getTahunOptions()
    {
        return DB::table('tahun')->orderBy('Nama', 'ASC')->get();
    }

    public function getDosenOptions()
    {
        return DB::table('dosen')->orderBy('Nama', 'ASC')->get();
    }

    protected function baseQuery($keyword = '', $TahunID = '', $StatusPublish = '')
    {
        $query = DB::table('tempat_kkn')
            ->join('dosen', 'dosen.ID', '=', 'tempat_kkn.DosenID')
            ->select([
                'tempat_kkn.*',
                'dosen.NIDN',
                'dosen.Nama as NamaDosen',
            ]);

        if ($keyword) {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('tempat_kkn.Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('dosen.Nama', 'like', '%' . $keyword . '%');
            });
        }

        if ($TahunID) {
            $query->where('tempat_kkn.TahunID', $TahunID);
        }

        if ($StatusPublish) {
            $val = ($StatusPublish === 'on') ? 1 : 0;
            $query->where('tempat_kkn.StatusPublish', $val);
        }

        return $query;
    }

    protected function baseCountQuery($keyword = '', $TahunID = '', $StatusPublish = '')
    {
        $query = DB::table('tempat_kkn')
            ->join('dosen', 'dosen.ID', '=', 'tempat_kkn.DosenID')
            ->select('tempat_kkn.ID');

        if ($keyword) {
            $query->where(function ($builder) use ($keyword) {
                $builder->orWhere('tempat_kkn.Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('dosen.Nama', 'like', '%' . $keyword . '%');
            });
        }

        if ($TahunID) {
            $query->where('tempat_kkn.TahunID', $TahunID);
        }

        if ($StatusPublish) {
            $val = ($StatusPublish === 'on') ? 1 : 0;
            $query->where('tempat_kkn.StatusPublish', $val);
        }

        return $query;
    }
}
