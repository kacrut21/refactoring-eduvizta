<?php

namespace App\Http\Controllers;

use App\Services\JenjangService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class JenjangController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(JenjangService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_jenjang', 'Create');
            $this->Update = cek_level($levelUser, 'c_jenjang', 'Update');
            $this->Delete = cek_level($levelUser, 'c_jenjang', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Keahlian');

        return view('jenjang.v_jenjang', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);
        $query = $this->service->get_data($limit, $offset, $keyword);

        return view('jenjang.s_jenjang', [
            'offset' => $offset,
            'query' => $this->service->attachUsage($query),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('jenjang.f_jenjang', [
            'save' => 1,
            'row' => null,
        ]);
    }

    public function view($id)
    {
        return view('jenjang.f_jenjang', [
            'row' => $this->service->get_id($id),
            'save' => 2,
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $input = [
            'JenjangID' => $request->input('JenjangID'),
            'Nama' => $nama,
            'NamaInggris' => $request->input('NamaInggris'),
            'NamaPanjang' => $request->input('NamaPanjang'),
            'NamaPanjang2' => $request->input('NamaPanjang2'),
            'IstilahTugasAkhir' => $request->input('IstilahTugasAkhir'),
            'JumlahSemester' => $request->input('JumlahSemester'),
        ];

        $cek = $this->service->find_duplicate($input['JenjangID'], $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            logs('Menambah data ' . $nama . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) $created->ID);
        }

        $namaLama = $id ? get_field($id, 'jenjang', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Jenjang Dengan Nama ' . get_field($id, 'jenjang', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".jenjang_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('jenjang.p_jenjang', $data);

        return $pdf->stream('jenjang.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('jenjang.ex_jenjang', $data)->render();
        $filename = 'data_jenjang_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
