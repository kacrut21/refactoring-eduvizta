<?php

namespace App\Http\Controllers;

use App\Services\ListNilaiMahasiswaKknService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ListNilaiMahasiswaKknController extends Controller
{
    protected ListNilaiMahasiswaKknService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ListNilaiMahasiswaKknService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_list_nilai_mahasiswa_kkn', 'Create');
            $this->Update = cek_level($levelUser, 'c_list_nilai_mahasiswa_kkn', 'Update');
            $this->Delete = cek_level($levelUser, 'c_list_nilai_mahasiswa_kkn', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Nilai Mahasiswa KKN');

        return view('list_nilai_mahasiswa_kkn.v_list_nilai_mahasiswa_kkn', [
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
        $periodeKKNID = $request->input('PeriodeKKNID', $request->input('PeriodekknID', ''));
        $limit = 10;
        $jumlah = $this->service->countDataNilaiMahasiswaKkn($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID);
        $query = $this->service->getDataNilaiMahasiswaKkn($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID);

        return view('list_nilai_mahasiswa_kkn.s_list_nilai_mahasiswa_kkn', [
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
            $html .= "<option value='$d->ID'>$d->NamaPeriode</option>";
        }
        if (count($datas) === 0) {
            $html .= "<option value=''>Tidak Ada Periode kkn di tahun semester yang dipilih</option>";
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
        $periodeKKNID = $request->input('PeriodeKKNID', $request->input('PeriodekknID', ''));

        $content = cetak_header_excel() . view('list_nilai_mahasiswa_kkn.ex_list_nilai_mahasiswa_kkn', [
            'offset' => 0,
            'query' => $this->service->getDataNilaiMahasiswaKkn(10000000, 0, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID),
        ])->render();
        $filename = 'data_list_nilai_mahasiswa_kkn_' . date('d-m-Y') . '.xls';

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