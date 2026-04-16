<?php

namespace App\Http\Controllers;

use App\Services\AlumniVideoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniVideoController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniVideoService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                // Key level sesuai CI3: c_alumni_video
                $this->Create = cek_level($levelUser, 'c_alumni_video', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_video', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_video', 'Delete');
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

        return view('alumni.setting_content.video.v_video', $data);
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

        return view('alumni.setting_content.video.s_video', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        return view('alumni.setting_content.video.f_video', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);

        return view('alumni.setting_content.video.f_video', $data);
    }

    public function save(Request $request, $save)
    {
        $input = $request->all();
        $result = $this->service->save($save, $input);

        if ($result['status'] !== 'success') {
            return response()->json($result, 422);
        }

        $judul = $request->input('judul', '');
        $id = $request->input('id', $result['id'] ?? null);

        if ((string) $save === '1') {
            logs("Menambah data video $judul pada tabel alumni_tbl_video");
        }

        if ((string) $save === '2' && $id) {
            $judulLama = function_exists('get_field') ? get_field($id, 'alumni_tbl_video', 'judul') : $judul;
            logs("Mengubah data video $judulLama menjadi $judul pada tabel alumni_tbl_video");
        }

        return response()->json($result);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $checkid = array_unique($checkid);

        foreach ($checkid as $id) {
            $judul = function_exists('get_field') ? get_field($id, 'alumni_tbl_video', 'judul') : $id;
            log_akses('Hapus', "Menghapus Data Video Alumni Dengan Judul $judul");
            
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
            $judul = function_exists('get_field') ? get_field($id, 'alumni_tbl_video', 'judul') : $id;
            $hasil .= "<b>" . $no++ . ". $judul</b><br>";
        }
        
        return $hasil;
    }
}
