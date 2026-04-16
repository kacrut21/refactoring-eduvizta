<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\SetPembimbingProposalService;

class SetPembimbingProposalController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SetPembimbingProposalService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_set_pembimbing_proposal', 'Create');
            $this->Update = cek_level($levelUser, 'c_set_pembimbing_proposal', 'Update');
            $this->Delete = cek_level($levelUser, 'c_set_pembimbing_proposal', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        return view('set_pembimbing_proposal.v_set_pembimbing_proposal', [
            'Create' => cek_level(session('LevelUser'), 'c_set_pembimbing_proposal', 'Create'),
            'TahunOptions' => $this->service->getTahunOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $limit = 100;
        $prodiID = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $tahunID = $request->input('TahunID', '');

        $totalRows = $this->service->getDosenListCount($prodiID, $keyword, $tahunID);
        $query = $this->service->getDosenList($limit, $offset, $prodiID, $keyword, $tahunID);

        return view('set_pembimbing_proposal.s_set_pembimbing_proposal', [
            'query' => $query,
            'offset' => $offset,
            'link' => load_pagination($totalRows, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($totalRows, $limit, $offset),
            'Update' => cek_level(session('LevelUser'), 'c_set_pembimbing_proposal', 'Update'),
            'Delete' => cek_level(session('LevelUser'), 'c_set_pembimbing_proposal', 'Delete'),
            'TahunID' => $tahunID,
        ]);
    }

    public function add_student($pemid = '', $TahunID = '')
    {
        return view('set_pembimbing_proposal.f_set_mahasiswa', [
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
        return view('set_pembimbing_proposal.f_statusbimbingan', [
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
        $dos = $request->input('pemid');
        $tahunID = $request->input('TahunID');
        $prodiID = $request->input('ProdiID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');

        $query = $this->service->getMahasiswaBimbinganProposal($dos, $tahunID, $prodiID, $tahunMasuk);

        return view('set_pembimbing_proposal.s_f_statusbimbingan', [
            'query' => $query,
        ]);
    }

    public function paging(Request $request, $offset = 0)
    {
        $limit = 10;
        $tahunID = $request->input('TahunID');
        $prodiID = $request->input('ProdiID', '');
        $programID = $request->input('ProgramID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');

        $totalRows = $this->service->getAvailableMahasiswaCount($programID, $prodiID, $tahunMasuk, $keyword, $tahunID);
        // Force limit equal to total rows to bypass real pagination (consistent with CI3 behavior)
        $limit = $totalRows > 0 ? $totalRows : 1;
        $query = $this->service->getAvailableMahasiswa($offset, $limit, $programID, $prodiID, $tahunMasuk, $keyword, $tahunID);

        return view('set_pembimbing_proposal.s_mahasiswa_set_pembimbing_proposal1', [
            'query' => $query,
            'offset' => $offset,
            'tipe' => '1',
            'link' => load_pagination($totalRows, $limit, $offset, 'paging', 'filter_mahasiswa'),
            'total_row' => total_row($totalRows, $limit, $offset),
        ]);
    }

    public function paging2(Request $request, $offset = 0)
    {
        $limit = 10;
        $tahunID = $request->input('TahunID');
        $pembimbingID = $request->input('PembimbingID', '');
        $keyword = $request->input('keyword', '');

        $totalRows = $this->service->getAssignedMahasiswaCount($pembimbingID, $keyword, $tahunID);
        // Force limit equal to total rows to bypass real pagination (consistent with CI3 behavior)
        $limit = $totalRows > 0 ? $totalRows : 1;
        $query = $this->service->getAssignedMahasiswa($offset, $limit, $pembimbingID, $keyword, $tahunID);

        return view('set_pembimbing_proposal.s_mahasiswa_set_pembimbing_proposal1', [
            'query' => $query,
            'offset' => $offset,
            'tipe' => '2',
            'link' => load_pagination($totalRows, $limit, $offset, 'paging2', 'filter_mahasiswa2'),
            'total_row' => total_row($totalRows, $limit, $offset),
        ]);
    }

    public function save(Request $request, $PembimbingProposal = '', $TahunID = '')
    {
        $checkID1 = $request->input('checkID1', []);
        $this->service->assignPembimbing($checkID1, $PembimbingProposal);

        return response('success');
    }

    public function delete(Request $request, $PembimbingProposal = '', $TahunID = '')
    {
        $checkID2 = $request->input('checkID2', []);
        $this->service->clearPembimbing($checkID2);

        return response('success');
    }
}
