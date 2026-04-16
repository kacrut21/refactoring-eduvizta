<?php

namespace App\Http\Controllers;

use App\Services\AlumniPerusahaanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniPerusahaanController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniPerusahaanService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                // Menggunakan c_alumni_perusahaan sesuai key di database/level
                $this->Create = cek_level($levelUser, 'c_alumni_perusahaan', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_perusahaan', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_perusahaan', 'Delete');
            } else {
                $this->Create = 'Tidak';
                $this->Update = 'Tidak';
                $this->Delete = 'Tidak';
            }

            return $next($request);
        });
    }

    public function index()
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        $data['save'] = 1;

        return view('alumni.perusahaan.v_perusahaan', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_all($keyword);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('alumni.perusahaan.s_perusahaan', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        return view('alumni.perusahaan.f_perusahaan', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);

        return view('alumni.perusahaan.f_perusahaan', $data);
    }

    public function save(Request $request, $save)
    {
        $input = $request->all();
        $file = $request->file('gambar');

        $result = $this->service->save($save, $input, $file);

        if ($result['status'] !== 'success') {
            return response()->json($result, 422);
        }

        $nama = $request->input('nama', '');
        $id = $request->input('id', $result['id'] ?? null);

        if ((string) $save === '1') {
            logs("Menambah data $nama pada tabel alumni_tbl_perusahaan");
        }

        if ((string) $save === '2' && $id) {
            $namaLama = function_exists('get_field') ? get_field($id, 'alumni_tbl_perusahaan', 'nama') : $nama;
            logs("Mengubah data $namaLama menjadi $nama pada tabel alumni_tbl_perusahaan");
        }

        return response()->json($result);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $checkid = array_unique($checkid);

        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_perusahaan', 'nama') : $id;
            log_akses('Hapus', "Menghapus Data perusahaan Alumni Dengan Nama $nama");
            
            $this->service->delete($id);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus!'
        ]);
    }

    public function updateStatus(Request $request)
    {
        $id = $request->input('ID');
        $status = $request->input('status');

        $this->service->updateStatus($id, $status);
        
        return response()->json(['status' => 'success']);
    }

    public function getJudul(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $checkid = array_unique($checkid);

        $hasil = '';
        $no = 1;

        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_perusahaan', 'nama') : $id;
            $hasil .= "<b>" . $no++ . ". $nama</b><br>";
        }
        
        return $hasil;
    }
}
