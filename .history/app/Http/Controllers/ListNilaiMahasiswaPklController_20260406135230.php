<?php

namespace App\Http\Controllers;

use App\Services\ListNilaiMahasiswaPklService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ListNilaiMahasiswaPklController extends Controller
{
    protected ListNilaiMahasiswaPklService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ListNilaiMahasiswaPklService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_list_nilai_mahasiswa_pkl', 'Create');
            $this->Update = cek_level($levelUser, 'c_list_nilai_mahasiswa_pkl', 'Update');
            $this->Delete = cek_level($levelUser, 'c_list_nilai_mahasiswa_pkl', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Nilai Mahasiswa PKL');

        return view('list_nilai_mahasiswa_pkl.v_list_nilai_mahasiswa_pkl', [
            'angkatan' => $this->service->getAngkatanOptions(),
            'tahunOptions' => $this->service->getTahunOptions(),
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');
        $tahunID = $request->input('TahunID', '');
        $periodePKLID = $request->input('PeriodePKLID', '');
        $limit = 10;
        $jumlah = $this->service->countDataNilaiMahasiswaPkl($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID);
        $query = $this->service->getDataNilaiMahasiswaPkl($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID);

        return view('list_nilai_mahasiswa_pkl.s_list_nilai_mahasiswa_pkl', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jumlah, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jumlah, $limit, $offset),
            'Update' => $this->Update,
        ]);
    }

    public function getPeriode(Request $request)
    {
        $tahunID = $request->input('TahunID', $request->input('tahun', ''));
        $datas = $this->service->getPeriodeOptions($tahunID);
        $html = '';

        foreach ($datas as $d) {
            $html .= "<option value='$d->ID'>$d->LabelPeriode</option>";
        }
        if (count($datas) === 0) {
            $html .= "<option value=''>Tidak Ada Periode PKL di tahun semester yang dipilih</option>";
        }

        return response($html);
    }

    public function excel(Request $request)
    {
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');
        $tahunID = $request->input('TahunID', '');
        $periodePKLID = $request->input('PeriodePKLID', '');

        $content = cetak_header_excel() . view('list_nilai_mahasiswa_pkl.ex_list_nilai_mahasiswa_pkl', [
            'offset' => 0,
            'query' => $this->service->getDataNilaiMahasiswaPkl(10000000, 0, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID),
        ])->render();
        $filename = 'data_list_nilai_mahasiswa_pkl_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function publish_ke_mahasiswa(Request $request)
    {
        $selected = $request->input('selected', []);
        $statusPublish = (int) $request->input('status_publish', 0);
        $userId = Session::get('UserID');
        $success = $this->service->publishKeMahasiswa($selected, $statusPublish, $userId);

        if ($success > 0) {
            return response()->json([
                'status' => 1,
                'message' => 'Data berhasil diproses !.',
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Data gagal diproses !.',
        ]);
    }
}