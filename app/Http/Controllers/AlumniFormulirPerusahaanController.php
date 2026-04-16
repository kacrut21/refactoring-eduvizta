<?php

namespace App\Http\Controllers;

use App\Services\AlumniFormulirPerusahaanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class AlumniFormulirPerusahaanController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniFormulirPerusahaanService $service)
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
            $this->Create = cek_level($levelUser, 'c_alumni_formulir_perusahaan', 'Create');
            $this->Update = cek_level($levelUser, 'c_alumni_formulir_perusahaan', 'Update');
            $this->Delete = cek_level($levelUser, 'c_alumni_formulir_perusahaan', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        $data['save'] = 1;
        
        logs('Melihat Daftar Data Formulir Perusahaan Alumni'); 

        return view('alumni.formulir_perusahaan.v_formulir_perusahaan', $data);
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
        
        return view('alumni.formulir_perusahaan.s_formulir_perusahaan', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        return $this->filter($request, $offset);
    }

    public function add()
    {
        $data['save'] = 1;
        return view('alumni.formulir_perusahaan.f_formulir_perusahaan', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);
        return view('alumni.formulir_perusahaan.f_formulir_perusahaan', $data);
    }

    public function detail_formulir_perusahaan($id)
    {
        $data['ID'] = $id;
        return view('alumni.formulir_perusahaan.v_detail_formulir_perusahaan', $data);
    }

    public function search_detail_formulir_perusahaan(Request $request)
    {
        $id = $request->ID;
        $data = $this->service->get_detail_data($id);
        
        if (!$data) return response('Data tidak ditemukan', 404);

        return view('alumni.formulir_perusahaan.s_detail_formulir_perusahaan', $data);
    }

    public function excel(Request $request)
    {
        $id = $request->ID;
        $data = $this->service->get_detail_data($id);

        if (!$data) return redirect()->back()->with('error', 'Data tidak ditemukan');

        $judulform = $data['judulform'] ?? 'Data_Formulir';
        
        $content = cetak_header_excel() . view('alumni.formulir_perusahaan.ex_detail_formulir_perusahaan', $data)->render();
        
        $filename = 'Data ' . $judulform . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function save(Request $request, $save)
    {
        $post = $request->all();
        $form = [];

        if (isset($post['optform'])) {
            for ($i = 0; $i < count($post['optform']); $i++) {
                if (!empty($post['namafield'][$i])) {
                    $t = explode(';', $post['isifield'][$i]);
                    $fill_form = [];
                    for ($b = 0; $b < count($t); $b++) {
                        $fill_form[] = ["nama" => bersih($t[$b]), "angka" => $b];
                    }

                    $form[$i + 1] = [
                        "i" => $i + 1,
                        "type" => $post['optform'][$i],
                        "required" => $post['optrequired'][$i],
                        "judulfield" => bersih($post['namafield'][$i]),
                        "isifield" => $fill_form
                    ];
                }
            }
        }

        $rand = date("U");
        $customkey = md5(($post['tahun'] ?? '') . "-" . $rand);
        
        $insert_data = [
            "tahun" => $post['tahun'] ?? '',
            "judulform" => $post['judulform'] ?? '',
            "deskripsi" => $post['deskripsi'] ?? '',
            "wording_daftar" => $post['wording_daftar'] ?? '',
            "texthome" => $post['texthome'] ?? '',
            "listfield" => json_encode($form),
            "customkey" => $customkey,
            "status" => $post['status'] ?? 0,
        ];

        if ($save == 1) {
            $new = $this->service->add($insert_data);
            return response()->json(['id' => $new->id]);
        }

        if ($save == 2) {
            $this->service->edit($request->id, $insert_data);
            return response()->json('success');
        }
    }

    public function delete(Request $request)
    {
        $checkid = array_unique($request->checkID);

        foreach ($checkid as $id) {
            $row = $this->service->get_id($id);
            if ($row) {
                logs("Menghapus Data formulir_perusahaan Alumni Dengan Nama {$row->judulform}");
                // Handle file deletion if exists (gambar column exists in CI3 unlink but not in fillable? I'll keep it for safety)
                if (isset($row->gambar) && $row->gambar) {
                    $path = public_path('alumni/formulir_perusahaan/' . $row->gambar);
                    if (file_exists($path)) unlink($path);
                }
                $this->service->delete($id);
            }
        }

        return response()->json('success');
    }

    public function updateStatus(Request $request)
    {
        $id = $request->ID;
        $data = ['status' => $request->status];
        $this->service->edit($id, $data);
        return response()->json('1');
    }

    public function getJudul(Request $request)
    {
        $hasil = '';
        $no = 1;
        $ids = array_unique($request->checkID);

        foreach ($ids as $id) {
            $row = $this->service->get_id($id);
            $hasil .= "<b>" . $no++ . ". " . ($row->judulform ?? '') . "</b><br>";
        }
        return response($hasil);
    }
}
