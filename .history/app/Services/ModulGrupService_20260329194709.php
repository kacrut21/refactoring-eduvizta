<?php

namespace App\Services;

use App\Models\ModulGrup;
use Illuminate\Support\Facades\DB;

class ModulGrupService
{
    public function get_data($limit, $offset, $masterModulID = '', $keyword = '')
    {
        $query = ModulGrup::query();

        if ($keyword) {
            $query->where('Nama', 'like', "%{$keyword}%");
        }

        if ($masterModulID !== null && $masterModulID !== '') {
            $query->where('MasterModulID', $masterModulID);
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

    public function count_all($masterModulID = '', $keyword = '')
    {
        $query = ModulGrup::query();

        if ($keyword) {
            $query->where('Nama', 'like', "%{$keyword}%");
        }

        if ($masterModulID !== null && $masterModulID !== '') {
            $query->where('MasterModulID', $masterModulID);
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return ModulGrup::where('ID', $id)->first();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['ID'] ?? null;
        $nama = $inputData['Nama'] ?? '';
        $masterModulID = $inputData['MasterModulID'] ?? '';

        $input = [
            'Nama' => $nama,
            'Ikon' => $inputData['Ikon'] ?? '',
            'Urut' => $inputData['Urut'] ?? '',
            'AksesID' => $inputData['AksesID'] ?? '',
            'MasterModulID' => $masterModulID,
            'Script' => $inputData['Script'] ?? '',
            'Keterangan' => $inputData['Keterangan'] ?? '',
        ];

        $cek = DB::table('modulgrup')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->where('MasterModulID', $masterModulID)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();

        if ($cek && $cek->ID) {
            return [
                'status' => false,
                'message' => 'Nama grup modul pada master modul ini sudah digunakan.',
            ];
        }

        if ((string) $save === '1') {
            $created = ModulGrup::create($input);

            return [
                'status' => true,
                'message' => 'Data berhasil disimpan.',
                'id' => $created->ID,
            ];
        }

        ModulGrup::where('ID', $id)->update($input);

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
            ModulGrup::where('ID', $id)->delete();
        }
    }
}
