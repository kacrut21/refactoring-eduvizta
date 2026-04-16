<?php

namespace App\Services;

use App\Models\AlumniPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AlumniPageService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniPage::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('namamenu', 'like', "%{$keyword}%")
                  ->orWhere('isi', 'like', "%{$keyword}%");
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
        $query = AlumniPage::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('namamenu', 'like', "%{$keyword}%")
                  ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniPage::where('id', $id)->first();
    }

    public function save($save, array $inputData)
    {
        $id = $inputData['id'] ?? null;

        $input = [
            'namamenu' => $inputData['namamenu'] ?? '',
            'isi' => $inputData['isi'] ?? '',
            'link' => $inputData['link'] ?? '',
            'status' => $inputData['status'] ?? 0,
        ];

        if ((string) $save === '1') {
            $created = AlumniPage::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniPage::where('id', $id)->update($input);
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
        return AlumniPage::where('id', $id)->delete();
    }

    public function upload_file($file)
    {
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/page/detail';

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = 'page_editor_' . time() . '_' . uniqid() . '.' . $extension;
        
        $file->move($uploadPath, $filename);

        $clientHost = defined('CLIENT_HOST') ? CLIENT_HOST : url('/dev');
        return [
            'location' => $clientHost . '/alumni/page/detail/' . $filename
        ];
    }
}
