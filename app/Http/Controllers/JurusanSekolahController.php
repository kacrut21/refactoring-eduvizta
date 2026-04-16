<?php

namespace App\Http\Controllers;

use App\Services\JurusanSekolahService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class JurusanSekolahController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(JurusanSekolahService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_jurusansekolah', 'Create');
            $this->Update = cek_level($levelUser, 'c_jurusansekolah', 'Update');
            $this->Delete = cek_level($levelUser, 'c_jurusansekolah', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data jurusansekolah');

        return view('jurusansekolah.v_jurusansekolah', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);

        return view('jurusansekolah.s_jurusansekolah', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('jurusansekolah.f_jurusansekolah', [
            'save' => 1,
            'row' => null,
            'prodi' => $this->service->get_program_studi(),
        ]);
    }

    public function view($id)
    {
        return view('jurusansekolah.f_jurusansekolah', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'prodi' => $this->service->get_program_studi(),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $prodiID = $request->input('ProdiID', []);

        $input = [
            'Kode' => $request->input('Kode'),
            'Nama' => $nama,
            'ProdiID' => !empty($prodiID) ? implode(',', $prodiID) : null,
        ];

        $cek = $this->service->find_duplicate($nama, $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            logs('Menambah data ' . $nama . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) $created->ID);
        }

        $namaLama = $id ? get_field($id, 'jurusansekolah', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Jenis Sekolah Dengan Nama ' . get_field($id, 'jurusansekolah', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".jurusansekolah_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('jurusansekolah.p_jurusansekolah', $data);

        return $pdf->stream('jurusansekolah.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('jurusansekolah.ex_jurusansekolah', $data)->render();
        $filename = 'data_jurusansekolah_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
