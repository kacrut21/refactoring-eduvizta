<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\LihatNilaiPengajuanProposalService;

class LihatNilaiPengajuanProposalController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(LihatNilaiPengajuanProposalService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');

            $this->Create = cek_level($levelUser, 'c_lihat_nilai_pengajuan_proposal', 'Create');
            $this->Update = cek_level($levelUser, 'c_lihat_nilai_pengajuan_proposal', 'Update');
            $this->Delete = cek_level($levelUser, 'c_lihat_nilai_pengajuan_proposal', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Daftar Data Nilai Pengajuan Proposal');
        return view('lihat_nilai_pengajuan_proposal.v_lihat_nilai_pengajuan_proposal');
    }

    public function search(Request $request, $offset = 0)
    {
        $programID      = $request->input('programID', '');
        $prodiID        = $request->input('prodiID', '');
        $tahunID        = $request->input('tahunID', '');
        $kurikulumID    = $request->input('kurikulumID', '');
        $tahunMasuk     = $request->input('tahunMasuk', '');
        $kelasID        = $request->input('kelasID', '');
        $statusPindahan = $request->input('statusPindahan', '');
        $keyword        = $request->input('keyword', '');

        $limit = 20;
        $jml = $this->service->countData($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword);

        $data = [
            'offset'    => $offset,
            'query'     => $this->service->getData($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword),
            'link'      => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update'    => $this->Update,
            'Delete'    => $this->Delete
        ];

        return view('lihat_nilai_pengajuan_proposal.s_lihat_nilai_pengajuan_proposal', $data);
    }

    public function changeKurikulum(Request $request)
    {
        $programID = $request->input('programID', '');
        $prodiID   = $request->input('prodiID', '');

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
        $prodiID   = $request->input('prodiID', '');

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
