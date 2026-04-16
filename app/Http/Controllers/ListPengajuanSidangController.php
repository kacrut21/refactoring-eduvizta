<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\ListPengajuanSidangService;

class ListPengajuanSidangController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ListPengajuanSidangService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');

            $this->Create = cek_level($levelUser, 'c_list_pengajuan_sidang', 'Create');
            $this->Update = cek_level($levelUser, 'c_list_pengajuan_sidang', 'Update');
            $this->Delete = cek_level($levelUser, 'c_list_pengajuan_sidang', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Data List Pengajuan Sidang');

        $data = [
            'Create'    => $this->Create,
            'dataTahun' => $this->service->getDataTahunSemester(),
            'angkatan'  => $this->service->getDataTahunAngkatan(),
        ];

        return view('list_pengajuan_sidang.v_list_pengajuan_sidang', $data);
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

        return view('list_pengajuan_sidang.s_list_pengajuan_sidang', $data);
    }

    public function edit_pembimbing_skripsi(Request $request)
    {
        $ID = $request->input('ID');
        $PembimbingID = $request->input('PembimbingID');
        $userID = Session::get('UserID');

        $result = $this->service->editPembimbingSkripsi($ID, $PembimbingID, $userID);
        return response($result);
    }

    public function edit_pembimbing_proposal(Request $request)
    {
        $ID = $request->input('ID');
        $PembimbingID = $request->input('PembimbingID');
        $userID = Session::get('UserID');

        $result = $this->service->editPembimbingProposal($ID, $PembimbingID, $userID);
        return response($result);
    }

    public function excel(Request $request)
    {
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID    = $request->input('TahunID', '');
        $ProgramID  = $request->input('ProgramID', '');
        $ProdiID    = $request->input('ProdiID', '');
        $keyword    = $request->input('keyword', '');

        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");
        header("Content-Disposition: attachment; filename=data_list_pengajuan_sidang_" . date('d-m-Y') . ".xls");
        header("Content-Transfer-Encoding: binary ");

        $data['query'] = $this->service->getData(100000, 0, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword);

        echo cetak_header_excel();
        return view('list_pengajuan_sidang.ex_list_pengajuan_sidang', $data);
    }

    public function pdf(Request $request)
    {
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID    = $request->input('TahunID', '');
        $ProgramID  = $request->input('ProgramID', '');
        $ProdiID    = $request->input('ProdiID', '');
        $keyword    = $request->input('keyword', '');

        $data['query'] = $this->service->getData(100000, 0, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword);

        $content = view('list_pengajuan_sidang.p_list_pengajuan_sidang', $data)->render();
        $pdf = new \Chtml2pdf();
        $pdf->cetak("L", "A4", $content, "list_pengajuan_sidang");
    }
}
