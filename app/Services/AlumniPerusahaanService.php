<?php

namespace App\Services;

use App\Models\AlumniPerusahaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AlumniPerusahaanService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniPerusahaan::query();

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
        $query = AlumniPerusahaan::query();

        if ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%");
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniPerusahaan::where('id', $id)->first();
    }

    public function getMaxID()
    {
        $maxID = AlumniPerusahaan::max('id');
        return $maxID ? $maxID + 1 : 1;
    }

    public function save($save, array $inputData, $file = null)
    {
        $id = $inputData['id'] ?? null;
        $nama = $inputData['nama'] ?? '';
        $fotoLama = $inputData['foto'] ?? '';
        $password = $inputData['password'] ?? null;

        // Path folder upload sesuai logika CI3: CLIENT_PATH/alumni/perusahaan/{id}/foto
        $targetId = $id ?: $this->getMaxID();
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/perusahaan/' . $targetId . '/foto';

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
            $aliasName = function_exists('getAlias') ? getAlias($nama) : \Illuminate\Support\Str::slug($nama);
            $filename = $aliasName . '_' . time() . '.' . $extension;
            
            $file->move($uploadPath, $filename);
            $namaFoto = $filename;
        }

        $input = [
            'nama' => $nama,
            'alamat' => $inputData['alamat'] ?? '',
            'kota' => $inputData['kota'] ?? '',
            'namauser' => $inputData['namauser'] ?? '',
            'jabatanuser' => $inputData['jabatanuser'] ?? '',
            'telepon' => $inputData['telepon'] ?? '',
            'email' => $inputData['email'] ?? '',
            'status' => 1,
            'logo' => $namaFoto,
        ];

        if ($password) {
            $input['password'] = md5($password); // Mengikuti md5 dari CI3
        }

        if ((string) $save === '1') {
            $created = AlumniPerusahaan::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniPerusahaan::where('id', $id)->update($input);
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
            if ($row->logo) {
                $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
                $path = $clientPath . '/alumni/perusahaan/' . $id . '/foto/' . $row->logo;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            return AlumniPerusahaan::where('id', $id)->delete();
        }
        return false;
    }

    public function updateStatus($id, $status)
    {
        return AlumniPerusahaan::where('id', $id)->update(['status' => $status]);
    }
}
