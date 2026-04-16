<?php

namespace App\Services;

use App\Models\AlumniAgenda;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AlumniAgendaService
{
    public function get_data($limit, $offset, $keyword = '')
    {
        $query = AlumniAgenda::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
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
        $query = AlumniAgenda::query();

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }

        return $query->count();
    }

    public function get_id($id)
    {
        return AlumniAgenda::where('id', $id)->first();
    }

    public function save($save, array $inputData, $file = null)
    {
        $id = $inputData['id'] ?? null;
        $judul = $inputData['judul'] ?? '';
        $fotoLama = $inputData['foto'] ?? '';
        
        // Konversi Tanggal d/m/Y ke Y-m-d
        $tanggal = $inputData['tanggal'] ?? date('d/m/Y');
        $dateParts = explode('/', $tanggal);
        if (count($dateParts) == 3) {
            $tanggalFormatted = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
        } else {
            $tanggalFormatted = date('Y-m-d');
        }

        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/agenda';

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
            'alias' => function_exists('getAlias') ? getAlias($judul) : Str::slug($judul),
            'isi' => $inputData['isi'] ?? '',
            'tanggal' => $tanggalFormatted,
            'waktu' => $inputData['waktu'] ?? '',
            'tempat' => $inputData['tempat'] ?? '',
            'publish' => $inputData['publish'] ?? 0,
            'metatitle' => $inputData['metatitle'] ?? '',
            'metakeywords' => $inputData['metakeywords'] ?? '',
            'metadescription' => $inputData['metadescription'] ?? '',
            'gambar' => $namaFoto,
        ];

        if ((string) $save === '1') {
            $created = AlumniAgenda::create($input);
            return [
                'status' => 'success',
                'message' => 'Data berhasil disimpan.',
                'id' => $created->id,
            ];
        }

        if ((string) $save === '2') {
            AlumniAgenda::where('id', $id)->update($input);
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
                $path = $clientPath . '/alumni/agenda/' . $row->gambar;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            return AlumniAgenda::where('id', $id)->delete();
        }
        return false;
    }

    public function upload_file($file)
    {
        $clientPath = defined('CLIENT_PATH') ? CLIENT_PATH : public_path('dev');
        $uploadPath = $clientPath . '/alumni/agenda';

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = 'agenda_editor_' . time() . '_' . uniqid() . '.' . $extension;
        
        $file->move($uploadPath, $filename);

        $clientHost = defined('CLIENT_HOST') ? CLIENT_HOST : url('/dev');
        return [
            'location' => $clientHost . '/alumni/agenda/' . $filename
        ];
    }
}
