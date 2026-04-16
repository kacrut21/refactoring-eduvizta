<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\ListNilaiMahasiswaSidangService;

class ListNilaiMahasiswaSidangController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ListNilaiMahasiswaSidangService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');

            $this->Create = cek_level($levelUser, 'c_list_nilai_mahasiswa_sidang', 'Create');
            $this->Update = cek_level($levelUser, 'c_list_nilai_mahasiswa_sidang', 'Update');
            $this->Delete = cek_level($levelUser, 'c_list_nilai_mahasiswa_sidang', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Data List Nilai Mahasiswa Sidang');

        $data = [
            'Create'    => $this->Create,
            'dataTahun' => $this->service->getDataTahunSemester(),
            'angkatan'  => $this->service->getDataTahunAngkatan(),
        ];

        return view('list_nilai_mahasiswa_sidang.v_list_nilai_mahasiswa_sidang', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID    = $request->input('TahunID', '');
        $ProgramID  = $request->input('ProgramID', '');
        $ProdiID    = $request->input('ProdiID', '');
        $keyword    = $request->input('keyword', '');

        $limit = 10;
        $jml = $this->service->countData($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword);

        $JenjangID = get_field($ProdiID, 'programstudi', 'JenjangID');

        $data = [
            'offset'    => $offset,
            'query'     => $this->service->getData($limit, $offset, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword),
            'link'      => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'TahunID'   => $TahunID,
            'JenjangID' => $JenjangID,
            'Update'    => $this->Update,
        ];

        return view('list_nilai_mahasiswa_sidang.s_list_nilai_mahasiswa_sidang', $data);
    }

    public function publish_ke_mahasiswa(Request $request)
    {
        $selected = $request->input('selected', []);
        $status_publish = $request->input('status_publish', 0);
        $userID = Session::get('UserID');

        $success = $this->service->publishKeMahasiswa($selected, $status_publish, $userID);

        if ($success > 0) {
            return response()->json(['status' => 1, 'message' => 'Data berhasil diproses !.']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Data gagal diproses !.']);
        }
    }
}
