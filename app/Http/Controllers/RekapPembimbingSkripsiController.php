<?php

namespace App\Http\Controllers;

use App\Services\RekapPembimbingSkripsiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RekapPembimbingSkripsiController extends Controller
{
    protected RekapPembimbingSkripsiService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(RekapPembimbingSkripsiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language', $request->cookie('language'));

            if (!$lang) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_dosen', 'Create');
            $this->Update = cek_level($levelUser, 'c_dosen', 'Update');
            $this->Delete = cek_level($levelUser, 'c_dosen', 'Delete');

            return $next($request);
        });
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::index()
     */
    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;

        log_akses('View', 'Melihat Daftar Data Dosen');

        return view('rekap_pembimbingskripsi.v_rekap_pembimbingskripsi', $data);
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::filter()
     */
    public function filter(Request $request, $offset = 0)
    {
        $prodi = $request->input('prodi', '');
        $jabatan = $request->input('jabatan', '');
        $status = $request->input('status', '');
        $cari = $request->input('cari', '');

        $limit = 10;
        $jml = $this->service->count_all($prodi, $jabatan, $status, $cari);
        $query = $this->service->get_data($limit, $offset, $prodi, $jabatan, $status, $cari);

        $data['offset'] = $offset;
        $data['query'] = $query;
        $data['preview_mahasiswa'] = $this->service->get_preview_mahasiswa_map($query);
        $data['link'] = load_pagination($jml, $limit, $offset, 'filter', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('rekap_pembimbingskripsi.s_rekap_pembimbingskripsi', $data);
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::pdf()
     */
    public function pdf(Request $request)
    {
        $prodiId = $request->input('ProdiID', '');
        $jabatanId = $request->input('JabatanID', '');
        $status = $request->input('Status', '');
        $keyword = $request->input('keyword', '');

        $query = $this->service->get_data(10000000, 0, $prodiId, $jabatanId, $status, $keyword);

        $data['query'] = $query;
        $data['list_mahasiswa'] = $this->service->get_export_mahasiswa_map($query);
        $data['Update'] = $this->Update;

        $pdf = Pdf::loadView('rekap_pembimbingskripsi.p_rekap_pembimbingskripsi', $data);

        return $pdf->stream('rekap_pembimbingskripsi.pdf');
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::excel()
     * Fallback ke HTML xls karena PhpSpreadsheet tidak tersedia di project ini.
     */
    public function excel(Request $request)
    {
        $prodiId = $request->input('ProdiID', '');
        $jabatanId = $request->input('JabatanID', '');
        $status = $request->input('Status', '');
        $keyword = $request->input('keyword', '');

        $query = $this->service->get_data(10000000, 0, $prodiId, $jabatanId, $status, $keyword);

        $data['query'] = $query;
        $data['list_mahasiswa'] = $this->service->get_export_mahasiswa_map($query);
        $data['Update'] = $this->Update;

        $content = cetak_header_excel() . view('rekap_pembimbingskripsi.ex_rekap_pembimbingskripsi', $data)->render();
        $filename = 'data_rekap_pembimbingskripsi_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Migrasi dari: c_rekap_pembimbingskripsi::excel_()
     */
    public function excel_(Request $request)
    {
        $prodiId = $request->input('ProdiID', '');
        $jabatanId = $request->input('JabatanID', '');
        $status = $request->input('Status', '');
        $keyword = $request->input('keyword', '');

        $query = $this->service->get_data(10000000, 0, $prodiId, $jabatanId, $status, $keyword);

        $data['query'] = $query;
        $data['list_mahasiswa'] = $this->service->get_export_mahasiswa_map($query);
        $data['Update'] = $this->Update;

        $content = view('rekap_pembimbingskripsi.ex_rekap_pembimbingskripsi', $data)->render();
        $filename = 'data_rekap_pembimbingskripsi_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
