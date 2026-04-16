<?php

namespace App\Http\Controllers;

use App\Services\JenisPendaftaranService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class JenisPendaftaranController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(JenisPendaftaranService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_jenis_pendaftaran', 'Create');
            $this->Update = cek_level($levelUser, 'c_jenis_pendaftaran', 'Update');
            $this->Delete = cek_level($levelUser, 'c_jenis_pendaftaran', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data jenis_pendaftaran');

        return view('jenis_pendaftaran.v_jenis_pendaftaran', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);

        return view('jenis_pendaftaran.s_jenis_pendaftaran', [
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
        return view('jenis_pendaftaran.f_jenis_pendaftaran', [
            'save' => 1,
            'row' => null,
        ]);
    }

    public function view($id)
    {
        return view('jenis_pendaftaran.f_jenis_pendaftaran', [
            'row' => $this->service->get_id($id),
            'save' => 2,
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $input = [
            'Nama' => $nama,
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

        $namaLama = $id ? get_field($id, 'jenis_pendaftaran', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
        $this->service->edit($id, $input);

        return response('');
    }

    public function changestatus(Request $request)
    {
        $id = $request->input('ID');
        $aktif = $request->input('Aktif');

        if ($this->service->change_status($id, $aktif)) {
            return response('1');
        }

        return response('2');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data jenis_pendaftaran Dengan Nama ' . get_field($id, 'jenis_pendaftaran', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".jenis_pendaftaran_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('jenis_pendaftaran.p_jenis_pendaftaran', $data);

        return $pdf->stream('jenis_pendaftaran.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('jenis_pendaftaran.ex_jenis_pendaftaran', $data)->render();
        $filename = 'data_jenis_pendaftaran_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }
}
