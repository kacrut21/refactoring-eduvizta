<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\SetDosenKbkService;

class SetDosenKbkController extends Controller
{
    protected SetDosenKbkService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SetDosenKbkService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_set_dosen_kbk', 'Create');
            $this->Update = cek_level($levelUser, 'c_set_dosen_kbk', 'Update');
            $this->Delete = cek_level($levelUser, 'c_set_dosen_kbk', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['prodiOptions'] = $this->service->getProdiOptions();
        $data['tahunOptions'] = $this->service->getTahunOptions();
        log_akses('View', 'Melihat Daftar Data Pembimbing Proposal');
        return view('set_dosen_kbk.v_set_dosen_kbk', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $ProdiID = $request->input('ProdiID', '');
        $TahunID = $request->input('TahunID', '');

        $limit = 100;
        $jml = $this->service->count_all($ProdiID, $keyword, $TahunID);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $ProdiID, $keyword, $TahunID);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;
        $data['TahunID'] = $TahunID;

        return view('set_dosen_kbk.s_set_dosen_kbk', $data);
    }

    public function add_student($pemid = '', $TahunID = '')
    {
        $data['save'] = 1;
        $data['PembimbingIDactive'] = $pemid;
        $data['TahunID'] = $TahunID;
        return view('set_dosen_kbk.f_set_mahasiswa', $data);
    }

    public function statusbimbingan($dos = '', $TahunID = '')
    {
        $data['save'] = 1;
        $data['PembimbingIDactive'] = $dos;
        $data['dsn'] = \Illuminate\Support\Facades\DB::table('karyawan')->where('ID', $dos)->first();
        $data['pemid'] = $dos;
        $data['TahunID'] = $TahunID;

        return view('set_dosen_kbk.f_statusbimbingan', $data);
    }

    public function search_statusbimbingan(Request $request)
    {
        $dos = $request->input('pemid');
        $TahunID = $request->input('TahunID');
        $ProdiID = $request->input('ProdiID');
        $TahunMasuk = $request->input('TahunMasuk');

        $data['query'] = $this->service->search_statusbimbingan($dos, $TahunID, $ProdiID, $TahunMasuk);

        return view('set_dosen_kbk.s_f_statusbimbingan', $data);
    }

    public function paging(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $ProdiID = $request->input('ProdiID', '');
        $ProgramID = $request->input('ProgramID', '');
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID = $request->input('TahunID', '');

        $result = $this->service->paging_mahasiswa(null, $offset, $keyword, $ProdiID, $ProgramID, $TahunMasuk, $TahunID, '1');
        $jml = $result['jml'];
        $limit = $jml;

        $paged_result = $this->service->paging_mahasiswa($limit, $offset, $keyword, $ProdiID, $ProgramID, $TahunMasuk, $TahunID, '1');

        $data['tipe'] = '1';
        $data['offset'] = $offset;
        $data['query'] = $paged_result['data'];
        $data['link'] = load_pagination($jml, $limit, $offset, 'paging', 'filter_mahasiswa');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('set_dosen_kbk.s_mahasiswa_set_dosen_kbk1', $data);
    }

    public function paging2(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $PembimbingID = $request->input('PembimbingID', '');
        $TahunID = $request->input('TahunID', '');

        $result = $this->service->paging_mahasiswa(null, $offset, $keyword, '', '', '', $TahunID, '2', $PembimbingID);
        $jml = $result['jml'];
        $limit = $jml;

        $paged_result = $this->service->paging_mahasiswa($limit, $offset, $keyword, '', '', '', $TahunID, '2', $PembimbingID);

        $data['tipe'] = '2';
        $data['offset'] = $offset;
        $data['query'] = $paged_result['data'];
        $data['link'] = load_pagination($jml, $limit, $offset, 'paging2', 'filter_mahasiswa2');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('set_dosen_kbk.s_mahasiswa_set_dosen_kbk1', $data);
    }

    public function save(Request $request, $DosenKBK = '', $TahunID = '')
    {
        $checkID1 = $request->input('checkID1', []);
        
        if (!empty($checkID1)) {
            $this->service->save_bulk($DosenKBK, $checkID1);
        }

        return response('');
    }

    public function delete(Request $request, $DosenKBK = '', $TahunID = '')
    {
        // Actually, $DosenKBK in the original delete action seems to be parameterized via POST `?PembimbingID=`, but unused in bulk delete
        $checkID2 = $request->input('checkID2', []);
        
        if (!empty($checkID2)) {
            $this->service->delete_bulk($checkID2);
        }

        return response('');
    }
}
