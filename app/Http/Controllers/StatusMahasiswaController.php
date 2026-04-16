<?php

namespace App\Http\Controllers;

use App\Services\StatusMahasiswaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StatusMahasiswaController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(StatusMahasiswaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_statusmahasiswa', 'Create');
            $this->Update = cek_level($levelUser, 'c_statusmahasiswa', 'Update');
            $this->Delete = cek_level($levelUser, 'c_statusmahasiswa', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Status Mahasiswa');

        return view('statusmahasiswa.v_statusmahasiswa', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);

        return view('statusmahasiswa.s_statusmahasiswa', [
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
        return view('statusmahasiswa.f_statusmahasiswa', [
            'save' => 1,
            'row' => null,
        ]);
    }

    public function view($id)
    {
        return view('statusmahasiswa.f_statusmahasiswa', [
            'row' => $this->service->get_id($id),
            'save' => 2,
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $kodeDikti = $request->input('KodeDikti');

        $input = [
            'Nama' => $nama,
            'KodeDikti' => $kodeDikti,
        ];

        $cek = $this->service->find_duplicate($kodeDikti, $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            $kdStatus = $this->service->get_last_kd_status();
            $input['KdStatus'] = (($kdStatus->kode ?? 0) + 1);
            logs('Menambah data ' . $nama . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) $created->ID);
        }

        $kdStatus = $this->service->get_kd_status_by_id($id);
        $input['KdStatus'] = $kdStatus->KdStatus ?? '';
        $namaLama = $id ? get_field($id, 'statusmahasiswa', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Status Mahasiswa Dengan Nama ' . get_field($id, 'statusmahasiswa', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".statusmahasiswa_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('statusmahasiswa.p_statusmahasiswa', $data);

        return $pdf->stream('statusmahasiswa.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('statusmahasiswa.ex_statusmahasiswa', $data)->render();
        $filename = 'data_statusmahasiswa_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
