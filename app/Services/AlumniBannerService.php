<?php

namespace App\Services;

use App\Models\AlumniBanner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AlumniBannerService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniBanner::query();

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
        $query = AlumniBanner::query();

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
        return AlumniBanner::where('id', $id)->first();
    }

    public function save($save, array $inputData, $file = null)
    {
        $id = $inputData['id'] ?? null;
        $judul = $inputData['judul'] ?? '';
        $fotoLama = $inputData['foto'] ?? '';

        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/banner';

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
            $aliasName = function_exists('getAlias') ? getAlias($judul) : Str::slug($judul);
            $filename = $aliasName . '_' . time() . '.' . $extension;
            
            $file->move($uploadPath, $filename);
            $namaFoto = $filename;
        }

        $input = [
            'judul' => $judul,
            'deskripsi' => $inputData['deskripsi'] ?? '',
            'link' => $inputData['link'] ?? '',
            'status' => $inputData['status'] ?? 0,
            'image' => $namaFoto,
        ];

        if ((string) $save === '1') {
            $created = AlumniBanner::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniBanner::where('id', $id)->update($input);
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
            if ($row->image) {
                $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
                $path = $clientPath . '/alumni/banner/' . $row->image;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            return AlumniBanner::where('id', $id)->delete();
        }
        return false;
    }
}
