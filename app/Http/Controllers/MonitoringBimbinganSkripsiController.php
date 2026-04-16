<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Services\MonitoringBimbinganSkripsiService;

class MonitoringBimbinganSkripsiController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(MonitoringBimbinganSkripsiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');
            $this->Create = cek_level($levelUser, 'c_monitoring_bimbingan_skripsi', 'Create');
            $this->Update = cek_level($levelUser, 'c_monitoring_bimbingan_skripsi', 'Update');
            $this->Delete = cek_level($levelUser, 'c_monitoring_bimbingan_skripsi', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        return view('monitoring_bimbingan_skripsi.v_monitoring_bimbingan_skripsi', [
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

        return view('monitoring_bimbingan_skripsi.s_monitoring_bimbingan_skripsi', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'TahunID' => $TahunID
        ]);
    }

    public function detailBimbingan_skripsi($SkripsiID)
    {
        $data = $this->service->getBimbinganLogs($SkripsiID);

        return view('monitoring_bimbingan_skripsi.detail_monitoring_bimbingan_skripsi', [
            'skripsi' => $data['skripsi'],
            'getBimbinganSkripsi' => $data['getBimbinganSkripsi']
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
        $getBimbinganSkripsi = DB::table('bimbingan_skripsi')->where('SkripsiID', $skripsi->ID)->orderBy('Tanggal', 'ASC')->get();
        
        $jenjang = get_id($mahasiswa->JenjangID, 'jenjang');
        $istilah = $jenjang->IstilahTugasAkhir ?? 'SKRIPSI';

        $setup_bimbingan = DB::table('setup_bimbingan_ta')->where('ProdiID', $mahasiswa->ProdiID)->first();
        $minimal_bimbingan = $setup_bimbingan ? $setup_bimbingan->MinBimbingan : 0;

        $pem_skripsi = explode(',', $skripsi->PembimbingSkripsi);
        $total_minimal_bimbingan = count($pem_skripsi) * $minimal_bimbingan;

        $dosenPembimbingSkripsi_1 = isset($pem_skripsi[0]) ? get_id($pem_skripsi[0], 'dosen') : null;
        $dosenPembimbingSkripsi_2 = isset($pem_skripsi[1]) ? get_id($pem_skripsi[1], 'dosen') : null;
        $tahun = get_id($skripsi->TahunID, 'tahun');

        $data = [
            'identitas' => $identitas,
            'skripsi' => $skripsi,
            'mahasiswa' => $mahasiswa,
            'getBimbinganSkripsi' => $getBimbinganSkripsi,
            'dosenPembimbingSkripsi_1' => $dosenPembimbingSkripsi_1,
            'dosenPembimbingSkripsi_2' => $dosenPembimbingSkripsi_2,
            'tahun' => $tahun,
            'total_minimal_bimbingan' => $total_minimal_bimbingan,
            'istilah' => $istilah
        ];

        if (class_exists('Chtml2pdf')) {
            $chtml2pdf = new \Chtml2pdf();
            $content = view('monitoring_bimbingan_skripsi.p_kartu_bimbingan_skripsiNew', $data)->render();
            $chtml2pdf->cetak("P", "A4", $content, "Kartu Bimbingan " . ($mahasiswa->NPM ?? ''));
            return;
        }

        return view('monitoring_bimbingan_skripsi.p_kartu_bimbingan_skripsiNew', $data);
    }
}
