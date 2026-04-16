<?php

namespace App\Http\Controllers;

use App\Services\MahasiswaService;
use App\Services\PembimbingService;
use App\Services\RekapPembimbingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RekapPembimbingController extends Controller
{
    protected RekapPembimbingService $service;
    protected MahasiswaService $mahasiswaService;
    protected PembimbingService $pembimbingService;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(RekapPembimbingService $service, MahasiswaService $mahasiswaService, PembimbingService $pembimbingService)
    {
        $this->service = $service;
        $this->mahasiswaService = $mahasiswaService;
        $this->pembimbingService = $pembimbingService;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language', $request->cookie('language'));

            if (!$lang) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_pembimbing', 'Create');
            $this->Update = cek_level($levelUser, 'c_pembimbing', 'Update');
            $this->Delete = cek_level($levelUser, 'c_pembimbing', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['tahunMasukList'] = $this->mahasiswaService->get_tahun();

        log_akses('View', 'Melihat Daftar Data Pembimbing');

        return view('rekap_pembimbingakademik.v_rekap_pembimbing', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $limit = $request->input('limit');
        $keyword = $request->input('keyword', '');
        $prodiId = $request->input('ProdiIDh', $request->input('ProdiID', ''));
        $programId = $request->input('ProgramID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $tahunIdMulaiBerlaku = $request->input('TahunIDMulaiBerlaku', '');

        $result = $this->service->build_rekap_data($limit, $offset, $prodiId, $keyword, $programId, $tahunMasuk, $tahunIdMulaiBerlaku, true);

        $limitPagination = 1000000000;
        $jml = count($result['query']);

        $data = $result;
        $data['offset'] = $offset;
        $data['link'] = load_pagination($jml, $limitPagination, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limitPagination, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('rekap_pembimbingakademik.s_rekap_pembimbing', $data);
    }

    public function view($id)
    {
        $data['row'] = $this->pembimbingService->get_id($id);
        $data['save'] = 2;

        return view('pembimbingakademik.f_pembimbing', $data);
    }

    public function pdf(Request $request)
    {
        $limit = $request->input('limit');
        $offset = $request->input('offset');
        $prodiId = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $programId = $request->input('ProgramID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $tahunIdMulaiBerlaku = $request->input('TahunIDMulaiBerlaku', '');

        $data = $this->service->build_rekap_data($limit, $offset, $prodiId, $keyword, $programId, $tahunMasuk, $tahunIdMulaiBerlaku, false);
        $data['offset'] = $offset ?? 0;
        $data['Update'] = $this->Update;

        $pdf = Pdf::loadView('rekap_pembimbingakademik.p_rekap_pembimbing', $data);

        return $pdf->stream('rekap_pembimbing.pdf');
    }

    public function excel(Request $request)
    {
        $limit = $request->input('limit');
        $offset = $request->input('offset');
        $prodiId = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $programId = $request->input('ProgramID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $tahunIdMulaiBerlaku = $request->input('TahunIDMulaiBerlaku', '');

        $data = $this->service->build_rekap_data($limit, $offset, $prodiId, $keyword, $programId, $tahunMasuk, $tahunIdMulaiBerlaku, false);
        $data['offset'] = $offset ?? 0;
        $data['Update'] = $this->Update;

        $content = cetak_header_excel() . view('rekap_pembimbingakademik.ex_rekap_pembimbing', $data)->render();
        $filename = 'data_rekap_pembimbing_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function excel_(Request $request)
    {
        $limit = $request->input('limit');
        $offset = $request->input('offset');
        $prodiId = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $programId = $request->input('ProgramID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $tahunIdMulaiBerlaku = $request->input('TahunIDMulaiBerlaku', '');

        $data = $this->service->build_rekap_data($limit, $offset, $prodiId, $keyword, $programId, $tahunMasuk, $tahunIdMulaiBerlaku, false);
        $data['offset'] = $offset ?? 0;
        $data['Update'] = $this->Update;

        $content = view('rekap_pembimbingakademik.ex_rekap_pembimbing', $data)->render();
        $filename = 'data_rekap_pembimbing_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
