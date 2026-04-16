<?php

namespace App\Http\Controllers;

use App\Services\AlumniLowonganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class AlumniLowonganController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniLowonganService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                $this->Create = cek_level($levelUser, 'c_alumni_lowongan', 'Create');
                $this->Update = cek_level($levelUser, 'c_alumni_lowongan', 'Update');
                $this->Delete = cek_level($levelUser, 'c_alumni_lowongan', 'Delete');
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
        // create_breadcrumb() tidak dibawa sesuai rules
        $data['Create'] = $this->Create;
        $data['Delete'] = $this->Delete;
        
        // Di CI3 ada pengecekan $data['row'] di index, tapi sepertinya tidak terpakai/selalu null
        $data['save'] = 1;

        return view('alumni.lowongan.v_lowongan', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_all($keyword);

        $data['offset'] = $offset;
        $query_data = $this->service->get_data($limit, $offset, $keyword);
        $data['query'] = $query_data;

        $data_pelamar = [];
        foreach ($query_data as $value) {
            $id = is_array($value) ? $value['id'] : $value->id;
            $data_pelamar[$id] = $this->service->get_jumlah_pelamar($id);
        }
        
        $data['pelamar'] = $data_pelamar;
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['jml'] = $jml;

        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('alumni.lowongan.s_lowongan', $data);
    }

    public function view($id)
    {
        $data['save'] = 2;
        $data['row'] = $this->service->get_id($id);
        
        return view('alumni.lowongan.d_lowongan', $data);
    }

    public function save(Request $request, $save)
    {
        $inputData = $request->all();
        $id = $inputData['id'] ?? null;

        $input = [
            'judul' => $inputData['judul'] ?? '',
            'deskripsi' => $inputData['deskripsi'] ?? '',
            'urllowongan' => $inputData['urllowongan'] ?? '',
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
            $lowongan = $this->service->get_id($id);
            if ($lowongan) {
                $nama_perusahaan = get_field($lowongan->idperusahaan, 'alumni_tbl_perusahaan', 'nama');
                $posisi = $lowongan->posisi;
                log_akses('Hapus', "Menghapus Data Lowongan $nama_perusahaan - $posisi");
                
                $this->service->delete($id);
            }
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
            $idperusahaan = get_field($id, 'alumni_tbl_lowongan', 'idperusahaan');
            $nama_perusahaan = get_field($idperusahaan, 'alumni_tbl_perusahaan', 'nama');
            $posisi = get_field($id, 'alumni_tbl_lowongan', 'posisi');
            
            $hasil .= "<b>" . $no++ . ". $nama_perusahaan - $posisi</b><br>";
        }
        
        return $hasil;
    }
}
