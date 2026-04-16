<?php

namespace App\Http\Controllers;

use App\Services\VerifikasiLayakWisudaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class VerifikasiLayakWisudaController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(VerifikasiLayakWisudaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_verifikasi_layak_wisuda', 'Create');
            $this->Update = cek_level($levelUser, 'c_verifikasi_layak_wisuda', 'Update');
            $this->Delete = cek_level($levelUser, 'c_verifikasi_layak_wisuda', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Daftar Data Pengjuan Skripsi Oleh Bagian Perpustakaan');

        return view('verifikasi_layak_wisuda.v_verifikasi_layak_wisuda', [
            'akses' => '',
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $programID = $request->input('programID');
        $prodiID = $request->input('prodiID');
        $tahunID = $request->input('tahunID');
        $kurikulumID = $request->input('kurikulumID');
        $tahunMasuk = $request->input('tahunMasuk');
        $kelasID = $request->input('kelasID');
        $statusPindahan = $request->input('statusPindahan');
        $keyword = $request->input('keyword');

        $limit = 20;
        $jml = $this->service->countData($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword);

        return view('verifikasi_layak_wisuda.s_verifikasi_layak_wisuda', [
            'offset' => $offset,
            'query' => $this->service->getData($tahunID, $programID, $prodiID, $tahunMasuk, $kurikulumID, $kelasID, $statusPindahan, $keyword, $limit, $offset),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function changeKurikulum(Request $request)
    {
        $listData = $this->service->getKurikulum($request->input('programID'), $request->input('prodiID'));

        if ($listData->count() > 0) {
            $temp = '<option value="">-- Pilih Semua --</option>';
            foreach ($listData as $value) {
                $temp .= '<option value="' . $value->kurikulumID . '">' . $value->namaKurikulum . '</option>';
            }

            return response($temp);
        }

        return response('<option value="">-- Maaf Kurikulum Tidak Ditemukan --</option>');
    }

    public function changeKelas(Request $request)
    {
        $listData = $this->service->getKelas($request->input('prodiID'));

        if ($listData->count() > 0) {
            $temp = '<option value="">-- Pilih Semua --</option>';
            foreach ($listData as $value) {
                $temp .= '<option value="' . $value->kelasID . '">' . $value->namaKelas . '</option>';
            }

            return response($temp);
        }

        return response('<option value="">-- Maaf Kelas Tidak Ditemukan --</option>');
    }

    public function changeTahunMasuk(Request $request)
    {
        $listData = $this->service->getTahunMasuk($request->input('programID'), $request->input('prodiID'));

        if ($listData->count() > 0) {
            $temp = '<option value="">-- Pilih Semua --</option>';
            foreach ($listData as $value) {
                $temp .= '<option value="' . $value->tahunMasuk . '">' . $value->tahunMasuk . '</option>';
            }

            return response($temp);
        }

        return response('<option value="">-- Maaf Tahun Masuk Tidak Ditemukan --</option>');
    }

    public function wisuda(Request $request)
    {
        $idData = $request->input('id');
        $wisuda = $request->input('wisuda');
        $mhs = get_id($idData, 'mahasiswa');

        $note = ((string) $wisuda === '1')
            ? ' Set Layak Wisuda mahasiswa NPM ' . ($mhs->NPM ?? '')
            : ' Set Batal Layak Wisuda ' . ($mhs->NPM ?? '');

        $updateData = $this->service->updateWisuda($idData, $wisuda);
        if ($updateData) {
            log_akses('Update', $note, $idData, 'mahasiswa');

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

    public function wisudaAll(Request $request)
    {
        $selected = $request->input('selected', []);
        $wisuda = $request->input('wisuda');
        $tempResponse = [
            'status' => 1,
            'message' => 'Data berhasil diproses !.',
        ];

        foreach ($selected as $idData) {
            $mhs = get_id($idData, 'mahasiswa');
            $note = ((string) $wisuda === '1')
                ? ' Set Layak Wisuda mahasiswa NPM ' . ($mhs->NPM ?? '')
                : ' Set Batal Layak Wisuda ' . ($mhs->NPM ?? '');

            $updateData = $this->service->updateWisuda($idData, $wisuda);
            if ($updateData) {
                log_akses('Update', $note, $idData, 'mahasiswa');
            } else {
                $tempResponse = [
                    'status' => 0,
                    'message' => 'Data gagal diproses !.',
                ];
            }
        }

        return response()->json($tempResponse);
    }
}
