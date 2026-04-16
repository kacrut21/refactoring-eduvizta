<?php

namespace App\Http\Controllers;

use App\Services\AlumniLamaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniLamaranController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniLamaranService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                $this->Create = cek_level($levelUser, 'c_alumni_lamaran', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_lamaran', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_lamaran', 'Delete');
            } else {
                $this->Create = 'Tidak';
                $this->Update = 'Tidak';
                $this->Delete = 'Tidak';
            }

            return $next($request);
        });
    }

    public function index($id)
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        $data['ID'] = $id;
        
        // Di CI3 ada pengecekan $data['row'] di index
        $data['save'] = 1;

        return view('alumni.lamaran.v_lamaran', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $idlowongan = $request->input('ID', '');
        $limit = 10;

        $jml = $this->service->count_all($idlowongan, $keyword);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $idlowongan, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['jml'] = $jml;

        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('alumni.lamaran.s_lamaran', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);
        
        return view('alumni.lamaran.d_lamaran', $data);
    }

    public function save(Request $request, $save)
    {
        $inputData = $request->all();
        $id = $inputData['id'] ?? null;

        $input = [
            'judul' => $inputData['judul'] ?? '',
            'deskripsi' => $inputData['deskripsi'] ?? '',
            'urllamaran' => $inputData['urllamaran'] ?? '',
            'status' => $inputData['status'] ?? 0,
        ];

        if ((string) $save === '1') {
            $insert_id = $this->service->add($input);
            return response()->json(['id' => $insert_id, 'status' => 'success']);
        }

        if ((string) $save === '2') {
            $this->service->edit($id, $input);
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error'], 400);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $checkid = array_unique($checkid);

        foreach ($checkid as $id) {
            $nama = get_field($id, 'alumni_tbl_lamaran', 'nama');
            log_akses('Hapus', "Menghapus Data daftar alumni Dengan Nama $nama");
            
            $this->service->delete($id);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus!'
        ]);
    }

    public function getJudul(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $checkid = array_unique($checkid);

        $hasil = '';
        $no = 1;

        foreach ($checkid as $id) {
            $idlowongan = get_field($id, 'alumni_tbl_lamaran', 'idlowongan');
            $posisi = get_field($idlowongan, 'alumni_tbl_lowongan', 'posisi');
            $nama = get_field($id, 'alumni_tbl_lamaran', 'nama');
            
            $hasil .= "<b>" . $no++ . ". $posisi - $nama</b><br>";
        }
        
        return $hasil;
    }

    public function changeStatus(Request $request, $status)
    {
        $checkid = $request->input('checkID', []);
        
        $success = 0;
        $fail = 0;

        foreach ($checkid as $id) {
            $input['status'] = $status;
            if ($this->service->edit($id, $input)) {
                $success++;
            } else {
                $fail++;
            }
        }

        if ($success > 0 && $fail == 0) {
            $res_status = 1;
            $message = "Anda telah berhasil mengubah status semua lamaran yang dipilih";
        } else if ($success > 0 && $fail > 0) {
            $res_status = 1;
            $message = "Jumlah lamaran yang berhasil diubah statusnya $success Orang.<br> Jumlah lamaran yang gagal diubah statusnya $fail Orang.";
        } else {
            $res_status = 0;
            $message = "Status lamaran yang dipilih gagal diubah";
        }

        return response()->json([
            'status' => $res_status,
            'message' => $message
        ]);
    }
}
