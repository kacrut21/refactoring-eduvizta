<?php

namespace App\Services;

use App\Models\AlumniKanal;
use App\Models\AlumniSubkanal;
use App\Models\AlumniChildsubkanal;
use Illuminate\Support\Facades\DB;

class AlumniMenuService
{
    /* --- KANAL METHODS --- */
    public function get_kanal($limit = null, $offset = null, $keyword = '', $sort = 0)
    {
        $query = AlumniKanal::query();
        if ($keyword) {
            $query->where('namamenu', 'like', "%{$keyword}%");
        }
        if ($sort == 1) {
            $query->orderBy('urutan', 'ASC');
        }
        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }
        return $query->get();
    }

    public function count_kanal($keyword = '')
    {
        $query = AlumniKanal::query();
        if ($keyword) {
            $query->where('namamenu', 'like', "%{$keyword}%");
        }
        return $query->count();
    }

    public function get_id_kanal($id)
    {
        return AlumniKanal::find($id);
    }

    public function save_kanal($save, array $inputData)
    {
        $id = $inputData['id'] ?? null;
        $input = [
            'namamenu' => $inputData['namamenu'] ?? '',
            'link' => $inputData['link'] ?? '',
            'icon' => $inputData['icon'] ?? '',
            'url' => $inputData['url'] ?? '',
            'status' => $inputData['status'] ?? 0,
            'megamenu' => $inputData['megamenu'] ?? 0,
        ];

        if ((string) $save === '1') {
            $created = AlumniKanal::create($input);
            return ['status' => 'success', 'message' => 'Data berhasil disimpan.', 'id' => $created->id];
        }
        if ((string) $save === '2') {
            AlumniKanal::where('id', $id)->update($input);
            return ['status' => 'success', 'message' => 'Data berhasil diperbarui.', 'id' => $id];
        }
        return ['status' => 'error', 'message' => 'Operasi tidak dikenali.'];
    }

    public function delete_kanal($id)
    {
        return AlumniKanal::where('id', $id)->delete();
    }

    public function save_sort_kanal($urut_menu)
    {
        if (is_array($urut_menu)) {
            foreach ($urut_menu as $index => $id) {
                if ($id) {
                    AlumniKanal::where('id', $id)->update(['urutan' => $index]);
                }
            }
        }
    }

    /* --- SUBKANAL METHODS --- */
    public function get_subkanal($idkanal, $limit = null, $offset = null, $keyword = '')
    {
        $query = AlumniSubkanal::where('idkanal', $idkanal);
        if ($keyword) {
            $query->where('namamenu', 'like', "%{$keyword}%");
        }
        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }
        return $query->get();
    }

    public function count_subkanal($idkanal, $keyword = '')
    {
        $query = AlumniSubkanal::where('idkanal', $idkanal);
        if ($keyword) {
            $query->where('namamenu', 'like', "%{$keyword}%");
        }
        return $query->count();
    }

    public function get_id_subkanal($id)
    {
        return AlumniSubkanal::find($id);
    }

    public function save_subkanal($save, array $inputData)
    {
        $id = $inputData['id'] ?? null;
        $input = [
            'idkanal' => $inputData['idkanal'] ?? null,
            'namamenu' => $inputData['namamenu'] ?? '',
            'link' => $inputData['link'] ?? '',
            'url' => $inputData['url'] ?? '',
            'status' => $inputData['status'] ?? 0,
        ];

        if ((string) $save === '1') {
            $created = AlumniSubkanal::create($input);
            return ['status' => 'success', 'message' => 'Data berhasil disimpan.', 'id' => $created->id];
        }
        if ((string) $save === '2') {
            AlumniSubkanal::where('id', $id)->update($input);
            return ['status' => 'success', 'message' => 'Data berhasil diperbarui.', 'id' => $id];
        }
        return ['status' => 'error', 'message' => 'Operasi tidak dikenali.'];
    }

    public function delete_subkanal($id)
    {
        return AlumniSubkanal::where('id', $id)->delete();
    }

    /* --- CHILDSUBKANAL METHODS --- */
    public function get_childsubkanal($idsubkanal, $limit = null, $offset = null, $keyword = '')
    {
        $query = AlumniChildsubkanal::where('idsubkanal', $idsubkanal);
        if ($keyword) {
            $query->where('namamenu', 'like', "%{$keyword}%");
        }
        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }
        return $query->get();
    }

    public function count_childsubkanal($idsubkanal, $keyword = '')
    {
        $query = AlumniChildsubkanal::where('idsubkanal', $idsubkanal);
        if ($keyword) {
            $query->where('namamenu', 'like', "%{$keyword}%");
        }
        return $query->count();
    }

    public function get_id_childsubkanal($id)
    {
        return AlumniChildsubkanal::find($id);
    }

    public function save_childsubkanal($save, array $inputData)
    {
        $id = $inputData['id'] ?? null;
        $input = [
            'idsubkanal' => $inputData['idsubkanal'] ?? null,
            'namamenu' => $inputData['namamenu'] ?? '',
            'link' => $inputData['link'] ?? '',
            'url' => $inputData['url'] ?? '',
            'status' => $inputData['status'] ?? 0,
        ];

        if ((string) $save === '1') {
            $created = AlumniChildsubkanal::create($input);
            return ['status' => 'success', 'message' => 'Data berhasil disimpan.', 'id' => $created->id];
        }
        if ((string) $save === '2') {
            AlumniChildsubkanal::where('id', $id)->update($input);
            return ['status' => 'success', 'message' => 'Data berhasil diperbarui.', 'id' => $id];
        }
        return ['status' => 'error', 'message' => 'Operasi tidak dikenali.'];
    }

    public function delete_childsubkanal($id)
    {
        return AlumniChildsubkanal::where('id', $id)->delete();
    }
}
