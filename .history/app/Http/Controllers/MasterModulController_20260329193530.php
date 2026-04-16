<?php

namespace App\Http\Controllers;

use App\Services\MasterModulService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MasterModulController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(MasterModulService $service)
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
                $this->Create = cek_level($levelUser, 'c_mastermodul', 'Create');
                $this->Update = cek_level($levelUser, 'c_mastermodul', 'Update');
                $this->Delete = cek_level($levelUser, 'c_mastermodul', 'Delete');
            } else {
                $this->Create = 'Tidak';
                $this->Update = 'Tidak';
                $this->Delete = 'Tidak';
            }

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;

        log_akses('View', 'Melihat Daftar Data mastermodul');

        return view('mastermodul.v_mastermodul', $data);
    }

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

        return view('mastermodul.s_mastermodul', $data);
    }

    public function add()
    {
        return view('mastermodul.f_mastermodul', [
            'save' => 1,
            'row' => null,
        ]);
    }

    public function view($id)
    {
        return view('mastermodul.f_mastermodul', [
            'row' => $this->service->get_id($id),
            'save' => 2,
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
            logs("Menambah data $nama pada tabel c_mastermodul");
        }

        if ((string) $save === '2' && $id) {
            $namaLama = get_field($id, 'mastermodul', 'Nama');
            logs("Mengubah data $namaLama menjadi $nama pada tabel c_mastermodul");
        }

        return response()->json($result);
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);

        $html = '';
        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data mastermodul Dengan Nama ' . get_field($id, 'mastermodul', 'Nama'));
            $this->service->delete([$id]);
            $html .= '<script>$(".mastermodul_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('mastermodul.p_mastermodul', $data);

        return $pdf->stream('data_mastermodul.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('mastermodul.ex_mastermodul', $data)->render();
        $filename = 'data_mastermodul_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
