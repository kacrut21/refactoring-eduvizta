<?php

namespace App\Services;

use App\Models\AlumniPartner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AlumniPartnerService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniPartner::query();

        if ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%");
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
        $query = AlumniPartner::query();

        if ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniPartner::where('id', $id)->first();
    }

    public function save($save, array $inputData, $file = null)
    {
        $id = $inputData['id'] ?? null;
        $nama = $inputData['nama'] ?? '';
        $link = $inputData['link'] ?? '';
        $fotoLama = $inputData['foto'] ?? '';

        // Pastikan path upload valid
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/partner';
        
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $namaFoto = $fotoLama;

        if ($file) {
            // Hapus foto lama jika ada update (save=2)
            if ((string) $save === '2' && $fotoLama) {
                $oldPath = $uploadPath . '/' . $fotoLama;
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $extension = $file->getClientOriginalExtension();
            // Gunakan helper getAlias jika ada, jika tidak gunakan Str::slug
            $aliasName = function_exists('getAlias') ? getAlias($nama) : \Illuminate\Support\Str::slug($nama);
            $filename = $aliasName . '_' . time() . '.' . $extension;
            
            $file->move($uploadPath, $filename);
            $namaFoto = $filename;
        }

        $input = [
            'nama' => $nama,
            'link' => $link,
            'logo' => $namaFoto,
        ];

        if ((string) $save === '1') {
            $created = AlumniPartner::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniPartner::where('id', $id)->update($input);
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

    public function delete($checkid)
    {
        if (!is_array($checkid)) {
            $checkid = [$checkid];
        }

        foreach ($checkid as $id) {
            $row = $this->get_id($id);
            if ($row && $row->logo) {
                $path = CLIENT_PATH . '/alumni/partner/' . $row->logo;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            AlumniPartner::where('id', $id)->delete();
        }
    }
}
