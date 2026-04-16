<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\ApprovalPengajuanProposalService;

class ApprovalPengajuanProposalController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ApprovalPengajuanProposalService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');
            
            $ext_uri = '';
            if (strpos($request->segment(2), 'perpustakaan') !== false) {
                $ext_uri = '/perpustakaan';
            }

            $this->Create = cek_level($levelUser, 'c_approval_pengajuan_proposal' . $ext_uri, 'Create');
            $this->Update = cek_level($levelUser, 'c_approval_pengajuan_proposal' . $ext_uri, 'Update');
            $this->Delete = cek_level($levelUser, 'c_approval_pengajuan_proposal' . $ext_uri, 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        return response('index');
    }

    public function perpustakaan()
    {
        log_akses('View', 'Melihat Daftar Data Pengajuan Proposal');
        return view('approval_pengajuan_proposal.v_approval_pengajuan_proposal_perpustakaan');
    }

    public function search_perpustakaan(Request $request, $offset = 0)
    {
        $programID      = $request->input('programID', '');
        $prodiID        = $request->input('prodiID', '');
        $tahunID        = $request->input('tahunID', '');
        $kurikulumID    = $request->input('kurikulumID', '');
        $tahunMasuk     = $request->input('tahunMasuk', '');
        $kelasID        = $request->input('kelasID', '');
        $statusPindahan = $request->input('statusPindahan', '');
        $keyword        = $request->input('keyword', '');

        $type = 'perpustakaan';
        $limit = 20;

        $jml = $this->service->countData($type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword);
        
        $data = [
            'offset' => $offset,
            'query' => $this->service->getData($limit, $offset, $type, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search_perpustakaan', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete
        ];

        return view('approval_pengajuan_proposal.s_approval_pengajuan_proposal_perpustakaan', $data);
    }

    public function pengajuan_proposal(Request $request)
    {
        $id = $request->input('id');
        $pengajuan_proposal = $request->input('pengajuan_proposal');
        $userID = Session::get('UserID');

        if ($this->Update == 'YA') {
            $updated = $this->service->processApproval($id, $pengajuan_proposal, $userID);
            if ($updated !== false) {
                return response()->json(['status' => 1, 'message' => 'Data berhasil diproses !.']);
            }
        }
        
        return response()->json(['status' => 0, 'message' => 'Data gagal diproses !.']);
    }

    public function pengajuan_proposal_all(Request $request)
    {
        $selected = $request->input('selected', []);
        $pengajuan_proposal = $request->input('pengajuan_proposal');
        $userID = Session::get('UserID');

        if ($this->Update == 'YA' && !empty($selected)) {
            $updated = $this->service->processApprovalBulk($selected, $pengajuan_proposal, $userID);
            if ($updated !== false) {
                return response()->json(['status' => 1, 'message' => 'Data berhasil diproses !.']);
            }
        }
        
        return response()->json(['status' => 0, 'message' => 'Data gagal diproses !.']);
    }

    public function changeKurikulum(Request $request)
    {
        $programID = $request->input('programID', '');
        $prodiID = $request->input('prodiID', '');
        
        $listData = $this->service->getKurikulum($programID, $prodiID);
        
        $temp = '<option value="">-- Pilih Semua --</option>';
        if (count($listData) > 0) {
            foreach ($listData as $value) {
                $temp .= '<option value="' . $value->kurikulumID . '">' . $value->namaKurikulum . '</option>';
            }
        } else {
            $temp = '<option value="">-- Maaf Kurikulum Tidak Ditemukan --</option>';
        }
        
        return response($temp);
    }
    
    public function changeKelas(Request $request)
    {
        $prodiID = $request->input('prodiID', '');
        
        $listData = $this->service->getKelas($prodiID);
        
        $temp = '<option value="">-- Pilih Semua --</option>';
        if (count($listData) > 0) {
            foreach ($listData as $value) {
                $temp .= '<option value="' . $value->kelasID . '">' . $value->namaKelas . '</option>';
            }
        } else {
            $temp = '<option value="">-- Maaf Kelas Tidak Ditemukan --</option>';
        }
        
        return response($temp);
    }
    
    public function changeTahunMasuk(Request $request)
    {
        $programID = $request->input('programID', '');
        $prodiID = $request->input('prodiID', '');
        
        $listData = $this->service->getTahunMasuk($programID, $prodiID);
        
        $temp = '<option value="">-- Pilih Semua --</option>';
        if (count($listData) > 0) {
            foreach ($listData as $value) {
                $temp .= '<option value="' . $value->tahunMasuk . '">' . $value->tahunMasuk . '</option>';
            }
        } else {
            $temp = '<option value="">-- Maaf Tahun Masuk Tidak Ditemukan --</option>';
        }
        
        return response($temp);
    }
}
