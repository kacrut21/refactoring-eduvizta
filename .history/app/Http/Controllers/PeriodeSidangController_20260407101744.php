<?php

namespace App\Http\Controllers;

use App\Services\PeriodeSidangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PeriodeSidangController extends Controller
{
    protected PeriodeSidangService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(PeriodeSidangService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_periode_sidang', 'Create');
            $this->Update = cek_level($levelUser, 'c_periode_sidang', 'Update');
            $this->Delete = cek_level($levelUser, 'c_periode_sidang', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['tahunOptions'] = $this->service->getTahunOptions();
        $data['programOptions'] = $this->service->getProgramOptions();
        $data['prodiOptions'] = $this->service->getProdiOptions();

        return view('periode_sidang.v_periode_sidang', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $TahunID = $request->input('TahunID', '');
        $ProgramID = $request->input('ProgramID', '');
        $ProdiID = $request->input('ProdiID', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword, $TahunID, $ProgramID, $ProdiID);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $keyword, $TahunID, $ProgramID, $ProdiID);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('periode_sidang.s_periode_sidang', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        $data['row'] = null;
        $data['tahunOptions'] = $this->service->getTahunOptions();
        $data['programOptions'] = $this->service->getProgramOptions();
        $data['prodiOptions'] = $this->service->getProdiOptions();

        return view('periode_sidang.f_periode_sidang', $data);
    }

    public function view($id)
    {
        $data['row'] = $this->service->get_id($id);
        $data['save'] = 2;
        $data['tahunOptions'] = $this->service->getTahunOptions();
        $data['programOptions'] = $this->service->getProgramOptions();
        $data['prodiOptions'] = $this->service->getProdiOptions();

        return view('periode_sidang.f_periode_sidang', $data);
    }

    public function save(Request $request, $save)
    {
        $post = $request->all();

        $ID = $post['ID'] ?? '';
        $TanggalMulai = $post['TanggalMulai'] ?? '';
        $TanggalSelesai = $post['TanggalSelesai'] ?? '';
        $TahunID = $post['TahunID'] ?? '';
        $ProdiID = $post['ProdiID'] ?? '';
        $ProgramID = $post['ProgramID'] ?? '';

        $input['TanggalMulai'] = tgl($TanggalMulai, '05');
        $input['TanggalSelesai'] = tgl($TanggalSelesai, '05');
        $input['TahunID'] = $TahunID;
        $input['ProdiID'] = $ProdiID;
        $input['JenjangID'] = get_field($ProdiID, 'programstudi', 'JenjangID');
        $input['ProgramID'] = $ProgramID;
        $input['NamaPeriode'] = $this->service->buildNamaPeriode($TahunID, $ProgramID, $ProdiID);

        $cek = $this->service->findDuplicate($TahunID, $ProdiID, $ProgramID, $ID);
        if (!empty($cek)) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            $input['createdAt'] = date('Y-m-d H:i:s');
            $this->service->add($input);
            log_akses('Tambah', 'Menambah Data Periode sidang Dengan Nama ' . $input['NamaPeriode']);

            return response('');
        }

        if ((string) $save === '2') {
            log_akses('Ubah', 'Mengubah Data Periode sidang Dengan Nama ' . $input['NamaPeriode']);
            $this->service->edit($ID, $input);
        }

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        for ($x = 0; $x <= count($checkid) - 1; $x++) {
            log_akses('Hapus', 'Menghapus Data  Periode sidang Dengan Nama ' . get_field($checkid[$x], 'periode_sidang', 'NamaPeriode'));
            $this->service->delete($checkid[$x]);
            $html .= '<script>$(".periode_sidang_' . $checkid[$x] . '").remove();</script>';
        }

        return $html;
    }

    public function bukatutup(Request $request)
    {
        $post = $request->all();
        $this->service->updateStatus($post['id'] ?? '', $post['status'] ?? '');

        return response('');
    }
}
