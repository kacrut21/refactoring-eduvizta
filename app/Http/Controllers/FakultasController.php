<?php

namespace App\Http\Controllers;

use App\Services\FakultasService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FakultasController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(FakultasService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_fakultas', 'Create');
            $this->Update = cek_level($levelUser, 'c_fakultas', 'Update');
            $this->Delete = cek_level($levelUser, 'c_fakultas', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Fakultas');

        return view('fakultas.v_fakultas', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);
        $query = $this->service->get_data($limit, $offset, $keyword);

        return view('fakultas.s_fakultas', [
            'offset' => $offset,
            'query' => $this->service->attachRelations($query),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('fakultas.f_fakultas', [
            'save' => 1,
            'row' => null,
            'identitasOptions' => $this->service->get_identitas_options(),
            'karyawanOptions' => $this->service->get_karyawan_options(),
        ]);
    }

    public function view($id)
    {
        return view('fakultas.f_fakultas', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'identitasOptions' => $this->service->get_identitas_options(),
            'karyawanOptions' => $this->service->get_karyawan_options(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $dekan = $request->input('Dekan');

        if (empty($dekan)) {
            $dekan = 0;
        }

        $input = [
            'FakultasID' => $request->input('FakultasID'),
            'IdentitasID' => $request->input('IdentitasID'),
            'Nama' => $nama,
            'Dekan' => $dekan,
            'Singkatan' => $request->input('Singkatan'),
            'NamaInggris' => $request->input('NamaInggris'),
        ];

        $cek = $this->service->find_duplicate($input['FakultasID'], $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            logs('Menambah data ' . $nama . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) $created->ID);
        }

        $namaLama = $id ? get_field($id, 'fakultas', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Fakultas Dengan Nama ' . get_field($id, 'fakultas', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".fakultas_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->attachRelations($this->service->get_data(null, null, $keyword));

        $pdf = Pdf::loadView('fakultas.p_fakultas', $data);

        return $pdf->stream('fakultas.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->attachRelations($this->service->get_data(null, null, $keyword));
        $content = cetak_header_excel() . view('fakultas.ex_fakultas', $data)->render();
        $filename = 'data_fakultas_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
