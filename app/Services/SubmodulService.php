<?php

namespace App\Services;

use App\Models\Submodul;
use Illuminate\Support\Facades\DB;

class SubmodulService
{
    public function get_data($limit, $offset, $modulID = '', $keyword = '')
    {
        $query = Submodul::query()
            ->leftJoin('modul', 'submodul.ModulID', '=', 'modul.ID')
            ->leftJoin('modulgrup', 'modul.MdlGrpID', '=', 'modulgrup.ID')
            ->leftJoin('mastermodul', 'modulgrup.MasterModulID', '=', 'mastermodul.ID')
            ->leftJoin('akses', 'modul.AksesID', '=', 'akses.ID')
            ->select(
                'submodul.*',
                'modul.Nama as NamaModul',
                'modul.Icon as IconModul',
                'modul.AksesID as AksesID',
                'modulgrup.Nama as NamaGroup',
                'mastermodul.Nama as NamaMaster',
                'akses.Nama as NamaAkses'
            );

        if ($modulID !== null && $modulID !== '') {
            $query->where('submodul.ModulID', $modulID);
        }

        if ($keyword) {
            $query->where('submodul.Nama', 'like', "%{$keyword}%");
        }

        $query->orderBy('submodul.ModulID', 'ASC')
            ->orderBy('submodul.Nama', 'ASC');

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
        }

        if ($offset !== null && $offset !== '') {
            $query->skip((int) $offset);
        }

        return $query->get();
    }

    public function count_all($modulID = '', $keyword = '')
    {
        $query = Submodul::query();

        if ($modulID !== null && $modulID !== '') {
            $query->where('ModulID', $modulID);
        }

        if ($keyword) {
            $query->where('Nama', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return Submodul::where('ID', $id)->first();
    }

    public function get_modul_options()
    {
        return DB::table('modul')
            ->join('modulgrup', 'modul.MdlGrpID', '=', 'modulgrup.ID')
            ->join('mastermodul', 'modulgrup.MasterModulID', '=', 'mastermodul.ID')
            ->select(
                'modul.ID',
                'modul.Nama as NamaModul',
                'modul.Urut as UrutModul',
                'modulgrup.Nama as NamaModulGrup',
                'modulgrup.Urut as UrutModulGrup',
                'mastermodul.Nama as NamaMasterModul',
                'mastermodul.Urut as UrutMasterModul'
            )
            ->orderBy('mastermodul.Urut', 'ASC')
            ->orderBy('mastermodul.Nama', 'ASC')
            ->orderBy('modulgrup.Urut', 'ASC')
            ->orderBy('modulgrup.Nama', 'ASC')
            ->orderBy('modul.Urut', 'ASC')
            ->orderBy('modul.Nama', 'ASC')
            ->get();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['ID'] ?? null;
        $nama = $inputData['Nama'] ?? '';
        $modulID = $inputData['ModulID'] ?? '';
        $script = $inputData['Script'] ?? '';

        $input = [
            'ModulID' => $modulID,
            'Nama' => $nama,
            'Script' => $script,
            'Urut' => $inputData['Urut'] ?? '',
            'Author' => $inputData['Author'] ?? '',
            'Keyword' => $inputData['Keyword'] ?? '',
        ];

        $cek = DB::table('submodul')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->where('ModulID', $modulID)
            ->where('Script', $script)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();

        if ($cek && $cek->ID) {
            return [
                'status' => false,
                'message' => 'Nama sub modul dengan script yang sama pada modul ini sudah digunakan.',
            ];
        }

        if ((string) $save === '1') {
            $created = Submodul::create($input);

            return [
                'status' => true,
                'message' => 'Data berhasil disimpan.',
                'id' => $created->ID,
            ];
        }

        Submodul::where('ID', $id)->update($input);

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
            Submodul::where('ID', $id)->delete();
        }
    }
}
