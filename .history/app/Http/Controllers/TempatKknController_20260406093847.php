<?php

namespace App\Http\Controllers;

use App\Services\TempatKknService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TempatKknController extends Controller
{
    protected TempatKknService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(TempatKknService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_tempat_kkn', 'Create');
            $this->Update = cek_level($levelUser, 'c_tempat_kkn', 'Update');
            $this->Delete = cek_level($levelUser, 'c_tempat_kkn', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Tempat kkn');

        return view('tempat_kkn.v_tempat_kkn', [
            'Create' => $this->Create,
            'tahunOptions' => $this->service->getTahunOptions(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $TahunID = $request->input('TahunID', '');
        $StatusPublish = $request->input('StatusPublish', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword, $TahunID, $StatusPublish);

        return view('tempat_kkn.s_tempat_kkn', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $keyword, $TahunID, $StatusPublish),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('tempat_kkn.f_tempat_kkn', [
            'save' => 1,
            'row' => null,
            'tahunOptions' => $this->service->getTahunOptions(),
            'dosenOptions' => $this->service->getDosenOptions(),
        ]);
    }

    public function view($id)
    {
        return view('tempat_kkn.f_tempat_kkn', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'tahunOptions' => $this->service->getTahunOptions(),
            'dosenOptions' => $this->service->getDosenOptions(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID', '');
        $tahunID = $request->input('TahunID', '');
        $kuota = $request->input('Kuota', '');
        $nama = $request->input('Nama', '');
        $alamat = $request->input('Alamat', '');
        $dosenID = $request->input('DosenID', '');

        $input = [
            'TahunID' => $tahunID,
            'Kuota' => $kuota,
            'Nama' => $nama,
            'Alamat' => $alamat,
            'DosenID' => $dosenID,
        ];

        $cek = $this->service->findDuplicate($tahunID, $nama, $dosenID, $id);
        if (!empty($cek?->ID)) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            logs('Menambah data ' . $nama . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) $created->ID);
        }

        if ((string) $save === '2') {
            $namaLama = $id ? get_field($id, 'tempat_kkn', 'Nama') : '';
            logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel ' . $request->segment(1));
            $this->service->edit($id, $input);
        }

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data tempat_kkn Dengan Nama ' . get_field($id, 'tempat_kkn', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".tempat_kkn_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $data['offset'] = 0;

        return Pdf::loadView('tempat_kkn.p_tempat_kkn', $data)
            ->setPaper('a4', 'portrait')
            ->stream('tempat_kkn.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $data['offset'] = 0;
        $content = cetak_header_excel() . view('tempat_kkn.ex_tempat_kkn', $data)->render();
        $filename = 'data_tempat_kkn_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function bukatutup(Request $request)
    {
        $this->service->updateStatus($request->input('id', ''), $request->input('status', ''));

        return response('');
    }
}
