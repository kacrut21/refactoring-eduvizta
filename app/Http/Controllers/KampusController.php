<?php

namespace App\Http\Controllers;

use App\Services\KampusService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class KampusController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(KampusService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_kampus', 'Create');
            $this->Update = cek_level($levelUser, 'c_kampus', 'Update');
            $this->Delete = cek_level($levelUser, 'c_kampus', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Keahlian');

        return view('kampus.v_kampus', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);
        $query = $this->service->get_data($limit, $offset, $keyword);

        return view('kampus.s_kampus', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('kampus.f_kampus', [
            'save' => 1,
            'row' => null,
            'identitasOptions' => $this->service->get_identitas_options(),
        ]);
    }

    public function view($id)
    {
        return view('kampus.f_kampus', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'identitasOptions' => $this->service->get_identitas_options(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $input = [
            'IdentitasID' => $request->input('IdentitasID'),
            'Nama' => $nama,
            'Alamat' => $request->input('Alamat'),
            'Kota' => $request->input('Kota'),
            'Telepon' => $request->input('Telepon'),
            'Fax' => $request->input('Fax'),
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

        $namaLama = $id ? get_field($id, 'kampus', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Kampus Dengan Nama ' . get_field($id, 'kampus', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".kampus_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('kampus.p_kampus', $data);

        return $pdf->stream('kampus.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('kampus.ex_kampus', $data)->render();
        $filename = 'data_kampus_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
