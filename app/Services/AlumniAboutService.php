<?php

namespace App\Services;

use App\Models\AlumniAbout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AlumniAboutService
{
    public function get_data()
    {
        return AlumniAbout::first();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['id'] ?? null;
        $about = $inputData['about'] ?? '';

        $input = [
            'about' => $about,
        ];

        if ((string) $save === '1') {
            $created = AlumniAbout::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniAbout::where('id', $id)->update($input);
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

    public function upload_file($file)
    {
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/about';

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = 'about_' . time() . '_' . uniqid() . '.' . $extension;
        
        $file->move($uploadPath, $filename);

        $clientHost = defined('CLIENT_HOST') ? CLIENT_HOST : url('/dev');
        return [
            'location' => $clientHost . '/alumni/about/' . $filename
        ];
    }
}
