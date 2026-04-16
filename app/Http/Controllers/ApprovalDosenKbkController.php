<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\ApprovalDosenKbkService;
use Illuminate\Support\Facades\DB;

class ApprovalDosenKbkController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ApprovalDosenKbkService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');
            $this->Create = cek_level($levelUser, 'c_approval_dosen_kbk', 'Create');
            $this->Update = cek_level($levelUser, 'c_approval_dosen_kbk', 'Update');
            $this->Delete = cek_level($levelUser, 'c_approval_dosen_kbk', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        // Breadcrumb is generally handled by layout now, but keeping data fetch
        $dataTahun = DB::table('tahun')->select('ID', 'TahunID', 'Nama', 'Semester', 'ProsesBuka')->orderBy('TahunID', 'DESC')->get();
        
        $angkatan = DB::table('mahasiswa')
            ->select('TahunMasuk')
            ->whereNotNull('TahunMasuk')
            ->where('TahunMasuk', '!=', '')
            ->groupBy('TahunMasuk')
            ->orderBy('TahunMasuk', 'DESC')
            ->get();

        $dosenKbkData = $this->service->getDosenKbkList();

        return view('approval_dosen_kbk.v_approval_dosen_kbk', [
            'Create' => $this->Create,
            'dataTahun' => $dataTahun,
            'angkatan' => $angkatan,
            'ListDosenDosenKBK' => $dosenKbkData['list'],
            'khusus' => $dosenKbkData['khusus']
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID = $request->input('TahunID', '');
        $ProgramID = $request->input('ProgramID', '');
        $ProdiID = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $DosenKBK = $request->input('DosenKBK', '');

        $limit = 10;
        $jml = $this->service->countData($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $DosenKBK);
        $query = $this->service->getData($limit, $offset, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $DosenKBK);

        $arrListDosenKBK = $this->service->getDosenKbkArrayForSearch($TahunID);

        return view('approval_dosen_kbk.s_approval_dosen_kbk', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
            'TahunID' => $TahunID,
            'arrListDosenKBK' => $arrListDosenKBK
        ]);
    }

    public function approve(Request $request)
    {
        $selected = $request->input('selected', []);
        $status_approve = $request->input('status_approve');

        // Extract Skripsi IDs
        // In CI3 the view sent `SkripsiID` directly in checkID
        $success = $this->service->processApproval($selected, $status_approve);

        if ($success > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data berhasil diproses !.'
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Data gagal diproses !.'
            ]);
        }
    }
}
