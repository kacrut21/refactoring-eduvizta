<?php

namespace App\Http\Controllers;

use App\Services\GenerateNimService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class C_generatenim extends Controller
{
    protected GenerateNimService $service;
    protected string $dbAisName;
    protected string $frontmedias;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(GenerateNimService $service)
    {
        $this->service = $service;
        $this->dbAisName = (string) env('DB_AIS_NAME', DB::getDatabaseName());
        $clientHost = defined('CLIENT_HOST') ? constant('CLIENT_HOST') : url('/');
        $this->frontmedias = rtrim((string) $clientHost, '/') . '/pmb';

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language', $request->cookie('language'));

            if (!$lang) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_generatenim', 'Create');
            $this->Update = cek_level($levelUser, 'c_generatenim', 'Update');
            $this->Delete = cek_level($levelUser, 'c_generatenim', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['tahunList'] = $this->service->get_tahun();
        $data['jenisMhswList'] = $this->service->get_jenis_mhsw();

        log_akses('View', 'Melihat Daftar Data Generate NIM', 'Generate NIM');

        return view('generatenim.v_generatenim', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $programID = $request->input('programID', '');
        $prodiID = $request->input('prodiID', '');
        $tahunMasuk = $request->input('tahunMasuk', '');
        $jenisMhsw = $request->input('jenis_mhsw', '');
        $keyword = $request->input('keyword', '');
        $orderby = $request->input('orderby', '');
        $descasc = $request->input('descasc', '');
        $uri = $request->input('Uri', '');

        $limit = 10;
        $jml = $this->service->count_all($programID, $prodiID, $tahunMasuk, $jenisMhsw, $keyword, $orderby, $descasc);

        $data['offset'] = $offset;
        $data['uri'] = $uri;
        $data['query'] = $this->service->get_data($limit, $offset, $programID, $prodiID, $tahunMasuk, $jenisMhsw, $keyword, $orderby, $descasc);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('generatenim.s_generatenim', $data);
    }

    public function pdf(Request $request)
    {
        $data['query'] = $this->service->get_data(
            100000000,
            0,
            $request->input('programID', ''),
            $request->input('prodiID', ''),
            $request->input('tahunMasuk', ''),
            $request->input('jenis_mhsw', ''),
            $request->input('keyword', '')
        );

        $pdf = Pdf::loadView('generatenim.p_generatenim', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('data_generatenim.pdf');
    }

    public function excel(Request $request)
    {
        $data['query'] = $this->service->get_data(
            100000000,
            0,
            $request->input('programID', ''),
            $request->input('prodiID', ''),
            $request->input('tahunMasuk', ''),
            $request->input('jenis_mhsw', ''),
            $request->input('keyword', '')
        );

        $content = cetak_header_excel() . view('generatenim.ex_generatenim', $data)->render();
        $filename = 'data_generatenim_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function generate(Request $request)
    {
        $berhasil = 0;
        $gagal = 0;
        $alertError = [];
        $checkIds = $request->input('checkID', []);

        foreach ((array) $checkIds as $mahasiswaId) {
            $result = $this->generateSingleMahasiswa($mahasiswaId);

            if (($result['status'] ?? 0) === 1) {
                $berhasil++;
                continue;
            }

            $gagal++;
            $alertError[] = '<li>' . ($result['message'] ?? 'Generate NIM gagal diproses.') . '</li>';
        }

        return response()->json([
            'berhasil' => $berhasil,
            'gagal' => $gagal,
            'detail_gagal' => '<ol>' . implode('', $alertError) . '</ol>',
            'status' => 1,
        ]);
    }

    public function batalGenerate(Request $request)
    {
        $mahasiswaId = $request->input('id');
        $nim = $request->input('nim');
        $rowPendaftar = $this->service->getPendaftarById($mahasiswaId);

        if (!$rowPendaftar || empty($nim)) {
            return response()->json(0);
        }

        $cekMahasiswa = DB::table('mahasiswa')->where('ID', $rowPendaftar->ID)->first();
        if ($cekMahasiswa) {
            $cekRS = DB::table('rencanastudi')
                ->where('MhswID', $rowPendaftar->ID)
                ->where('NPM', $cekMahasiswa->NPM)
                ->where('Semester', '!=', 1)
                ->count();

            if ($cekRS > 0) {
                return response()->json(2);
            }

            $cekNilai = DB::table('nilai')->where('MhswID', $rowPendaftar->ID)->count();
            if ($cekNilai > 0) {
                return response()->json(3);
            }
        }

        $oldNpm = $rowPendaftar->NPM;
        $oldFoto = $rowPendaftar->Foto;

        $updated = DB::table("{$this->dbAisName}.mahasiswa")
            ->where('ID', $rowPendaftar->ID)
            ->update([
                'NPM' => '',
                'ProdiID' => '',
                'JenjangID' => '',
                'jenis_mhsw' => 'calon',
                'Foto' => '',
                'StatusMhswID' => 0,
                'TanggalMasuk' => null,
            ]);

        DB::table("{$this->dbAisName}.tagihan_mahasiswa")
            ->where('MhswID', $rowPendaftar->ID)
            ->update([
                'NPM' => null,
                'JenisMahasiswa' => 'calon',
            ]);

        DB::table('user')
            ->where('TabelUserID', '4')
            ->where('EntityID', $rowPendaftar->ID)
            ->delete();

        DB::table('user')
            ->where('TabelUserID', '3')
            ->where('Nama', $oldNpm)
            ->delete();

        DB::table('leveluser')
            ->where('LevelID', '4')
            ->where('UserID', $rowPendaftar->ID)
            ->delete();

        $this->delete_krs_semester_satu($rowPendaftar->ID);
        $this->set_diskon_sampai_lulus($rowPendaftar->ID, 0);

        if ($oldFoto) {
            $photoPath = $this->getClientPath() . '/mahasiswa/' . $oldNpm . '/foto/' . $oldFoto;
            if (is_file($photoPath)) {
                @unlink($photoPath);
            }
        }

        return response()->json($updated ? 1 : 0);
    }

    protected function generateSingleMahasiswa($mahasiswaId): array
    {
        $rowPendaftar = $this->service->getPendaftarById($mahasiswaId);
        if (!$rowPendaftar) {
            return [
                'status' => 0,
                'message' => 'Data mahasiswa tidak ditemukan.',
            ];
        }

        if ($rowPendaftar->prodilulus_pmb) {
            $rowPendaftar->pilihan1 = $rowPendaftar->prodilulus_pmb;
        }

        $setupKRS = DB::table('setup_persentase_bayar')
            ->where('Nama', 'KRS')
            ->whereRaw('(ProgramID = ? OR ProgramID = "0")', [$rowPendaftar->ProgramID])
            ->whereRaw('(ProdiID = ? OR ProdiID = "0")', [$rowPendaftar->pilihan1])
            ->whereRaw('(TahunMasuk = ? OR TahunMasuk = "0")', [$rowPendaftar->TahunMasuk])
            ->orderByRaw('ProgramID DESC, ProdiID DESC, TahunMasuk DESC')
            ->first();

        $setupMinimal = DB::table('setup_minimal_bayar')
            ->where('Jenis', 'Generate NIM')
            ->whereRaw('(ProgramID = ? OR ProgramID = "0")', [$rowPendaftar->ProgramID])
            ->whereRaw('(ProdiID = ? OR ProdiID = "0")', [$rowPendaftar->pilihan1])
            ->orderByRaw('ProgramID DESC, ProdiID DESC')
            ->first();

        $jumBayar = 0;
        $aksesMinimalBayar = 1;

        if ($setupMinimal) {
            $whereTagihan = DB::table('cicilan_tagihan_mahasiswa')
                ->join('tagihan_mahasiswa', 'tagihan_mahasiswa.ID', '=', 'cicilan_tagihan_mahasiswa.TagihanMahasiswaID')
                ->where('tagihan_mahasiswa.MhswID', $rowPendaftar->ID);

            $whereDiskon = DB::table('tagihan_mahasiswa')->where('tagihan_mahasiswa.MhswID', $rowPendaftar->ID);

            if (!empty($setupMinimal->JenisBiayaID)) {
                $jenisBiayaList = array_filter(explode(',', (string) $setupMinimal->JenisBiayaID_list));
                if (!empty($jenisBiayaList)) {
                    $whereTagihan->whereIn('tagihan_mahasiswa.JenisBiayaID', $jenisBiayaList);
                    $whereDiskon->whereIn('tagihan_mahasiswa.JenisBiayaID', $jenisBiayaList);
                }
            }

            $jumBayar = (float) ($whereTagihan->sum('cicilan_tagihan_mahasiswa.Jumlah') ?? 0);
            $jumDiskon = (float) ($whereDiskon->sum(DB::raw('IFNULL(tagihan_mahasiswa.JumlahDiskon, 0)')) ?? 0);
            $jumBayar += $jumDiskon;

            if ($jumBayar < (float) $setupMinimal->Nominal) {
                $aksesMinimalBayar = 0;
            }
        }

        $gelombangDetail = get_id($rowPendaftar->gelombang_detail_pmb, 'pmb_tbl_gelombang_detail');
        $gelombang = $gelombangDetail ? get_id($gelombangDetail->gelombang_id, 'pmb_tbl_gelombang') : null;
        if (!$gelombang) {
            return [
                'status' => 0,
                'message' => $rowPendaftar->noujian_pmb . ' - Data gelombang tidak ditemukan.',
            ];
        }

        $tahunID = $gelombang->tahun_id;
        $setupHargaSKS = (object) ['ID' => '000'];

        if ($aksesMinimalBayar !== 1) {
            $minimalNominal = $setupMinimal->Nominal ?? 0;

            return [
                'status' => 0,
                'message' => $rowPendaftar->noujian_pmb . ' - Jumlah Bayar (' . rupiah($jumBayar) . ') Kurang dari Batas Minimal yaitu ' . rupiah($minimalNominal) . ' !',
            ];
        }

        if (empty($setupKRS->ID)) {
            return [
                'status' => 0,
                'message' => $rowPendaftar->noujian_pmb . ' - Setting Persentase Pembayaran untuk bisa KRS belum diset !',
            ];
        }

        if (empty($setupHargaSKS->ID)) {
            return [
                'status' => 0,
                'message' => $rowPendaftar->noujian_pmb . ' - Biaya SKS belum di setting',
            ];
        }

        $generateNim = $this->service->generateNIM($rowPendaftar->ID);
        if (($generateNim['status'] ?? 0) !== 1) {
            return [
                'status' => 0,
                'message' => $generateNim['message'] ?? 'Generate NIM gagal diproses.',
            ];
        }

        $nimUpdate = $generateNim['message'];
        $biayaMasuk = DB::table('tagihan_mahasiswa')
            ->where('MhswID', $rowPendaftar->ID)
            ->where('Periode', $gelombang->tahun_id)
            ->sum('Jumlah');

        $biayaAwalId = 1;
        $getAllTagihanDiskon = DB::table('tagihan_mahasiswa')
            ->select('master_diskon.BiayaAwalID')
            ->join('master_diskon', function ($join) {
                $join->whereRaw('FIND_IN_SET(master_diskon.ID, tagihan_mahasiswa.MasterDiskonID) != 0');
            })
            ->where('tagihan_mahasiswa.MhswID', $rowPendaftar->ID)
            ->get();

        foreach ($getAllTagihanDiskon as $rowAllTagihanDiskon) {
            if ($biayaAwalId === 1) {
                $biayaAwalId = $rowAllTagihanDiskon->BiayaAwalID;
            }
        }

        DB::table("{$this->dbAisName}.mahasiswa")
            ->where('ID', $rowPendaftar->ID)
            ->update([
                'NPM' => $nimUpdate,
                'ProdiID' => $rowPendaftar->pilihan1,
                'JenjangID' => get_field($rowPendaftar->pilihan1, 'programstudi', 'JenjangID'),
                'jenis_mhsw' => 'mhsw',
                'StatusMhswID' => 3,
                'TanggalMasuk' => date('Y-m-d'),
                'SumberData' => 'pmb',
                'BiayaAwalID' => $biayaAwalId,
                'BiayaMasuk' => $biayaMasuk,
            ]);

        DB::table("{$this->dbAisName}.tagihan_mahasiswa")
            ->where('MhswID', $rowPendaftar->ID)
            ->update([
                'NPM' => $nimUpdate,
                'JenisMahasiswa' => 'mhsw',
            ]);

        $getAllTagihanTahun = DB::table('tagihan_mahasiswa')
            ->where('MhswID', $rowPendaftar->ID)
            ->where('TotalCicilan', '>', 0)
            ->groupBy('Periode')
            ->get();

        $arrTahunID = [];
        foreach ($getAllTagihanTahun as $rowAllTagihanTahun) {
            if ($rowAllTagihanTahun->Periode) {
                $arrTahunID[$rowAllTagihanTahun->Periode] = $rowAllTagihanTahun->Periode;
            }
        }

        if (count($arrTahunID) > 0) {
            update_opsi_mahasiswa($rowPendaftar->ID, $arrTahunID);
        }

        DB::table('user')->updateOrInsert(
            [
                'TabelUserID' => 4,
                'EntityID' => $rowPendaftar->ID,
            ],
            [
                'Nama' => $nimUpdate,
                'NamaEntity' => $rowPendaftar->Nama,
                'Password' => md5($nimUpdate),
                'akses_student' => 1,
                'akses_elearning' => 1,
            ]
        );

        $this->set_diskon_sampai_lulus($rowPendaftar->ID, 1, $tahunID);

        if (!empty($rowPendaftar->foto_pmb)) {
            $copyFoto = $this->copyFotoPMB($nimUpdate, $rowPendaftar->ID, $rowPendaftar->foto_pmb);
            if (($copyFoto['status'] ?? 0) === 200) {
                DB::table("{$this->dbAisName}.mahasiswa")
                    ->where('ID', $rowPendaftar->ID)
                    ->update(['Foto' => $copyFoto['filename']]);
            }
        }

        return [
            'status' => 1,
            'message' => $nimUpdate,
        ];
    }

    protected function copyFotoPMB($npm, $id, $foto): array
    {
        $uploadPath = $this->getClientPath() . '/mahasiswa/' . $npm . '/foto';
        $fileName = strtolower(str_replace(' ', '-', $npm));

        create_dir($uploadPath);
        unzip($this->getBaseClientPath() . '/assetsmahasiswa.zip', $this->getClientPath() . '/mahasiswa/' . $npm);

        $url = $this->frontmedias . '/' . $id . '/foto/' . $foto;
        $pathInfo = pathinfo($url);
        $extension = $pathInfo['extension'] ?? 'jpg';
        $toPath = $uploadPath . '/' . $fileName . '.' . $extension;

        $ch = curl_init($url);
        $fp = fopen($toPath, 'wb');

        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        fclose($fp);

        return [
            'status' => $status,
            'url' => $url,
            'filename' => $fileName . '.' . $extension,
        ];
    }

    protected function delete_krs_semester_satu($mhswID): void
    {
        $query = DB::table('rencanastudi')
            ->where('MhswID', $mhswID)
            ->where('Semester', '1')
            ->get();

        $prosesDelete = false;
        $mhs = null;
        $tahunID = null;

        foreach ($query as $dataKrs) {
            $id = $dataKrs->ID;
            $mhs = $dataKrs->MhswID;
            $tahunID = $dataKrs->TahunID;

            $prosesDelete = DB::table('rencanastudi')->where('ID', $id)->delete() > 0;
            if (!$prosesDelete) {
                continue;
            }

            log_rencanastudi($dataKrs, 'hapus', 'ais', Session::get('UserID'));

            DB::table('rencanastudi_waiting')->where('rencanastudiID', $id)->delete();

            $cekTanggalPkrs = DB::table('events_detail')
                ->join('tahun', 'tahun.ID', '=', 'events_detail.TahunID')
                ->where('events_detail.EventID', '6')
                ->where('tahun.ProsesBuka', '1')
                ->whereRaw('? BETWEEN DATE(events_detail.TglMulai) AND DATE(events_detail.TglSelesai)', [date('Y-m-d')])
                ->first();

            if (!empty($cekTanggalPkrs?->ID)) {
                $cekPkrs = DB::table('rencanastudi_perubahan')->where('rencanastudiID', $id)->first();
                if (!empty($cekPkrs?->id)) {
                    DB::table('rencanastudi_perubahan')
                        ->where('id', $cekPkrs->id)
                        ->update(['tipe' => '2']);
                } else {
                    DB::table('rencanastudi_perubahan')->insert([
                        'mhswID' => $mhs,
                        'detailkurikulumID' => $dataKrs->DetailKurikulumID,
                        'rencanastudiID' => $id,
                        'tahunID' => $dataKrs->TahunID,
                        'jadwalID' => $dataKrs->JadwalID,
                        'approval' => $dataKrs->approval,
                        'tipe' => '3',
                        'createAt' => date('Y-m-d H:i:s'),
                        'userID' => Session::get('UserID'),
                    ]);
                }
            }

            $cekKrs = DB::table('events_detail')
                ->join('tahun', 'tahun.ID', '=', 'events_detail.TahunID')
                ->where('events_detail.EventID', '2')
                ->where('tahun.ProsesBuka', '1')
                ->whereRaw('? BETWEEN DATE(events_detail.TglMulai) AND DATE(events_detail.TglSelesai)', [date('Y-m-d')])
                ->first();

            if (!empty($cekKrs?->ID)) {
                $cekData = DB::table('rencanastudi_totalsks')
                    ->where('mhswID', $mhs)
                    ->where('tahunID', $dataKrs->TahunID)
                    ->first();
                $totalSks = get_field($dataKrs->DetailKurikulumID, 'detailkurikulum', 'TotalSKS');

                if (!empty($cekData?->id)) {
                    DB::table('rencanastudi_totalsks')
                        ->where('id', $cekData->id)
                        ->update(['totalSKS' => $cekData->totalSKS - $totalSks]);
                }
            }

            $cekRombel = DB::table('rombel')->where('JadwalID', $dataKrs->JadwalID)->first();
            if (empty($cekRombel?->ID)) {
                continue;
            }

            $deletedPeserta = DB::table('peserta_rombel')
                ->where('GroupPesertaID', $cekRombel->ID)
                ->where('MhswID', $dataKrs->MhswID)
                ->delete();

            if ($deletedPeserta <= 0) {
                continue;
            }

            $jumlahPeserta = max(0, ((int) ($cekRombel->JmlPeserta ?? 0)) - $deletedPeserta);

            DB::table('rombel')
                ->where('ID', $cekRombel->ID)
                ->update(['JmlPeserta' => $jumlahPeserta]);

            DB::table('jadwal')
                ->where('ID', $cekRombel->JadwalID)
                ->update(['JumlahPeserta' => $jumlahPeserta]);

            $jadwal = get_id($cekRombel->JadwalID, 'jadwal');
            if (($jadwal->gabungan ?? '') !== 'YA') {
                continue;
            }

            $jadwalGabungan = DB::table('jadwal_gabungan')
                ->selectRaw('CONCAT(jadwalID,",",jadwalGabungan) as listJadwal, id')
                ->where('jadwalID', $jadwal->ID)
                ->orWhereRaw('FIND_IN_SET(?, jadwalGabungan)', [$jadwal->ID])
                ->first();

            if (!$jadwalGabungan) {
                continue;
            }

            $whereJadwal = array_filter(explode(',', $jadwalGabungan->listJadwal));
            $getTotalPeserta = DB::table('jadwal')
                ->whereIn('ID', $whereJadwal)
                ->sum('JumlahPeserta');

            DB::table('jadwal_gabungan')
                ->where('id', $jadwalGabungan->id)
                ->update(['jumlahPeserta' => $getTotalPeserta]);
        }

        if ($prosesDelete && $mhs && $tahunID) {
            update_tagihan_sks($mhs, $tahunID, '', 1);
        }
    }

    protected function set_diskon_sampai_lulus($mhswID = '', $tipe = 0, $tahunID = ''): void
    {
        if (empty($mhswID)) {
            return;
        }

        if ($tipe === 0) {
            DB::table('setup_mahasiswa_diskon_sampai_lulus')
                ->where('MhswID', $mhswID)
                ->delete();
            return;
        }

        if ($tipe !== 1) {
            return;
        }

        $getMhsId = get_id($mhswID, 'mahasiswa');
        if (!$getMhsId) {
            return;
        }

        $queryTagihan = DB::table('tagihan_mahasiswa')
            ->where('MhswID', $mhswID)
            ->where('Periode', $tahunID)
            ->get();

        $arrEx = [];
        foreach ($queryTagihan as $rowTagihan) {
            if (empty($rowTagihan->MasterDiskonID)) {
                continue;
            }

            $arrEx[] = [
                'JenisBiayaID' => $rowTagihan->JenisBiayaID,
                'ListMasterDiskonID' => explode(',', $rowTagihan->MasterDiskonID),
            ];
        }

        if (count($arrEx) === 0) {
            return;
        }

        DB::table('setup_mahasiswa_diskon_sampai_lulus')
            ->where('MhswID', $getMhsId->ID)
            ->delete();

        DB::table('setup_mahasiswa_diskon_sampai_lulus')->insert([
            'PerTahunID' => 0,
            'MhswID' => $getMhsId->ID,
            'NPM' => $getMhsId->NPM,
            'Nama' => $getMhsId->Nama,
            'ListDiskon' => json_encode($arrEx),
            'ListTahunID' => '',
            'createdAt' => date('Y-m-d H:i:s'),
        ]);
    }

    protected function getClientPath(): string
    {
        return defined('CLIENT_PATH') ? constant('CLIENT_PATH') : public_path();
    }

    protected function getBaseClientPath(): string
    {
        return defined('BASECLIENT_PATH') ? constant('BASECLIENT_PATH') : public_path();
    }
}
