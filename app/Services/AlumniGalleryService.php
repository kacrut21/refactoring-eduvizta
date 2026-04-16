<?php

namespace App\Services;

use App\Models\AlumniGallery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AlumniGalleryService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniGallery::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%");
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
        $query = AlumniGallery::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniGallery::where('id', $id)->first();
    }

    public function save($save, array $inputData, $file = null)
    {
        $id = $inputData['id'] ?? null;
        $title = $inputData['title'] ?? '';
        $fotoLama = $inputData['foto'] ?? '';
        
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/gallery';

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $namaFoto = $fotoLama;

        if ($file) {
            // Hapus foto lama jika ada update
            if ((string) $save === '2' && $fotoLama) {
                $oldPath = $uploadPath . '/' . $fotoLama;
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $extension = $file->getClientOriginalExtension();
            $aliasName = function_exists('getAlias') ? getAlias($title) : Str::slug($title);
            $filename = $aliasName . '_' . time() . '.' . $extension;
            
            $file->move($uploadPath, $filename);
            $namaFoto = $filename;
        }

        $input = [
            'title' => $title,
            'gambar' => $namaFoto,
        ];

        if ((string) $save === '1') {
            $created = AlumniGallery::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniGallery::where('id', $id)->update($input);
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
        $row = $this->get_id($id);
        if ($row) {
            if ($row->gambar) {
                $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
                $path = $clientPath . '/alumni/gallery/' . $row->gambar;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            return AlumniGallery::where('id', $id)->delete();
        }
        return false;
    }
}
