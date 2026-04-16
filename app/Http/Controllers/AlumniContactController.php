<?php

namespace App\Http\Controllers;

use App\Services\AlumniContactService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniContactController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniContactService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                // Key level sesuai CI3: c_alumni_contact
                $this->Create = cek_level($levelUser, 'c_alumni_contact', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_contact', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_contact', 'Delete');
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

        return view('alumni.contact.v_contact', $data);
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

        return view('alumni.contact.s_contact', $data);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $checkid = array_unique($checkid);

        foreach ($checkid as $id) {
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_contact', 'nama') : $id;
            log_akses('Hapus', "Menghapus Data Contact Alumni Dari $nama");
            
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
            $nama = function_exists('get_field') ? get_field($id, 'alumni_tbl_contact', 'nama') : $id;
            $hasil .= "<b>" . $no++ . ". $nama</b><br>";
        }
        
        return $hasil;
    }
}
