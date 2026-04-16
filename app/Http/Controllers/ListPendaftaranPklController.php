<?php

namespace App\Http\Controllers;

use App\Services\ListPendaftaranPklService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ListPendaftaranPklController extends Controller
{
    protected ListPendaftaranPklService $service;
    public $Delete;

    public function __construct(ListPendaftaranPklService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Delete = cek_level($levelUser, 'c_list_pendaftaran_pkl', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        return view('list_pendaftaran_pkl.v_list_pendaftaran_pkl', [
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
        $jumlah = $this->service->countDataPengajuanMahasiswaPKL($tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID);
        $query = $this->service->getDataPengajuanMahasiswaPKL($limit, $offset, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID);

        return view('list_pendaftaran_pkl.s_list_pendaftaran_pkl', [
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
            $html .= "<option value='$d->ID'>$d->LabelPeriode</option>";
        }
        if (count($datas) === 0) {
            $html .= "<option value=''>Tidak Ada Periode PKL di tahun semester yang dipilih</option>";
        }

        return response($html);
    }

    public function detailPklMhsw(Request $request)
    {
        return view('list_pendaftaran_pkl.detail_mahasiswa_pendaftaran_pkl', [
            'mahasiswa_pkl' => $this->service->getDetailMahasiswaPkl($request->input('user_id'), $request->input('PeriodePKLID')),
        ]);
    }

    public function pembimbingpkl(Request $request)
    {
        return view('list_pendaftaran_pkl.set_pembimbing_pkl', [
            'mahasiswa_pkl' => $this->service->getPembimbingModalData($request->input('user_id'), $request->input('PeriodePKLID')),
            'listDosen' => $this->service->getDosenOptions(),
        ]);
    }

    public function uploadfilesurat(Request $request)
    {
        return view('list_pendaftaran_pkl.upload_surat_pkl', [
            'mahasiswa_pkl' => $this->service->getPembimbingModalData($request->input('user_id'), $request->input('PeriodePKLID')),
        ]);
    }

    public function save_pemb(Request $request)
    {
        $userId = $request->input('user_id');
        $periodePKLID = $request->input('PeriodePKLID');
        $pembimbingPKL = $request->input('PembimbingPKL');
        $updateData = $this->service->updatePembimbing($userId, $periodePKLID, $pembimbingPKL);

        if ($updateData) {
            $mahasiswaPkl = $this->service->getPengajuanRow($userId, $periodePKLID);
            log_akses('Update', 'Melakukan Set Pembimbing di Pengajuan PKL ' . ($mahasiswaPkl->NamaIndustri ?? ''));

            return response()->json([
                'status' => 1,
                'message' => 'Data berhasil diproses !.',
                'type' => 'success',
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Data gagal diproses !.',
            'type' => 'error',
        ]);
    }

    public function run_upload_file_surat(Request $request)
    {
        $userId = $request->input('user_id');
        $periodePKLID = $request->input('PeriodePKLID');
        $row = $this->service->getPengajuanRow($userId, $periodePKLID);
        $directory = CLIENT_PATH . DIRECTORY_SEPARATOR . 'surat_pengantar_pkl';
        create_dir($directory);

        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return response()->json([
                'status' => 'error',
                'msg' => 'File gagal diupload',
            ]);
        }

        $extension = strtolower($request->file('file')->getClientOriginalExtension());
        if (!in_array($extension, ['doc', 'docx', 'pdf'], true)) {
            return response()->json([
                'status' => 'error',
                'msg' => 'The filetype you are attempting to upload is not allowed.',
            ]);
        }

        $fileName = $request->file('file')->getClientOriginalName();
        $request->file('file')->move($directory, $fileName);

        if (!empty($row?->FileSurat) && $row->FileSurat !== $fileName) {
            $oldPath = $directory . DIRECTORY_SEPARATOR . $row->FileSurat;
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $this->service->updateFileSurat($userId, $periodePKLID, $fileName);

        return response()->json([
            'status' => 'success',
        ]);
    }

    public function approve(Request $request)
    {
        $userId = $request->input('user_id');
        $periodePKLID = $request->input('PeriodePKLID');
        $approve = $request->input('approve');

        $updateData = $this->service->updateProposalApproval($userId, $periodePKLID, $approve);
        if ($updateData) {
            $mahasiswaPkl = $this->service->getPengajuanRow($userId, $periodePKLID);
            log_akses('Update', 'Melakukan Approval Pengajuan PKL ' . ($mahasiswaPkl->NamaIndustri ?? ''));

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
        $periodePKLID = $request->input('PeriodePKLID', '');

        $data = [
            'query' => $this->service->getDataPengajuanMahasiswaPKL(10000000, 0, $tahunID, $programID, $prodiID, $tahunMasuk, $keyword, $periodePKLID),
            'service' => $this->service,
        ];

        $content = cetak_header_excel() . view('list_pendaftaran_pkl.ex_list_pendaftaran_pkl', $data)->render();
        $filename = 'data_list_pendaftaran_pkl_' . date('d-m-Y') . '.xls';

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
            $dataPengajuan = $this->service->getMahasiswaPklById($id);
            if ($dataPengajuan) {
                $this->service->deletePengajuanByUserAndPeriode($dataPengajuan->user_id, $dataPengajuan->PeriodePKLID);
            }

            log_akses('Hapus', 'Menghapus Data Pengajuan Pendaftaran PKL ' . ($row->NPM ?? ''), $row->ID ?? '', 'mahasiswa_pkl');
            $html .= '<script>$(".mahasiswa_' . $id . '").remove();</script>';
        }

        return $html;
    }
}