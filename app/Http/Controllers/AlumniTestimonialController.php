<?php

namespace App\Http\Controllers;

use App\Services\AlumniTestimonialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniTestimonialController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniTestimonialService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                $this->Create = cek_level($levelUser, 'c_alumni_testimonial', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_testimonial', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_testimonial', 'Delete');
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

        return view('alumni.testimonial.v_testimonial', $data);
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

        return view('alumni.testimonial.s_testimonial', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        return view('alumni.testimonial.f_testimonial', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);
        
        return view('alumni.testimonial.f_testimonial', $data);
    }

    public function save(Request $request, $save)
    {
        $inputData = $request->all();
        $id = $inputData['id'] ?? null;

        $input = [
            'judul' => $inputData['judul'] ?? '',
            'deskripsi' => $inputData['deskripsi'] ?? '',
            'urltestimonial' => $inputData['urltestimonial'] ?? '',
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
            $nama = get_field($id, 'alumni_tbl_testimonial', 'nama');
            log_akses('Hapus', "Menghapus testimonial alumni Dengan Nama $nama");
            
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
            $nama = get_field($id, 'alumni_tbl_testimonial', 'nama');
            $hasil .= "<b>" . $no++ . ". $nama</b><br>";
        }
        
        return $hasil;
    }
}
