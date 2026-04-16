<?php

namespace App\Services;

use App\Models\AlumniVideo;
use Illuminate\Support\Facades\DB;

class AlumniVideoService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniVideo::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($limit !== null && $limit !== '') {
            $query->take((int) $limit);
            if ($offset !== null && $offset !== '') {
                $query->skip((int) $offset);
            }
        }

        return $query->get();
    }

    public function count_all($keyword = '')
    {
        $query = AlumniVideo::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniVideo::where('id', $id)->first();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['id'] ?? null;
        
        $input = [
            'judul' => $inputData['judul'] ?? '',
            'deskripsi' => $inputData['deskripsi'] ?? '',
            'urlvideo' => $inputData['urlvideo'] ?? '',
            'status' => $inputData['status'] ?? 0,
        ];

        if ((string) $save === '1') {
            $created = AlumniVideo::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniVideo::where('id', $id)->update($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil diperbarui.',
                'id' => $id,
            ];
        }

        return [
            'status' => 'error',
            'message' => 'Operasi tidak dikenali.',
        ];
    }

    public function delete($id)
    {
        return AlumniVideo::where('id', $id)->delete();
    }
}
