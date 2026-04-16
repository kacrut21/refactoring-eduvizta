<?php

namespace App\Services;

use App\Models\AlumniInfo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AlumniInfoService
{
    public function get_info($id = 1)
    {
        return AlumniInfo::find($id);
    }

    public function save(array $inputData, $file = null)
    {
        $id = 1;
        $row = $this->get_info($id);
        $fotoLama = $inputData['foto'] ?? '';
        $whatsapp = $inputData['whatsapp'] ?? '';

        // Konversi WhatsApp: 0 -> 62
        if (str_starts_with($whatsapp, '0')) {
            $whatsapp = '62' . substr($whatsapp, 1);
        }

        // Path folder upload: CLIENT_PATH/alumni/logo
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/logo';

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $namaFoto = $fotoLama;

        if ($file) {
            // Hapus foto lama jika ada
            if ($fotoLama) {
                $oldPath = $uploadPath . '/' . $fotoLama;
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $extension = $file->getClientOriginalExtension();
            // Gunakan logo as filename basis atau Str::slug
            $aliasName = function_exists('getAlias') ? getAlias('logo') : 'logo_alumni';
            $filename = $aliasName . '_' . time() . '.' . $extension;
            
            $file->move($uploadPath, $filename);
            $namaFoto = $filename;
        }

        $input = [
            'email' => $inputData['email'] ?? '',
            'telepon' => $inputData['telepon'] ?? '',
            'fax' => $inputData['fax'] ?? '',
            'youtube' => $inputData['youtube'] ?? '',
            'twitter' => $inputData['twitter'] ?? '',
            'facebook' => $inputData['facebook'] ?? '',
            'instagram' => $inputData['instagram'] ?? '',
            'whatsapp' => $whatsapp,
            'logo' => $namaFoto,
        ];

        if ($row) {
            AlumniInfo::where('id', $id)->update($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil diperbarui.',
            ];
        } else {
            $input['id'] = $id;
            AlumniInfo::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
            ];
        }
    }
}
