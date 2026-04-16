<?php

namespace App\Http\Controllers;

use App\Services\ListPendaftaranKknService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ListPendaftaranKknController extends Controller
{
    protected ListPendaftaranKknService $service;
    public $Delete;

    public function __construct(ListPendaftaranKknService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Delete = cek_level($levelUser, 'c_list_pendaftaran_kkn', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        return view('list_pendaftaran_kkn.v_list_pendaftaran_kkn', [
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
        $approval = $request->input('Approval', '');
        $limit = 10;
        $jumlah = $this->service->countDataPengajuanMahasiswaKKN($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval);
        $query = $this->service->getDataPengajuanMahasiswaKKN($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval);

        return view('list_pendaftaran_kkn.s_list_pendaftaran_kkn', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jumlah, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jumlah, $limit, $offset),
            'Delete' => $this->Delete,
            'service' => $this->service,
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
            $html .= "<option value=''>Tidak Ada Periode PKL di tahun semester yang dipilih</option>";
        }

        return response($html);
    }

    public function detailKknMhsw(Request $request)
    {
        $userId = $request->input('user_id');
        $periodeKKNID = $request->input('PeriodeKKNID');

        return view('list_pendaftaran_kkn.detail_mahasiswa_pendaftaran_kkn', [
            'mahasiswa_kkn' => $this->service->getDetailMahasiswaKkn($userId, $periodeKKNID),
        ]);
    }

    public function approve(Request $request)
    {
        $userId = $request->input('user_id');
        $periodeKKNID = $request->input('PeriodeKKNID');
        $approve = $request->input('approve');

        $updateData = $this->service->updateApprove($userId, $periodeKKNID, $approve);
        if ($updateData) {
            $mahasiswaKkn = $this->service->getPengajuanRow($userId, $periodeKKNID);
            log_akses('Update', 'Melakukan Approval Pengajuan PKL ' . ($mahasiswaKkn->NamaIndustri ?? ''));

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

    public function excel(Request $request)
    {
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');
        $tahunID = $request->input('TahunID', '');
        $periodeKKNID = $request->input('PeriodeKKNID', $request->input('PeriodekknID', ''));
        $approval = $request->input('Approval', '');

        $data = [
            'query' => $this->service->getDataPengajuanMahasiswaKKN(10000000, 0, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodeKKNID, $approval),
            'service' => $this->service,
        ];

        $content = cetak_header_excel() . view('list_pendaftaran_kkn.ex_list_pendaftaran_kkn', $data)->render();
        $filename = 'data_list_pendaftaran_kkn_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            $row = get_id($id, 'mahasiswa');
            $dataPengajuan = $this->service->getMahasiswaKknById($id);
            if ($dataPengajuan) {
                $this->service->deletePengajuanByUserAndPeriode($dataPengajuan->user_id, $dataPengajuan->PeriodeKKNID);
            }

            log_akses('Hapus', 'Menghapus Data Pengajuan Pendaftaran PKL ' . ($row->NPM ?? ''), $row->ID ?? '', 'mahasiswa_kkn');
            $html .= '<script>$(".mahasiswa_' . $id . '").remove();</script>';
        }

        return $html;
    }
}
