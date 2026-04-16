<?php

namespace App\Http\Controllers;

use App\Services\EdomDosenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class EdomDosenController extends Controller
{
    protected EdomDosenService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(EdomDosenService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_edom_dosen', 'Create');
            $this->Update = cek_level($levelUser, 'c_edom_dosen', 'Update');
            $this->Delete = cek_level($levelUser, 'c_edom_dosen', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['dataTahun'] = $this->service->getDataWith('ID, Nama, ProsesBuka', null, 'tahun', null, ['TahunID', 'DESC'], 2);
        $data['dataProgram'] = $this->service->getDataWith('ID, Nama', null, 'program', null, ['ID', 'ASC'], 2);
        $data['dataProdi'] = $this->service->getDataWith('ID, Nama', null, 'programstudi', null, ['Nama', 'ASC'], 2);
        
        log_akses('View', 'Melihat Daftar Data Kuisioner');
        
        return view('kuisioner.edom.dosen.v_edom_dosen', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $post = $request->all();
        $tahunSemester = $post['tahunSemester'] ?? '';
        $keyword = $post['keyword'] ?? '';
        
        $limit = 10;
        $jumlah = $this->service->countDataDosenRekapNilaiEDOM2($tahunSemester, '', $keyword);
        $dosen_data = $this->service->getDataDosenRekapNilaiEDOM2($tahunSemester, '', $keyword, $limit, $offset);
        
        $id_dosen = [];
        foreach ($dosen_data as $data_dosen) {
            $id_dosen[] = $data_dosen->ID;
        }
        
        $nilaiEdomData = [];
        if (!empty($id_dosen)) {
            $data_rate = $this->service->getDataRate($tahunSemester, $id_dosen);
            foreach ($data_rate as $rate) {
                $nilaiEdomData[$rate->DosenID] = ($rate->total_skala > 0) ? ($rate->total_rate / $rate->total_skala) * 100 : 0;
            }
        }
        
        $data['query'] = $dosen_data;
        $data['nilaiEdomData'] = $nilaiEdomData;
        $data['TahunSemester'] = $tahunSemester;
        $data['offset'] = $offset;
        $data['link'] = load_pagination($jumlah, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        
        return view('kuisioner.edom.dosen.s_edom_dosen', $data);
    }

    public function mk($DosenID, $TahunID)
    {
        $query2 = $this->service->getMkData($DosenID, $TahunID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->detkur][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->detkur][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->detkur][$roow->KategoriKuisionerID] += (int)$roow->Rate;
            
            if (!isset($MhswTotal[$roow->detkur])) {
                $MhswTotal[$roow->detkur] = 0;
            }
            $MhswTotal[$roow->detkur] += (int)$roow->Rate;
            
            if (!isset($Total[$roow->detkur])) {
                $Total[$roow->detkur] = 0;
            }
            $Total[$roow->detkur] += $roow->Skala;
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['dosenID'] = $DosenID;
        $data['tahunID'] = $TahunID;
        
        return view('kuisioner.edom.dosen.mk', $data);
    }

    public function detail($DosenID, $TahunID, $DetKurID)
    {
        $query2 = $this->service->getDetailData($DosenID, $TahunID, $DetKurID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->MhswID][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->MhswID][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->MhswID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
            
            if (!isset($MhswTotal[$roow->MhswID])) {
                $MhswTotal[$roow->MhswID] = 0;
            }
            $MhswTotal[$roow->MhswID] += (int)$roow->Rate;
            
            if (!isset($Total[$roow->MhswID])) {
                $Total[$roow->MhswID] = 0;
            }
            $Total[$roow->MhswID] += $roow->Skala;
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['dosenID'] = $DosenID;
        $data['tahunID'] = $TahunID;
        $data['DetKurID'] = $DetKurID;
        
        return view('kuisioner.edom.dosen.detail', $data);
    }

    public function pdf_perdosen(Request $request)
    {
        $dosenID = $request->input('id');
        $tahunSemester = $request->input('tahun');
        
        $query = $this->service->getPdfPerDosenData($dosenID, $tahunSemester);
        
        $tempData = [];
        $tempTotalIsi = [];
        $tempTotal = [];
        $tempNamaKategori = [];
        
        foreach ($query as $value) {
            if (!isset($tempData[$value->MhswID][$value->KategoriKuisionerID])) {
                $tempData[$value->MhswID][$value->KategoriKuisionerID] = 0;
            }
            $tempData[$value->MhswID][$value->KategoriKuisionerID] += (int)$value->Rate;
            
            if (!isset($tempTotalIsi[$value->MhswID])) {
                $tempTotalIsi[$value->MhswID] = 0;
            }
            $tempTotalIsi[$value->MhswID] += (int)$value->Rate;
            
            if (!isset($tempTotal[$value->MhswID])) {
                $tempTotal[$value->MhswID] = 0;
            }
            $tempTotal[$value->MhswID] += $value->Skala;
            
            $tempNamaKategori[$value->KategoriKuisionerID] = $value->KategoriKuisionerNama;
        }
        
        $data['query'] = $tempData;
        $data['totalisi'] = $tempTotalIsi;
        $data['total'] = $tempTotal;
        $data['KategoriKuisionerNama'] = $tempNamaKategori;
        $data['JmlKategoriKuisionerNama'] = count($tempNamaKategori);
        $data['dosen'] = get_id($dosenID, 'dosen');
        $data['tahunSemester'] = get_id($tahunSemester, 'tahun');
        
        // Asumsi library chtml2pdf sudah ada sebagai helper atau service
        return view('kuisioner.edom.dosen.p_edom_perdosen', $data);
        // Untuk PDF real, biasanya dipanggil via library khusus, tapi di CI3 dia manggil $this->chtml2pdf->cetak
    }

    public function pdf_perdosen2(Request $request)
    {
        $dosenID = $request->input('id');
        $tahunSemester = $request->input('tahun');
        $detailkurikulumID = $request->input('mk');
        
        $listKuisioner = $this->service->getListKuisioner($detailkurikulumID, $tahunSemester, $dosenID);
        
        $datakuisioner = [];
        $jumlahMhswIsi = [];
        $data['skala'] = 0;
        
        foreach ($listKuisioner as $kuisioner) {
            if (!isset($datakuisioner[$kuisioner->KategoriKuisionerID][$kuisioner->Kuisioner_id]['nilai'])) {
                $datakuisioner[$kuisioner->KategoriKuisionerID][$kuisioner->Kuisioner_id]['nilai'] = 0;
            }
            $datakuisioner[$kuisioner->KategoriKuisionerID][$kuisioner->Kuisioner_id]['nilai'] += $kuisioner->Rate;
            
            if (!isset($datakuisioner[$kuisioner->KategoriKuisionerID][$kuisioner->Kuisioner_id]['total'])) {
                $datakuisioner[$kuisioner->KategoriKuisionerID][$kuisioner->Kuisioner_id]['total'] = 0;
            }
            $datakuisioner[$kuisioner->KategoriKuisionerID][$kuisioner->Kuisioner_id]['total'] += $kuisioner->Skala;
            $data['skala'] = $kuisioner->Skala;
            
            if (!isset($jumlahMhswIsi[$kuisioner->MhswID])) {
                $jumlahMhswIsi[$kuisioner->MhswID] = 0;
            }
            $jumlahMhswIsi[$kuisioner->MhswID] += 1;
        }
        
        $jumlahMhsw = DB::table('jadwal')
            ->join('rombel', 'rombel.JadwalID', '=', 'jadwal.ID')
            ->join('peserta_rombel', 'peserta_rombel.GroupPesertaID', '=', 'rombel.ID')
            ->where('jadwal.DetailKurikulumID', $detailkurikulumID)
            ->where('jadwal.TahunID', $tahunSemester)
            ->where('jadwal.DosenID', $dosenID)
            ->count();
            
        $setup_edom = get_setup_app("setup_cetak_edom2");
        $edom_custom = json_decode($setup_edom->metadata ?? '{}', true);
        $identitas = DB::table('identitas')->first();
        
        if (!empty($edom_custom)) {
            $ttd_1 = $edom_custom['ttd_1'];
            $ttd_2 = $edom_custom['ttd_2'];
        } else {
            $ttd_1 = 'KETUA ' . ($identitas->SingkatanPT ?? '');
            $ttd_2 = 'Ketua SPMI';
        }
        
        $data['ttd_1'] = $ttd_1;
        $data['ttd_2'] = $ttd_2;
        $data['mahasiswaIsi'] = $jumlahMhswIsi;
        $data['mk'] = get_id($detailkurikulumID, 'detailkurikulum');
        $data['mahasiswa'] = $jumlahMhsw;
        $data['kuisioner'] = $datakuisioner;
        $data['dosen'] = get_id($dosenID, 'dosen');
        $data['tahunSemester'] = get_id($tahunSemester, 'tahun');
        
        return view('kuisioner.edom.dosen.p_edom_perdosen2', $data);
    }

    public function excel_perdosen(Request $request)
    {
        $dosenID = $request->input('id');
        $tahunSemester = $request->input('tahun');
        
        $query = $this->service->getPdfPerDosenData($dosenID, $tahunSemester);
        
        $tempData = [];
        $tempTotalIsi = [];
        $tempTotal = [];
        $tempNamaKategori = [];
        
        foreach ($query as $value) {
            if (!isset($tempData[$value->MhswID][$value->KategoriKuisionerID])) {
                $tempData[$value->MhswID][$value->KategoriKuisionerID] = 0;
            }
            $tempData[$value->MhswID][$value->KategoriKuisionerID] += (int)$value->Rate;
            
            if (!isset($tempTotalIsi[$value->MhswID])) {
                $tempTotalIsi[$value->MhswID] = 0;
            }
            $tempTotalIsi[$value->MhswID] += (int)$value->Rate;
            
            if (!isset($tempTotal[$value->MhswID])) {
                $tempTotal[$value->MhswID] = 0;
            }
            $tempTotal[$value->MhswID] += $value->Skala;
            
            $tempNamaKategori[$value->KategoriKuisionerID] = $value->KategoriKuisionerNama;
        }
        
        $data['query'] = $tempData;
        $data['totalisi'] = $tempTotalIsi;
        $data['total'] = $tempTotal;
        $data['KategoriKuisionerNama'] = $tempNamaKategori;
        $data['JmlKategoriKuisionerNama'] = count($tempNamaKategori);
        $data['dosen'] = $dosen = get_id($dosenID, 'dosen');
        $data['tahunSemester'] = get_id($tahunSemester, 'tahun');
        
        $filename = "data_laporan_rekap_nilai_kuisioner_" . ($dosen->NIP ?? '') . "_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.edom.dosen.ex_edom_perdosen', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }

    public function excel_perdosen2(Request $request)
    {
        $dosenID = $request->input('id');
        $jadwalID = $request->input('jadwal');
        $tahunSemester = $request->input('tahun');
        
        $query = $this->service->getExcelPerDosen2Data($dosenID, $jadwalID, $tahunSemester);
        
        $tempData = [];
        $tempTotalIsi = [];
        $tempTotal = [];
        $tempNamaKategori = [];
        $tempMhsw = [];
        $tempKuisioner = [];
        
        foreach ($query as $value) {
            if (!isset($tempData[$value->MhswID][$value->KategoriKuisionerID])) {
                $tempData[$value->MhswID][$value->KategoriKuisionerID] = 0;
            }
            $tempData[$value->MhswID][$value->KategoriKuisionerID] += (int)$value->Rate;
            
            if (!isset($tempTotalIsi[$value->MhswID])) {
                $tempTotalIsi[$value->MhswID] = 0;
            }
            $tempTotalIsi[$value->MhswID] += (int)$value->Rate;
            
            if (!isset($tempTotal[$value->MhswID])) {
                $tempTotal[$value->MhswID] = 0;
            }
            $tempTotal[$value->MhswID] += 5;
            
            $tempMhsw[$value->MhswID][$value->KuisionerID] = ($value->TipeQuis == 'Pilih') ? $value->Rate : $value->Komentar;
            $tempNamaKategori[$value->KategoriKuisionerID] = $value->KategoriKuisionerNama;
            $tempKuisioner[$value->KategoriKuisionerID][$value->KuisionerID] = $value->Urut;
        }
        
        $data['query'] = $query;
        $data['kuisioner'] = $tempKuisioner;
        $data['totalisi'] = $tempTotalIsi;
        $data['mhsw'] = $tempMhsw;
        $data['total'] = $tempTotal;
        $data['KategoriKuisionerNama'] = $tempNamaKategori;
        $data['JmlKategoriKuisionerNama'] = count($tempNamaKategori);
        $data['dosen'] = $dosen = get_id($dosenID, 'dosen');
        $data['jadwal'] = get_id($jadwalID, 'jadwal');
        $data['Tahun'] = get_id($tahunSemester, 'tahun');
        
        $filename = "EDOM_" . ($dosen->NIP ?? '') . "_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.edom.dosen.nex_edom_dosen', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }

    public function excel_perdosen_permk(Request $request)
    {
        $tahun = $request->input('tahun');
        $mk = $request->input('mk');
        $id = $request->input('id');
        
        $query2 = $this->service->getExcelPerDosenPerMkData($tahun, $mk, $id);
        
        $TipeKuisioner = [];
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        $kelas = [];
        $kuisioner_pertanyaan = [];
        $jawaban_kuisioner = [];
        $jawaban_kuisioner_essay = [];
        
        foreach ($query2 as $roow) {
            $TipeKuisioner[$roow->MhswID][$roow->KategoriKuisionerID][$roow->Kuisioner_id] = $roow->TipeQuis;
            
            if (!isset($MhswData[$roow->MhswID][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->MhswID][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->MhswID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
            
            if (!isset($MhswTotal[$roow->MhswID])) {
                $MhswTotal[$roow->MhswID] = 0;
            }
            $MhswTotal[$roow->MhswID] += (int)$roow->Rate;
            
            if (!isset($Total[$roow->MhswID])) {
                $Total[$roow->MhswID] = 0;
            }
            $Total[$roow->MhswID] += $roow->Skala;
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
            $kelas[$roow->MhswID] = $roow->KelasID;
            $kuisioner_pertanyaan[$roow->KategoriKuisionerID][$roow->Kuisioner_id] = get_field($roow->Kuisioner_id, 'm_kuisioner', 'Pernyataan');
            $jawaban_kuisioner[$roow->MhswID][$roow->KategoriKuisionerID][$roow->Kuisioner_id] = (int)$roow->Rate;

            if ($roow->TipeQuis == 'Essay') {
                $jawaban_kuisioner_essay[$roow->MhswID][$roow->KategoriKuisionerID][$roow->Kuisioner_id] = $roow->Komentar;
            }
        }

        $pertanyaan = [];
        $jumlah_pertanyaan = [];
        $data_jumlah_pertanyaan = 0;
        
        foreach ($kuisioner_pertanyaan as $id_kategori => $value) {
            $pertanyaan[$id_kategori] = $value;
            $jumlah_pertanyaan[$id_kategori] = count($value);
            $data_jumlah_pertanyaan += count($value);
        }

        $data['data'] = $MhswData;
        $data['kelas'] = $kelas;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['dosen'] = $dosen = get_id($id, 'dosen');
        $data['tahunID'] = $tahun;
        $data['DetKurID'] = $mk;
        $data['kuisioner'] = $pertanyaan;
        $data['jawaban_kuisioner'] = $jawaban_kuisioner;
        $data['jawaban_kuisioner_essay'] = $jawaban_kuisioner_essay;
        $data['TipeKuisioner'] = $TipeKuisioner;
        $data['jumlah_pertanyaan'] = $jumlah_pertanyaan;
        $data['jumlah_pertanyaan_all'] = $data_jumlah_pertanyaan;
        
        $filename = "edom_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.edom.dosen.ex_edom_data_mahasiswa', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }
}
