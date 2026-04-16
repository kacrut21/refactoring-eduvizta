<?php

namespace App\Http\Controllers;

use App\Services\EdomMatakuliahService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class EdomMatakuliahController extends Controller
{
    protected EdomMatakuliahService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(EdomMatakuliahService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_edom_matakuliah', 'Create');
            $this->Update = cek_level($levelUser, 'c_edom_matakuliah', 'Update');
            $this->Delete = cek_level($levelUser, 'c_edom_matakuliah', 'Delete');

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
        
        return view('kuisioner.edom.matakuliah.v_edom_matakuliah', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $post = $request->all();
        $tahunSemester = $post['tahunSemester'] ?? '';
        $keyword = $post['keyword'] ?? '';
        
        $limit = 10;
        $jumlah = $this->service->countDataJadwalRekapNilaiEDOM($tahunSemester, '', $keyword);
        $jadwal_data = $this->service->getDataJadwalRekapNilaiEDOM($tahunSemester, '', $keyword, $limit, $offset);
        
        $nilaiEdom = [];
        foreach ($jadwal_data as $row) {
            $query2 = $this->service->getRateByJadwal($row->ID, $tahunSemester);
            
            $MhswData = [];
            $MhswTotal = [];
            $Total = [];
            
            foreach ($query2 as $roow) {
                if (!isset($MhswData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                    $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
                }
                $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
                
                if (!isset($MhswTotal[$roow->DosenID])) {
                    $MhswTotal[$roow->DosenID] = 0;
                }
                $MhswTotal[$roow->DosenID] += (int)$roow->Rate;
                
                if (!isset($Total[$roow->DosenID])) {
                    $Total[$roow->DosenID] = 0;
                }
                $Total[$roow->DosenID] += $roow->Skala;
            }
            
            $i = 0; 
            $no = 0;
            foreach ($MhswData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($MhswTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
                $no++;
            }
            $nilaiEdom[$row->ID] = ($no > 0) ? number_format($i / $no, 1, '.', '.') : 0;
        }
        
        $data['query'] = $jadwal_data;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        $data['offset'] = $offset;
        $data['link'] = load_pagination($jumlah, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        
        return view('kuisioner.edom.matakuliah.s_edom_matakuliah', $data);
    }

    public function dosen($JadwalID, $TahunID)
    {
        $query2 = $this->service->getRateByJadwal($JadwalID, $TahunID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
            
            if (!isset($MhswTotal[$roow->DosenID])) {
                $MhswTotal[$roow->DosenID] = 0;
            }
            $MhswTotal[$roow->DosenID] += (int)$roow->Rate;
            
            if (!isset($Total[$roow->DosenID])) {
                $Total[$roow->DosenID] = 0;
            }
            $Total[$roow->DosenID] += $roow->Skala;
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['jadwalID'] = $JadwalID;
        $data['tahunID'] = $TahunID;
        
        return view('kuisioner.edom.matakuliah.dosen', $data);
    }

    public function detail($DosenID, $TahunID, $JadwalID)
    {
        $query2 = $this->service->getDetailRate($DosenID, $TahunID, $JadwalID);
        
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
        $data['jadwalID'] = $JadwalID;
        
        return view('kuisioner.edom.matakuliah.detail', $data);
    }

    public function cetak_permk(Request $request)
    {
        $TahunID = $request->input('tahun');
        $JadwalID = $request->input('id');
        
        $query2 = $this->service->getRateByJadwal($JadwalID, $TahunID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
            
            if (!isset($MhswTotal[$roow->DosenID])) {
                $MhswTotal[$roow->DosenID] = 0;
            }
            $MhswTotal[$roow->DosenID] += (int)$roow->Rate;
            
            if (!isset($Total[$roow->DosenID])) {
                $Total[$roow->DosenID] = 0;
            }
            $Total[$roow->DosenID] += $roow->Skala;
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['jadwalID'] = $JadwalID;
        $data['tahunID'] = $TahunID;
        
        return view('kuisioner.edom.matakuliah.p_edom_permk', $data);
    }

    public function excel_permk(Request $request)
    {
        $TahunID = $request->input('tahun');
        $JadwalID = $request->input('id');
        
        $query2 = $this->service->getRateByJadwal($JadwalID, $TahunID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
            
            if (!isset($MhswTotal[$roow->DosenID])) {
                $MhswTotal[$roow->DosenID] = 0;
            }
            $MhswTotal[$roow->DosenID] += (int)$roow->Rate;
            
            if (!isset($Total[$roow->DosenID])) {
                $Total[$roow->DosenID] = 0;
            }
            $Total[$roow->DosenID] += $roow->Skala;
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['jadwalID'] = $JadwalID;
        $data['tahunID'] = $TahunID;
        
        $filename = "data_laporan_rekap_nilai_kuisioner_MK_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.edom.matakuliah.ex_edom_permk', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }
}
