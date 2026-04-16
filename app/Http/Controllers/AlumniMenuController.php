<?php

namespace App\Http\Controllers;

use App\Services\AlumniMenuService;
use App\Models\AlumniPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniMenuController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniMenuService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                // Key level sesuai CI3: c_alumni_menu
                $this->Create = cek_level($levelUser, 'c_alumni_menu', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_menu', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_menu', 'Delete');
            } else {
                $this->Create = 'Tidak';
                $this->Update = 'Tidak';
                $this->Delete = 'Tidak';
            }

            return $next($request);
        });
    }

    /* --- KANAL (MENU UTAMA) --- */
    public function index()
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        $data['save'] = 1;

        return view('alumni.setting_content.kanal.v_kanal', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_kanal($keyword);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_kanal($limit, $offset, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('alumni.setting_content.kanal.s_kanal', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        $data['page'] = AlumniPage::all(); // Mengganti model CI3 dengan Eloquent
        return view('alumni.setting_content.kanal.f_kanal', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['page'] = AlumniPage::all();
        $data['row'] = $this->service->get_id_kanal($id);

        return view('alumni.setting_content.kanal.f_kanal', $data);
    }

    public function save(Request $request, $save)
    {
        $input = $request->all();
        $result = $this->service->save_kanal($save, $input);

        if ($result['status'] !== 'success') {
            return response()->json($result, 422);
        }

        $nama = $request->input('namamenu', '');
        if ((string) $save === '1') logs("Menambah data kanal alumni $nama");
        if ((string) $save === '2') logs("Mengubah data kanal alumni $nama");

        return response()->json($result);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_kanal', 'namamenu') : $id;
            log_akses('Hapus', "Menghapus Data Kanal Alumni Dengan Nama $nama");
            $this->service->delete_kanal($id);
        }
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus!']);
    }

    public function getJudul(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $hasil = ''; $no = 1;
        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_kanal', 'namamenu') : $id;
            $hasil .= "<b>" . $no++ . ". $nama</b><br>";
        }
        return $hasil;
    }

    public function sort()
    {
        $data['query'] = $this->service->get_kanal(null, null, '', 1);
        $data['Update'] = $this->Update;
        return view('alumni.setting_content.kanal.sort_kanal', $data);
    }

    public function save_sort(Request $request)
    {
        $urut_menu = $request->input('data_urut');
        $this->service->save_sort_kanal($urut_menu);
        return response()->json(['status' => 'success']);
    }

    /* --- SUBKANAL (SUB MENU LEVEL 1) --- */
    public function submenu($id)
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        $data['ID'] = $id;
        return view('alumni.setting_content.subkanal.v_subkanal', $data);
    }

    public function search_submenu(Request $request, $offset = 0)
    {
        $idkanal = $request->input('ID');
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_subkanal($idkanal, $keyword);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_subkanal($idkanal, $limit, $offset, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('alumni.setting_content.subkanal.s_subkanal', $data);
    }

    public function submenu_add($idkanal)
    {
        $data['save'] = 1;
        $data['idkanal'] = $idkanal;
        $data['page'] = AlumniPage::all();
        return view('alumni.setting_content.subkanal.f_subkanal', $data);
    }

    public function submenu_view($idkanal, $id)
    {
        $data['save'] = 2;
        $data['idkanal'] = $idkanal;
        $data['page'] = AlumniPage::all();
        $data['row'] = $this->service->get_id_subkanal($id);
        return view('alumni.setting_content.subkanal.f_subkanal', $data);
    }

    public function submenu_save(Request $request, $save)
    {
        $input = $request->all();
        $result = $this->service->save_subkanal($save, $input);
        return response()->json($result);
    }

    public function submenu_delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        foreach ($checkid as $id) {
            $this->service->delete_subkanal($id);
        }
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus!']);
    }

    public function submenu_getJudul(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $hasil = ''; $no = 1;
        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_subkanal', 'namamenu') : $id;
            $hasil .= "<b>" . $no++ . ". $nama</b><br>";
        }
        return $hasil;
    }

    /* --- CHILDSUBKANAL (SUB MENU LEVEL 2) --- */
    public function childsubmenu($id)
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        $data['ID'] = $id;
        return view('alumni.setting_content.childsubkanal.v_childsubkanal', $data);
    }

    public function search_childsubmenu(Request $request, $offset = 0)
    {
        $idsubkanal = $request->input('ID');
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_childsubkanal($idsubkanal, $keyword);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_childsubkanal($idsubkanal, $limit, $offset, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('alumni.setting_content.childsubkanal.s_childsubkanal', $data);
    }

    public function childsubmenu_add($idsubkanal)
    {
        $data['save'] = 1;
        $data['idsubkanal'] = $idsubkanal;
        $data['page'] = AlumniPage::all();
        return view('alumni.setting_content.childsubkanal.f_childsubkanal', $data);
    }

    public function childsubmenu_view($idsubkanal, $id)
    {
        $data['save'] = 2;
        $data['idsubkanal'] = $idsubkanal;
        $data['page'] = AlumniPage::all();
        $data['row'] = $this->service->get_id_childsubkanal($id);
        return view('alumni.setting_content.childsubkanal.f_childsubkanal', $data);
    }

    public function childsubmenu_save(Request $request, $save)
    {
        $input = $request->all();
        $result = $this->service->save_childsubkanal($save, $input);
        return response()->json($result);
    }

    public function childsubmenu_delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        foreach ($checkid as $id) {
            $this->service->delete_childsubkanal($id);
        }
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus!']);
    }

    public function childsubmenu_getJudul(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $hasil = ''; $no = 1;
        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_childsubkanal', 'namamenu') : $id;
            $hasil .= "<b>" . $no++ . ". $nama</b><br>";
        }
        return $hasil;
    }
}
