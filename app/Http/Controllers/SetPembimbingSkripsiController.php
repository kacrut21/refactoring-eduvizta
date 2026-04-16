<?php

namespace App\Http\Controllers;

use App\Services\SetPembimbingSkripsiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetPembimbingSkripsiController extends Controller
{
    protected SetPembimbingSkripsiService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SetPembimbingSkripsiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_set_pembimbing_skripsi', 'Create');
            $this->Update = cek_level($levelUser, 'c_set_pembimbing_skripsi', 'Update');
            $this->Delete = cek_level($levelUser, 'c_set_pembimbing_skripsi', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Pembimbing skripsi');

        return view('set_pembimbing_skripsi.v_set_pembimbing_skripsi', [
            'Create' => $this->Create,
            'prodiOptions' => $this->service->getProdiOptions(),
            'tahunOptions' => $this->service->getTahunOptions(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $prodiID = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $tahunID = $request->input('TahunID', '');

        $limit = 100;
        $jumlah = $this->service->countAllDosen($prodiID, $keyword, $tahunID);
        $query = $this->service->getDosenList($limit, $offset, $prodiID, $keyword, $tahunID);

        return view('set_pembimbing_skripsi.s_set_pembimbing_skripsi', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jumlah, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jumlah, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
            'TahunID' => $tahunID,
        ]);
    }

    public function add_student($pemid = '', $TahunID = '')
    {
        return view('set_pembimbing_skripsi.f_set_mahasiswa', [
            'save' => 1,
            'PembimbingIDactive' => $pemid,
            'TahunID' => $TahunID,
            'angkatanOptions' => $this->service->getAngkatanOptions(),
            'dosenOptions' => $this->service->getAllDosenOptions(),
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function statusbimbingan($dos = '', $TahunID = '')
    {
        return view('set_pembimbing_skripsi.f_statusbimbingan', [
            'save' => 1,
            'PembimbingIDactive' => $dos,
            'dsn' => $this->service->getDosenById($dos),
            'pemid' => $dos,
            'TahunID' => $TahunID,
            'angkatanOptions' => $this->service->getAngkatanOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function search_statusbimbingan(Request $request)
    {
        return view('set_pembimbing_skripsi.s_f_statusbimbingan', [
            'query' => $this->service->getStatusBimbinganList(
                $request->input('pemid'),
                $request->input('TahunID'),
                $request->input('ProdiID', ''),
                $request->input('TahunMasuk', '')
            ),
        ]);
    }

    public function paging(Request $request, $offset = 0)
    {
        $data = $this->service->getAvailableMahasiswa(
            $offset,
            $request->input('ProgramID', ''),
            $request->input('ProdiID', ''),
            $request->input('TahunMasuk', ''),
            $request->input('keyword', ''),
            $request->input('TahunID', '')
        );

        return view('set_pembimbing_skripsi.s_mahasiswa_set_pembimbing_skripsi1', [
            'tipe' => '1',
            'offset' => $offset,
            'query' => $data['rows'],
            'link' => load_pagination($data['count'], $data['limit'], $offset, 'paging', 'filter_mahasiswa'),
            'total_row' => total_row($data['count'], $data['limit'], $offset),
        ]);
    }

    public function paging2(Request $request, $offset = 0)
    {
        $data = $this->service->getAssignedMahasiswa(
            $offset,
            $request->input('PembimbingID', ''),
            $request->input('keyword', ''),
            $request->input('TahunID', '')
        );

        return view('set_pembimbing_skripsi.s_mahasiswa_set_pembimbing_skripsi1', [
            'tipe' => '2',
            'offset' => $offset,
            'query' => $data['rows'],
            'link' => load_pagination($data['count'], $data['limit'], $offset, 'paging2', 'filter_mahasiswa2'),
            'total_row' => total_row($data['count'], $data['limit'], $offset),
        ]);
    }

    public function save(Request $request, $PembimbingSkripsi = '', $TahunID = '')
    {
        $checkID1 = $request->input('checkID1', []);
        $this->service->assignPembimbing($checkID1, $PembimbingSkripsi);

        return response('success');
    }

    public function delete(Request $request, $PembimbingSkripsi = '', $TahunID = '')
    {
        $checkID2 = $request->input('checkID2', []);
        $this->service->clearPembimbing($checkID2);

        return response('success');
    }
}
