<?php

namespace App\Http\Controllers;

use App\Services\AlumniDaftaralumniService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniDaftaralumniController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniDaftaralumniService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language');
            if (!$lang && !request()->cookie('language')) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_alumni_daftaralumni', 'Create');
            $this->Update = cek_level($levelUser, 'c_alumni_daftaralumni', 'Update');
            $this->Delete = cek_level($levelUser, 'c_alumni_daftaralumni', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        
        logs('Melihat Daftar Data Daftar Alumni'); 

        return view('alumni.daftaralumni.v_daftaralumni', $data);
    }

    public function filter(Request $request, $offset = 0)
    {
        $keyword = $request->keyword ?? '';
        
        $limit = 10;
        $jml = $this->service->count_all($keyword);
        
        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;
        
        return view('alumni.daftaralumni.s_daftaralumni', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        return $this->filter($request, $offset);
    }

    public function add()
    {
        $data['save'] = 1;
        return view('alumni.daftaralumni.f_daftaralumni', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);
        return view('alumni.daftaralumni.f_daftaralumni', $data);
    }

    public function save(Request $request, $save)
    {
        $id = $request->id;
        $input = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'urldaftaralumni' => $request->urldaftaralumni,
            'status' => $request->status ?? 0,
        ];

        if ($save == 1) {
            $new = $this->service->add($input);
            return response()->json($new->ID);
        }

        if ($save == 2) {
            $this->service->edit($id, $input);
            return response()->json('success');
        }
    }

    public function delete(Request $request)
    {
        $checkid = array_unique($request->checkID);

        foreach ($checkid as $id) {
            $nama = get_field($id, 'daftar_alumni', 'Nama');
            logs("Menghapus Data daftar alumni Dengan Nama {$nama}");
            $this->service->delete($id);
        }

        return response()->json('success');
    }

    public function getJudul(Request $request)
    {
        $hasil = '';
        $no = 1;
        $ids = array_unique($request->checkID);

        foreach ($ids as $id) {
            $nama = get_field($id, 'daftar_alumni', 'Nama');
            $hasil .= "<b>" . $no++ . ". " . $nama . "</b><br>";
        }

        return response($hasil);
    }
}
