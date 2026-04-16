<?php

namespace App\Http\Controllers;

use App\Services\SetPembimbingPklService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetPembimbingPklController extends Controller
{
    protected SetPembimbingPklService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SetPembimbingPklService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_set_pembimbing_pkl', 'Create');
            $this->Update = cek_level($levelUser, 'c_set_pembimbing_pkl', 'Update');
            $this->Delete = cek_level($levelUser, 'c_set_pembimbing_pkl', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Pembimbing PKL');

        return view('set_pembimbing_pkl.v_set_pembimbing_pkl', [
            'Create' => $this->Create,
            'prodiOptions' => $this->service->getProdiOptions(),
            'tahunOptions' => $this->service->getTahunOptions(),
        ]);
    }

    public function getPeriode(Request $request)
    {
        $tahunID = $request->input('TahunID', '');
        $datas = $this->service->getPeriodeOptions($tahunID);
        $html = '<option value="">-- ' . __('header_lang.view_all') . ' --</option>';

        foreach ($datas as $row) {
            $html .= '<option value="' . $row->ID . '">' . $row->NamaPeriode . '</option>';
        }

        if (count($datas) === 0) {
            $html = '<option value="">Belum Ada Periode PKL di Tahun Akademik Ini</option>';
        }

        return response($html);
    }

    public function search(Request $request, $offset = 0)
    {
        $prodiID = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $tahunID = $request->input('TahunID', '');
        $periodePKLID = $request->input('PeriodePKLID', '');

        if (empty($periodePKLID)) {
            return response('<center><h4>Belum Ada Periode PKL di Tahun Akademik Ini</h4></center>');
        }

        $limit = 100;
        $jumlah = $this->service->countAllDosen($prodiID, $keyword, $tahunID, $periodePKLID);
        $query = $this->service->getDosenList($limit, $offset, $prodiID, $keyword, $tahunID, $periodePKLID);

        return view('set_pembimbing_pkl.s_set_pembimbing_pkl', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jumlah, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jumlah, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
            'PeriodePKLID' => $periodePKLID,
        ]);
    }

    public function add_student($pemid = '', $PeriodePKLID = '')
    {
        return view('set_pembimbing_pkl.f_set_mahasiswa', [
            'save' => 1,
            'PembimbingIDactive' => $pemid,
            'PeriodePKLID' => $PeriodePKLID,
            'angkatanOptions' => $this->service->getAngkatanOptions(),
            'dosenOptions' => $this->service->getAllDosenOptions(),
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function statusbimbingan($dos = '', $PeriodePKLID = '')
    {
        return view('set_pembimbing_pkl.f_statusbimbingan', [
            'save' => 1,
            'PembimbingIDactive' => $dos,
            'dsn' => $this->service->getDosenById($dos),
            'pemid' => $dos,
            'PeriodePKLID' => $PeriodePKLID,
            'angkatanOptions' => $this->service->getAngkatanOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function search_statusbimbingan(Request $request)
    {
        return view('set_pembimbing_pkl.s_f_statusbimbingan', [
            'query' => $this->service->getStatusBimbinganList(
                $request->input('pemid'),
                $request->input('PeriodePKLID'),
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
            $request->input('PeriodePKLID', '')
        );

        return view('set_pembimbing_pkl.s_mahasiswa_set_pembimbing_pkl1', [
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
            $request->input('PeriodePKLID', '')
        );

        return view('set_pembimbing_pkl.s_mahasiswa_set_pembimbing_pkl1', [
            'tipe' => '2',
            'offset' => $offset,
            'query' => $data['rows'],
            'link' => load_pagination($data['count'], $data['limit'], $offset, 'paging2', 'filter_mahasiswa2'),
            'total_row' => total_row($data['count'], $data['limit'], $offset),
        ]);
    }

    public function save(Request $request, $PembimbingPKL = '', $PeriodePKLID = '')
    {
        $checkID1 = $request->input('checkID1', []);
        $this->service->assignPembimbing($checkID1, $PembimbingPKL);

        return response('success');
    }

    public function delete(Request $request, $PembimbingPKL = '', $PeriodePKLID = '')
    {
        $checkID2 = $request->input('checkID2', []);
        $this->service->clearPembimbing($checkID2);

        return response('success');
    }
}