<?php

namespace App\Http\Controllers;

use App\Services\ModulService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ModulController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ModulService $service)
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
                $this->Create = cek_level($levelUser, 'c_modul', 'Create');
                $this->Update = cek_level($levelUser, 'c_modul', 'Update');
                $this->Delete = cek_level($levelUser, 'c_modul', 'Delete');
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
        return view('modul.v_modul', [
            'Create' => $this->Create,
            'groupOptions' => $this->service->get_group_options(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $mdlGrpID = $request->input('MdlGrpID', '');
        $keyword = $request->input('keyword', '');
        $limit = 10;

        $jml = $this->service->count_all($mdlGrpID, $keyword);

        return view('modul.s_modul', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $mdlGrpID, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('modul.f_modul', [
            'save' => 1,
            'row' => null,
            'groupOptions' => $this->service->get_group_options(),
        ]);
    }

    public function view($id)
    {
        return view('modul.f_modul', [
            'save' => 2,
            'row' => $this->service->get_id($id),
            'groupOptions' => $this->service->get_group_options(),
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
            logs("Menambah data $nama pada tabel c_modul");
        }

        if ((string) $save === '2' && $id) {
            $namaLama = get_field($id, 'modul', 'Nama');
            logs("Mengubah data $namaLama menjadi $nama pada tabel c_modul");
        }

        return response()->json($result);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);

        $html = '';
        foreach ($checkid as $id) {
            $this->service->delete([$id]);
            $html .= '<script>$(".modul_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $mdlGrpID = $request->input('MdlGrpID', '');
        $keyword = $request->input('keyword', '');

        $pdf = Pdf::loadView('modul.p_modul', [
            'query' => $this->service->get_data(null, null, $mdlGrpID, $keyword),
        ]);

        return $pdf->stream('data_modul.pdf');
    }

    public function excel(Request $request)
    {
        $mdlGrpID = $request->input('MdlGrpID', '');
        $keyword = $request->input('keyword', '');
        $content = cetak_header_excel() . view('modul.ex_modul', [
            'query' => $this->service->get_data(null, null, $mdlGrpID, $keyword),
        ])->render();
        $filename = 'data_modul_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
