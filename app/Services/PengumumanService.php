<?php

namespace App\Services;

use App\Models\Pengumuman;
use Illuminate\Support\Facades\DB;

class PengumumanService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = Pengumuman::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('perihal', 'like', '%' . $keyword . '%')
                    ->orWhere('keterangan', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('Tanggal', 'like', '%' . $keyword . '%')
                    ->orWhere('TanggalExpire', 'like', '%' . $keyword . '%');
            });
        }

        $query->orderBy('TanggalInput', 'DESC')->orderBy('ID', 'DESC');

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
        $query = Pengumuman::query();

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('perihal', 'like', '%' . $keyword . '%')
                    ->orWhere('keterangan', 'like', '%' . $keyword . '%')
                    ->orWhere('Nama', 'like', '%' . $keyword . '%')
                    ->orWhere('Tanggal', 'like', '%' . $keyword . '%')
                    ->orWhere('TanggalExpire', 'like', '%' . $keyword . '%');
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Pengumuman::where('ID', $id)->first();
    }

    public function add(array $data)
    {
        return Pengumuman::create($data);
    }

    public function edit($id, array $data)
    {
        return Pengumuman::where('ID', $id)->update($data);
    }

    public function delete($id)
    {
        return Pengumuman::where('ID', $id)->delete();
    }

    public function get_tipeuser_options()
    {
        return DB::table('tipeuser')
            ->orderBy('Nama', 'ASC')
            ->get();
    }

    public function get_data_gcm($tabelUserId)
    {
        return DB::table('user')
            ->join('registrasi_gcm', 'registrasi_gcm.user_id', '=', 'user.ID')
            ->where('user.TabelUserID', $tabelUserId)
            ->select([
                'registrasi_gcm.kode_gcm as KodeGCM',
                'registrasi_gcm.tipe_device as TipeDevice',
            ])
            ->get();
    }

    public function get_user_by_entity($entityId, $tabelUserId)
    {
        return DB::table('user')
            ->where('EntityID', $entityId)
            ->where('TabelUserID', $tabelUserId)
            ->first();
    }

    public function get_gcm_by_user($userId)
    {
        return DB::table('registrasi_gcm')
            ->where('user_id', $userId)
            ->first();
    }
}
