<?php

namespace App\Http\Controllers;

use App\Services\ListMahasiswaSkripsiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ListMahasiswaSkripsiController extends Controller
{
    protected ListMahasiswaSkripsiService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ListMahasiswaSkripsiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_list_mahasiswa_skripsi', 'Create');
            $this->Update = cek_level($levelUser, 'c_list_mahasiswa_skripsi', 'Update');
            $this->Delete = cek_level($levelUser, 'c_list_mahasiswa_skripsi', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        $data['Create'] = $this->Create;
        $data['dataTahun'] = $this->service->getDataTahunSemester();
        $data['angkatan'] = $this->service->getDataTahunAngkatan();

        return view('list_mahasiswa_skripsi.v_list_mahasiswa_skripsi', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $TahunMasuk = $request->input('TahunMasuk', '');
        $TahunID = $request->input('TahunID', '');
        $ProgramID = $request->input('ProgramID', '');
        $ProdiID = $request->input('ProdiID', '');
        $keyword = $request->input('keyword', '');
        $PengajuanProposal = $request->input('PengajuanProposal', '');

        $limit = 10;
        $jml = $this->service->countData($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal);

        $data['offset'] = $offset;
        $data['query'] = $this->service->getData($limit, $offset, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $PengajuanProposal);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['ListDosenPembimbingSkripsi'] = $this->service->getListDosenPembimbingSkripsi($TahunID);
        $data['ListDosenPembimbingProposal'] = $this->service->getListDosenPembimbingProposal($TahunID);
        $data['ListDosenDosenKBK'] = $this->service->getListDosenDosenKBK($TahunID);
        $data['TahunID'] = $TahunID;
        $data['hilangkan_dosen_kbk'] = $this->service->getHilangkanDosenKbk();

        return view('list_mahasiswa_skripsi.s_list_mahasiswa_skripsi_form_pembimbing_baru', $data);
    }

    public function edit_pembimbing_skripsi(Request $request)
    {
        $updated = $this->service->updateOrCreatePembimbingSkripsi(
            $request->input('ID', ''),
            $request->input('PembimbingID', ''),
            Session::get('UserID')
        );

        return response($updated ? 'success' : 'notfound');
    }

    public function edit_pembimbing_proposal(Request $request)
    {
        $updated = $this->service->updateOrCreatePembimbingProposal(
            $request->input('ID', ''),
            $request->input('PembimbingID', ''),
            Session::get('UserID')
        );

        return response($updated ? 'success' : 'notfound');
    }

    public function edit_dosen_kbk(Request $request)
    {
        $updated = $this->service->updateOrCreateDosenKbk(
            $request->input('ID', ''),
            $request->input('PembimbingID', ''),
            Session::get('UserID')
        );

        return response($updated ? 'success' : 'notfound');
    }

    public function excel(Request $request)
    {
        $data['query'] = $this->service->getData(
            100000,
            0,
            $request->query('TahunMasuk', ''),
            $request->query('TahunID', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', ''),
            $request->query('keyword', ''),
            $request->query('PengajuanProposal', '')
        );
        $data['offset'] = 0;
        $content = cetak_header_excel() . view('list_mahasiswa_skripsi.ex_list_mahasiswa_skripsi', $data)->render();
        $filename = 'data_list_mahasiswa_skripsi_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function pdf(Request $request)
    {
        $data['query'] = $this->service->getData(
            100000,
            0,
            $request->query('TahunMasuk', ''),
            $request->query('TahunID', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', ''),
            $request->query('keyword', ''),
            $request->query('PengajuanProposal', '')
        );
        $data['offset'] = 0;

        return Pdf::loadView('list_mahasiswa_skripsi.p_list_mahasiswa_skripsi', $data)
            ->setPaper('a4', 'landscape')
            ->stream('list_mahasiswa_skripsi.pdf');
    }

    public function detail_judul($SkripsiID = '')
    {
        $data['skripsi'] = $this->service->getSkripsiById($SkripsiID);

        dd($data);
        
        return view('list_mahasiswa_skripsi.detail_judul', $c);
    }

    public function detail_judul_alt($SkripsiID = '')
    {
        $data['skripsi'] = $this->service->getSkripsiById($SkripsiID);
        $data['judul_alt'] = $this->service->getJudulAlternatif($SkripsiID);

        return view('list_mahasiswa_skripsi.detail_judul_alt', $data);
    }

    public function pdf_sk(Request $request)
    {
        $data = $this->service->getPdfSkData(
            $request->query('TahunMasuk', ''),
            $request->query('TahunID', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', ''),
            $request->query('keyword', ''),
            $request->query('PengajuanProposal', '')
        );

        $data['TanggalSK'] = $request->query('TanggalSK', date('Y-m-d'));
        $data['NomorSK'] = $request->query('NomorSK', '');
        $data['ProdiID'] = $request->query('ProdiID', '');

        return Pdf::loadView('list_mahasiswa_skripsi.pdf_sk', $data)
            ->setPaper('a4', 'landscape')
            ->stream('list_mahasiswa_skripsi_sk.pdf');
    }

    public function ubah_data(Request $request)
    {
        $data['pengajuan'] = $this->service->getSkripsiByKrsId($request->input('ID', ''));

        return view('list_mahasiswa_skripsi.detail_ubah_data', $data);
    }

    public function save_ubah_jadwal(Request $request)
    {
        $id = $request->input('ID', '');
        $cek = $this->service->getSkripsiById($id);

        if (! $cek) {
            return response()->json([
                'status' => false,
                'message' => 'Data Pengajuan Judul Skripsi/Tugas Akhir tidak ditemukan.',
            ]);
        }

        $update = [
            'Topik' => $request->input('Topik', ''),
            'Topik_eng' => $request->input('TopikEng', ''),
            'Judul' => $request->input('Judul', ''),
            'Judul_eng' => $request->input('JudulEng', ''),
            'LastUpdateUserID' => Session::get('UserID'),
        ];

        $this->service->updateJudulData($id, $update);

        log_akses(
            'Edit',
            'Mengupdate Topik dari [' . ($cek->Topik ?? '') . ' menjadi ' . $update['Topik'] . '], Topik_eng dari [' . ($cek->Topik_eng ?? '') . ' menjadi ' . $update['Topik_eng'] . '], Judul dari [' . ($cek->Judul ?? '') . ' menjadi ' . $update['Judul'] . '], Judul Eng dari [' . ($cek->Judul_eng ?? '') . ' menjadi ' . $update['Judul_eng'] . '] untuk mahasiswa ' . $cek->NIM . ' diubah oleh UserID ' . $update['LastUpdateUserID'],
            $cek->ID,
            'skripsi'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data Pengajuan berhasil diubah.',
        ]);
    }

    public function get_pengajuan(Request $request)
    {
        $data = $this->service->getPengajuanModalData($request->input('ID', ''));
        if (! $data) {
            return response('');
        }

        return view('list_mahasiswa_skripsi.detail', $data);
    }

    public function get_pembimbing(Request $request)
    {
        return response()->json(
            $this->service->searchPembimbing(
                trim((string) $request->query('q', '')),
                (string) $request->query('except', '')
            )
        );
    }

    public function save_pembimbing(Request $request)
    {
        $id = $request->input('ID', '');
        $cek = $this->service->getSkripsiById($id);

        if (! $cek) {
            return response()->json([
                'status' => false,
                'message' => 'Data Pengajuan Judul Skripsi/Tugas Akhir tidak ditemukan.',
            ]);
        }

        $pembimbingTa = array_values($request->input('PembimbingTugasAkhir', []));
        $pembimbingProposal = array_values($request->input('PembimbingProposal', []));
        $pembimbingTa = array_map(fn ($value) => $value ?: '-', $pembimbingTa);
        $pembimbingProposal = array_map(fn ($value) => $value ?: '-', $pembimbingProposal);

        $this->service->savePembimbing($id, $pembimbingTa, $pembimbingProposal, Session::get('UserID'));

        log_akses(
            'Edit',
            'Mengupdate data pembimbing skripsi dari [' . ($cek->PembimbingSkripsi ?? '') . ' menjadi ' . implode(',', $pembimbingTa) . '] pembimbing proposal dari [' . ($cek->PembimbingProposal ?? '') . ' menjadi ' . implode(',', $pembimbingProposal) . '] untuk mahasiswa ' . $cek->NIM . ' diubah oleh UserID ' . Session::get('UserID'),
            $cek->ID,
            'skripsi'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data Pengajuan berhasil diubah.',
        ]);
    }
}
