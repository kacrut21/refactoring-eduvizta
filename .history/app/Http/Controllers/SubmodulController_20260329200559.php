<?php

namespace App\Http\Controllers;

use App\Services\SubmodulService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SubmodulController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SubmodulService $service)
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

            if (Session::get('username') === 'adminedu') {
                $levelUser = Session::get('LevelUser');
                $this->Create = cek_level($levelUser, 'c_submodul', 'Create');
                $this->Update = cek_level($levelUser, 'c_submodul', 'Update');
                $this->Delete = cek_level($levelUser, 'c_submodul', 'Delete');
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
        return view('submodul.v_submodul', [
            'Create' => $this->Create,
            'modulOptions' => $this->service->get_modul_options(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $modulID = $request->input('ModulID', '');
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_all($modulID, $keyword);

        return view('submodul.s_submodul', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $modulID, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('submodul.f_submodul', [
            'save' => 1,
            'row' => null,
            'modulOptions' => $this->service->get_modul_options(),
        ]);
    }

    public function view($id)
    {
        return view('submodul.f_submodul', [
            'save' => 2,
            'row' => $this->service->get_id($id),
            'modulOptions' => $this->service->get_modul_options(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $result = $this->service->save($save, $request->all());

        if (!$result['status']) {
            return response()->json($result, 422);
        }

        $nama = $request->input('Nama', '');
        $id = $request->input('ID', $result['id'] ?? null);

        if ((string) $save === '1') {
            logs("Menambah data $nama pada tabel c_submodul");
        }

        if ((string) $save === '2' && $id) {
            $namaLama = get_field($id, 'submodul', 'Nama');
            logs("Mengubah data $namaLama menjadi $nama pada tabel c_submodul");
        }

        return response()->json($result);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);

        $html = '';
        foreach ($checkid as $id) {
            $this->service->delete([$id]);
            $html .= '<script>$(".submodul_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $modulID = $request->input('ModulID', '');
        $keyword = $request->input('keyword', '');

        $pdf = Pdf::loadView('submodul.p_submodul', [
            'query' => $this->service->get_data(null, null, $modulID, $keyword),
        ]);

        return $pdf->stream('data_submodul.pdf');
    }

    public function excel(Request $request)
    {
        $modulID = $request->input('ModulID', '');
        $keyword = $request->input('keyword', '');
        $content = cetak_header_excel() . view('submodul.ex_submodul', [
            'query' => $this->service->get_data(null, null, $modulID, $keyword),
        ])->render();
        $filename = 'data_submodul_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
