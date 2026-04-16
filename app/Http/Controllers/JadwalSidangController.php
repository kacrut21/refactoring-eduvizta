<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\JadwalSidangService;

class JadwalSidangController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(JadwalSidangService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');

            $this->Create = cek_level($levelUser, 'c_jadwal_sidang', 'Create');
            $this->Update = cek_level($levelUser, 'c_jadwal_sidang', 'Update');
            $this->Delete = cek_level($levelUser, 'c_jadwal_sidang', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Data Jadwal Sidang');

        $data = [
            'Create'    => $this->Create,
            'dataTahun' => $this->service->getDataTahunSemester(),
            'angkatan'  => $this->service->getDataTahunAngkatan(),
        ];

        return view('jadwal_sidang.v_jadwal_sidang', $data);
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

        $data = [
            'offset'    => $offset,
            'query'     => $this->service->getData($limit, $offset, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword),
            'link'      => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'TahunID'   => $TahunID,
        ];

        return view('jadwal_sidang.s_jadwal_sidang', $data);
    }

    public function edit_jadwal_sidang(Request $request)
    {
        $ID                = $request->input('ID');
        $PengujiList       = $request->input('PengujiList', []);
        $TanggalSidang     = $request->input('TanggalSidang', '');
        $JamMulaiSidang    = $request->input('JamMulaiSidang', '');
        $JamSelesaiSidang  = $request->input('JamSelesaiSidang', '');
        $userID            = Session::get('UserID');

        $result = $this->service->editJadwalSidang($ID, $PengujiList, $TanggalSidang, $JamMulaiSidang, $JamSelesaiSidang, $userID);
        return response($result);
    }
}
