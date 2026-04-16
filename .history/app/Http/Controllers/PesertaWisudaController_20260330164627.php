<?php

namespace App\Http\Controllers;

use App\Services\PesertaWisudaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use ZipArchive;

class PesertaWisudaController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(PesertaWisudaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_peserta_wisuda', 'Create');
            $this->Update = cek_level($levelUser, 'c_peserta_wisuda', 'Update');
            $this->Delete = cek_level($levelUser, 'c_peserta_wisuda', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Peserta Wisuda');

        return view('peserta_wisuda.v_peserta_wisuda', [
            'Create' => $this->Create,
            'UserID' => Session::get('EntityID'),
            'wisudaList' => $this->service->getWisudaPeriods(),
            'prodi' => $this->service->getProgramStudiList(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $periodeWisuda = $request->input('PeriodeWisuda');
        $keyword = $request->input('keyword');
        $limit = 10;
        $jml = $this->service->count_all($periodeWisuda, $keyword);

        return view('peserta_wisuda.s_peserta_wisuda', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $periodeWisuda, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function detailDaftar(Request $request)
    {
        $wisudawanId = $request->input('WisudawanID');
        $wisudawan = $this->service->getWisudawanById($wisudawanId);
        $dataUser = $wisudawan ? $this->service->getMahasiswaById($wisudawan->MhswID) : null;

        return view('peserta_wisuda.s_detailDaftar', [
            'data_user' => $dataUser,
            'wisudawan' => $wisudawan,
        ]);
    }

    public function editdaftar(Request $request, $save = 2)
    {
        $status = 0;
        $message = 'Edit Formulir Wisuda Gagal!';

        $mhswId = $request->input('ID');
        $dataUser = $this->service->getMahasiswaById($mhswId);

        if (!$dataUser) {
            return response()->json([
                'status' => $status,
                'message' => $message,
            ]);
        }

        $tanggalLahir = $this->normalizeSlashDate($request->input('TanggalLahir'));

        $inputMahasiswa = [
            'TempatLahir' => $request->input('TempatLahir'),
            'TanggalLahir' => $tanggalLahir,
            'AgamaID' => $request->input('AgamaID'),
            'JenisSekolahID' => $request->input('JenisSekolahID'),
            'Email' => $request->input('Email'),
            'HP' => $request->input('HP'),
        ];

        $this->service->updateMahasiswa($mhswId, $inputMahasiswa);

        $inputWisudawan = [
            'MhswID' => $mhswId,
            'ProdiID' => $dataUser->ProdiID,
            'PengalamanOrganisasi' => $request->input('PengalamanOrganisasi'),
            'Keahlian' => $request->input('Keahlian'),
            'PengalamanBekerja' => $request->input('PengalamanBekerja'),
            'Prestasi' => $request->input('Prestasi'),
            'Training' => $request->input('Training'),
            'JudulSkripsi' => $request->input('JudulSkripsi'),
            'Komentar' => $request->input('Komentar'),
        ];

        $cek = $this->service->getWisudawanByMhswId($mhswId);
        if ($cek) {
            $this->service->updateWisudawan($cek->ID, $inputWisudawan);
            $status = 1;
            $message = 'Edit Formulir Wisuda Berhasil!';
        } else {
            $status = 1;
            $message = 'Edit Formulir Wisuda Berhasil!!';
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
        ]);
    }

    public function buktiBayar(Request $request)
    {
        $wisudawanId = $request->input('WisudawanID');
        $wisudawan = $this->service->getWisudawanById($wisudawanId);
        $dataUser = $wisudawan ? $this->service->getMahasiswaById($wisudawan->MhswID) : null;

        return view('peserta_wisuda.s_buktiBayar', [
            'offset' => 0,
            'data_user' => $dataUser,
            'wisudawan' => $wisudawan,
            'query' => $dataUser ? $this->service->getBuktiBayarWisuda($dataUser->ID) : collect(),
        ]);
    }

    public function bayar(Request $request)
    {
        $idData = $request->input('id');
        $bayar = $request->input('bayar');
        $wisudawan = $this->service->getWisudawanById($idData);
        $mhs = $wisudawan ? $this->service->getMahasiswaById($wisudawan->MhswID) : null;

        $note = ((string) $bayar === '1')
            ? ' Set Sudah Bayar Wisuda mahasiswa NPM ' . ($mhs->NPM ?? '')
            : ' Set Batal Bayar Wisuda ' . ($mhs->NPM ?? '');

        $updateData = $this->service->setStatusBayar($idData, $bayar);

        if ($updateData) {
            log_akses('Update', $note, $idData, 'wisudawan');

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

    public function bayar_all(Request $request)
    {
        $selected = $request->input('selected', []);
        $bayar = $request->input('bayar');
        $tempResponse = [
            'status' => 0,
            'message' => 'Data gagal diproses !.',
        ];

        foreach ($selected as $idData) {
            $wisudawan = $this->service->getWisudawanById($idData);
            $mhs = $wisudawan ? $this->service->getMahasiswaById($wisudawan->MhswID) : null;

            $note = ((string) $bayar === '1')
                ? ' Set Sudah Bayar Wisuda mahasiswa NPM ' . ($mhs->NPM ?? '')
                : ' Set Batal Bayar Wisuda ' . ($mhs->NPM ?? '');

            $updateData = $this->service->setStatusBayar($idData, $bayar);
            if ($updateData) {
                log_akses('Update', $note, $idData, 'wisudawan');
                $tempResponse = [
                    'status' => 1,
                    'message' => 'Data berhasil diproses !.',
                ];
            }
        }

        return response()->json($tempResponse);
    }

    public function update_status(Request $request)
    {
        $id = $request->input('id');
        $updated = $this->service->approveBuktiBayar($id);

        return response()->json([
            'status' => $updated ? 1 : 0,
        ]);
    }

    public function load_form_peserta_wisuda(Request $request)
    {
        return view('peserta_wisuda.list_mahasiswa', [
            'mahasiswa' => $this->service->getMahasiswaForForm($request->input('ProdiID'), $request->input('keyword')),
            'offset' => 0,
        ]);
    }

    public function blanko(Request $request)
    {
        $id = $request->query('ID');
        $data = $this->service->getBlankoData($id);
        $data['d'] = date('Y-m-d');

        $pdf = Pdf::loadView('peserta_wisuda.blanko', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('formulir_wisuda_' . ($data['mhs']->NPM ?? 'mahasiswa') . '.pdf');
    }

    public function cetakBuku(Request $request)
    {
        $prodi = (int) $request->query('prodi');
        $periode = $request->query('periode');
        $prodiData = $prodi ? DB::table('programstudi')->where('ID', $prodi)->first() : null;

        $data = [
            'programstudi' => $prodiData ? 'Program Studi ' . $prodiData->Nama : '',
            'jenjang' => $prodiData->JenjangID ?? null,
            'fakultas' => $prodiData ? (($prodiData->JenjangID == 3) ? 'Fakultas ' : '') . get_field($prodiData->FakultasID, 'fakultas', 'Nama') : '',
            'konsentrasi' => $prodiData ? (($prodiData->JenjangID == 3) ? '' : 'Konsentrasi ' . $prodiData->Konsentrasi) : '',
            'query' => $this->service->getBukuQuery($prodi, $periode),
        ];

        return Pdf::loadView('peserta_wisuda.Buku', $data)
            ->setPaper('a4', 'portrait')
            ->stream('Buku.pdf');
    }

    public function cetakDaftarHadir(Request $request)
    {
        $prodi = (int) $request->query('prodi');
        $periode = $request->query('periode');
        $prodiData = $prodi ? DB::table('programstudi')->where('ID', $prodi)->first() : null;
        $periodeWisuda = get_id($periode, 'wisuda');

        $data = [
            'periode_wisuda' => $periodeWisuda,
            'tahun' => $periodeWisuda ? get_id($periodeWisuda->TahunID, 'tahun') : null,
            'identitas' => get_id(1, 'identitas'),
            'programstudi' => $prodiData ? 'Program Studi ' . $prodiData->Nama : '',
            'jenjang' => $prodiData->JenjangID ?? null,
            'fakultas' => $prodiData ? (($prodiData->JenjangID == 3) ? 'Fakultas ' : '') . get_field($prodiData->FakultasID, 'fakultas', 'Nama') : '',
            'konsentrasi' => $prodiData ? (($prodiData->JenjangID == 3) ? '' : 'Konsentrasi ' . $prodiData->Konsentrasi) : '',
            'query' => $this->service->getDaftarHadirQuery($prodi, $periode),
        ];

        return Pdf::loadView('peserta_wisuda.dh_peserta_wisuda', $data)
            ->setPaper('a4', 'portrait')
            ->stream('dh peserta wisuda ' . ($periodeWisuda->NamaPeriode ?? '') . ' ' . date('Y-m-d') . '.pdf');
    }

    public function downloaddatazip(Request $request)
    {
        $prodi = (int) $request->query('prodi');
        $periode = $request->query('periode');
        $prodiData = $prodi ? DB::table('programstudi')->where('ID', $prodi)->first() : null;
        $jenjang = $prodiData ? get_id($prodiData->JenjangID, 'jenjang') : null;
        $periodeWisuda = get_id($periode, 'wisuda');

        $query = $this->service->getZipQuery($prodi, $periode);
        $dir = CLIENT_PATH . DIRECTORY_SEPARATOR . 'tmp_folder' . DIRECTORY_SEPARATOR;
        create_dir($dir);

        $filename = 'PesertaWisuda_' . ($periodeWisuda->NamaPeriode ?? '') . '_' . ($prodiData->Nama ?? '') . '_' . ($jenjang->Nama ?? '') . '_' . date('Y-m-d');
        $safeZipName = 'PesertaWisuda_' . ($periodeWisuda->NamaPeriode ?? '') . '_' . ($prodiData->Nama ?? '') . '_' . ($jenjang->Nama ?? '') . '.zip';
        $xlsPath = $dir . 'Data_Peserta_Wisuda.xls';
        $zipPath = $dir . $safeZipName;

        $html = view('peserta_wisuda.excel_zip', [
            'query' => $query,
        ])->render();

        file_put_contents($xlsPath, $html);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($query as $foto) {
                $fotoFile = CLIENT_PATH . DIRECTORY_SEPARATOR . 'mahasiswa' . DIRECTORY_SEPARATOR . $foto->NPM . DIRECTORY_SEPARATOR . 'foto' . DIRECTORY_SEPARATOR . $foto->Foto;

                if (!empty($foto->Foto) && file_exists($fotoFile)) {
                    $ext = pathinfo($foto->Foto, PATHINFO_EXTENSION);
                    $zip->addFile($fotoFile, $foto->NPM . ($ext ? '.' . $ext : ''));
                }
            }

            $zip->addFile($xlsPath, 'Data_Peserta_Wisuda.xls');
            $zip->close();
        }

        return Response::download($zipPath, $filename . '.zip')->deleteFileAfterSend(true);
    }

    protected function normalizeSlashDate($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        $parts = explode('/', $value);
        if (count($parts) !== 3) {
            return $value;
        }

        return sprintf('%04d-%02d-%02d', (int) $parts[2], (int) $parts[1], (int) $parts[0]);
    }
}