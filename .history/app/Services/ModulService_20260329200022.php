<?php

namespace App\Services;

use App\Models\Modul;
use Illuminate\Support\Facades\DB;

class ModulService
{
    public function get_data($limit, $offset, $mdlGrpID = '', $keyword = '')
    {
        $query = Modul::query()
            ->leftJoin('modulgrup', 'modul.MdlGrpID', '=', 'modulgrup.ID')
            ->leftJoin('mastermodul', 'modulgrup.MasterModulID', '=', 'mastermodul.ID')
            ->leftJoin('akses', 'modul.AksesID', '=', 'akses.ID')
            ->select(
                'modul.*',
                'modulgrup.Nama as NamaGroup',
                'mastermodul.Nama as NamaMaster',
                'akses.Nama as NamaAkses'
            );

        if ($mdlGrpID !== null && $mdlGrpID !== '') {
            $query->where('modul.MdlGrpID', $mdlGrpID);
        }

        if ($keyword) {
            $query->where('modul.Nama', 'like', "%{$keyword}%");
        }

        $query->orderBy('modul.MdlGrpID', 'ASC')
            ->orderBy('modul.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function count_all($mdlGrpID = '', $keyword = '')
    {
        $query = Modul::query();

        if ($mdlGrpID !== null && $mdlGrpID !== '') {
            $query->where('MdlGrpID', $mdlGrpID);
        }

        if ($keyword) {
            $query->where('Nama', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Modul::where('ID', $id)->first();
    }

    public function get_group_options()
    {
        return DB::table('modulgrup')
            ->join('mastermodul', 'modulgrup.MasterModulID', '=', 'mastermodul.ID')
            ->select(
                'modulgrup.ID',
                'modulgrup.Nama as NamaModulGrup',
                'mastermodul.Nama as NamaMasterModul',
                'mastermodul.Urut as UrutMaster',
                'modulgrup.Urut as UrutModulGrup'
            )
            ->orderBy('mastermodul.Urut', 'ASC')
            ->orderBy('mastermodul.Nama', 'ASC')
            ->orderBy('modulgrup.Urut', 'ASC')
            ->orderBy('modulgrup.Nama', 'ASC')
            ->get();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['ID'] ?? null;
        $nama = $inputData['Nama'] ?? '';
        $mdlGrpID = $inputData['MdlGrpID'] ?? '';

        $input = [
            'Icon' => $inputData['Icon'] ?? '',
            'MdlGrpID' => $mdlGrpID,
            'Nama' => $nama,
            'Script' => $inputData['Script'] ?? '',
            'Urut' => $inputData['Urut'] ?? '',
            'AksesID' => $inputData['AksesID'] ?? '',
            'Author' => $inputData['Author'] ?? '',
            'Keyword' => $inputData['Keyword'] ?? '',
        ];

        $cek = DB::table('modul')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->where('MdlGrpID', $mdlGrpID)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();

        if ($cek && $cek->ID) {
            return [
                'status' => false,
                'message' => 'Nama modul pada grup modul ini sudah digunakan.',
            ];
        }

        if ((string) $save === '1') {
            $created = Modul::create($input);

            return [
                'status' => true,
                'message' => 'Data berhasil disimpan.',
                'id' => $created->ID,
            ];
        }

        Modul::where('ID', $id)->update($input);

        return [
            'status' => true,
            'message' => 'Data berhasil disimpan.',
            'id' => $id,
        ];
    }

    public function delete($checkid)
    {
        if (!is_array($checkid)) {
            return;
        }

        foreach ($checkid as $id) {
            Modul::where('ID', $id)->delete();
        }
    }
}
