<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Services\MonitoringBimbinganProposalService;

class MonitoringBimbinganProposalController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(MonitoringBimbinganProposalService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');
            $this->Create = cek_level($levelUser, 'c_monitoring_bimbingan_proposal', 'Create');
            $this->Update = cek_level($levelUser, 'c_monitoring_bimbingan_proposal', 'Update');
            $this->Delete = cek_level($levelUser, 'c_monitoring_bimbingan_proposal', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        return view('monitoring_bimbingan_proposal.v_monitoring_bimbingan_proposal', [
            'Create' => $this->Create,
            'dataTahun' => $this->service->getTahunOptions(),
            'angkatan' => $this->service->getAngkatanOptions()
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID = $request->input('TahunID', '');
        $ProgramID = $request->input('ProgramID', '');
        $ProdiID = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');

        $limit = 10;
        $jml = $this->service->countData($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword);
        $query = $this->service->getData($limit, $offset, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword);

        return view('monitoring_bimbingan_proposal.s_monitoring_bimbingan_proposal', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'TahunID' => $TahunID
        ]);
    }

    public function detailBimbingan_proposal($SkripsiID)
    {
        $data = $this->service->getBimbinganLogs($SkripsiID);

        return view('monitoring_bimbingan_proposal.detail_monitoring_bimbingan_proposal', [
            'skripsi' => $data['skripsi'],
            'getBimbinganProposal' => $data['getBimbinganProposal']
        ]);
    }

    public function pdf_kartu_bimbingan(Request $request)
    {
        $SkripsiID = $request->input('SkripsiID', '');
        $skripsi = DB::table('skripsi')->where('ID', $SkripsiID)->first();

        if (!$skripsi) {
            return abort(404, 'Data Skripsi Tidak Ditemukan');
        }

        $mahasiswa = get_id($skripsi->MhswID, 'mahasiswa');
        $identitas = DB::table('identitas')->first();
        $getBimbinganProposal = DB::table('bimbingan_proposal')->where('SkripsiID', $skripsi->ID)->orderBy('Tanggal', 'ASC')->get();
        $bimbingan_proposal = DB::table('setup_bimbingan_proposal')->where('ProdiID', $skripsi->ProdiID)->first();

        $dosenPembimbingProposal = get_id($skripsi->PembimbingProposal, 'dosen');
        $tahun = get_id($skripsi->TahunID, 'tahun');

        $pem_proposal = explode(',', $skripsi->PembimbingProposal);
        $total_minimal_bimbingan = $bimbingan_proposal ? (count($pem_proposal) * $bimbingan_proposal->MinBimbingan) : 0;

        $data = [
            'identitas' => $identitas,
            'skripsi' => $skripsi,
            'mahasiswa' => $mahasiswa,
            'getBimbinganProposal' => $getBimbinganProposal,
            'dosenPembimbingProposal' => $dosenPembimbingProposal,
            'tahun' => $tahun,
            'total_minimal_bimbingan' => $total_minimal_bimbingan,
            'dosenPembimbing2' => $skripsi->Pembimbing2 ? get_id($skripsi->Pembimbing2, 'dosen') : null
        ];

        // In CI3, custom chtml2pdf library was used. We replicate its rendering concept using the view.
        // It requires a proper PDF converter like mPDF or dompdf integration in Laravel if available,
        // Assuming chtml2pdf is globally available in helpers or we just return the view.
        if (class_exists('Chtml2pdf')) {
            $chtml2pdf = new \Chtml2pdf();
            $content = view('monitoring_bimbingan_proposal.p_kartu_bimbingan_proposalNew', $data)->render();
            $chtml2pdf->cetak("P", "A4", $content, "Kartu Bimbingan " . ($mahasiswa->NPM ?? ''));
            return;
        }

        // Fallback for visual display if PDF engine is not configured in this Laravel state yet
        return view('monitoring_bimbingan_proposal.p_kartu_bimbingan_proposalNew', $data);
    }
}
