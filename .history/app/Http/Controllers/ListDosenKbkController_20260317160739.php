<?php

namespace App\Http\Controllers;

use App\Services\ListDosenKbkService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ListDosenKbkController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ListDosenKbkService $service)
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
            $this->Create = cek_level($levelUser, 'c_list_dosen_kbk', 'Create');
            $this->Update = cek_level($levelUser, 'c_list_dosen_kbk', 'Update');
            $this->Delete = cek_level($levelUser, 'c_list_dosen_kbk', 'Delete');

            return $next($request);
        });
    }

    /**
     * Migrasi dari: c_list_dosen_kbk::index()
     */
    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        log_akses('View', 'Melihat Daftar Data dosen KBK');

        return view('list_dosen_kbk.v_list_dosen_kbk', $data);
    }

    /**
     * Migrasi dari: c_list_dosen_kbk::search()
     */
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

        return view('list_dosen_kbk.s_list_dosen_kbk', $data);
    }

    /**
     * Migrasi dari: c_list_dosen_kbk::delete()
     */
    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);

        $this->service->delete_multiple($checkid);

        return response()->json(['status' => 'success']);
    }

    /**
     * Migrasi dari: c_list_dosen_kbk::pdf()
     */
    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(10000000, 0, $keyword);

        $pdf = Pdf::loadView('list_dosen_kbk.p_list_dosen_kbk', $data);

        return $pdf->stream('list_dosen_kbk.pdf');
    }

    /**
     * Migrasi dari: c_list_dosen_kbk::excel()
     */
    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(10000000, 0, $keyword);

        $content = cetak_header_excel() . view('list_dosen_kbk.ex_list_dosen_kbk', $data)->render();
        $filename = 'data_list_dosen_kbk_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Migrasi dari: c_list_dosen_kbk::excel_()
     */
    public function excel_(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(10000000, 0, $keyword);

        $content = view('list_dosen_kbk.ex_list_dosen_kbk', $data)->render();
        $filename = 'data_list_dosen_kbk_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
