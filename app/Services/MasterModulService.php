<?php

namespace App\Services;

use App\Models\MasterModul;
use Illuminate\Support\Facades\DB;

class MasterModulService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = MasterModul::query();

        if ($keyword) {
            $query->where('Nama', 'like', "%{$keyword}%");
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
        $query = MasterModul::query();

        if ($keyword) {
            $query->where('Nama', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return MasterModul::where('ID', $id)->first();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['ID'] ?? null;
        $nama = $inputData['Nama'] ?? '';
        $urut = $inputData['Urut'] ?? '';

        $input = [
            'Urut' => $urut,
            'Nama' => $nama,
        ];

        $cek = DB::table('mastermodul')
            ->select('ID', 'Nama')
            ->where('Nama', $nama)
            ->when($id, function ($query) use ($id) {
                $query->where('ID', '!=', $id);
            })
            ->first();

        if ($cek && $cek->ID) {
            return [
                'status' => false,
                'message' => 'Nama master modul sudah digunakan.',
            ];
        }

        if ((string) $save === '1') {
            $created = MasterModul::create($input);

            return [
                'status' => true,
                'message' => 'Data berhasil disimpan.',
                'id' => $created->ID,
            ];
        }

        MasterModul::where('ID', $id)->update($input);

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
            MasterModul::where('ID', $id)->delete();
        }
    }
}
