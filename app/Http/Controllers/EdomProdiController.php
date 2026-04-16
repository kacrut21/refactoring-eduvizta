<?php

namespace App\Http\Controllers;

use App\Services\EdomProdiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class EdomProdiController extends Controller
{
    protected EdomProdiService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(EdomProdiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_edom_prodi', 'Create');
            $this->Update = cek_level($levelUser, 'c_edom_prodi', 'Update');
            $this->Delete = cek_level($levelUser, 'c_edom_prodi', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['dataTahun'] = $this->service->getDataWith('ID, Nama, ProsesBuka', null, 'tahun', null, ['TahunID', 'DESC'], 2);
        $data['dataProgram'] = $this->service->getDataWith('ID, Nama', null, 'program', null, ['ID', 'ASC'], 2);
        $data['dataProdi'] = $this->service->getDataWith('ID, Nama', null, 'programstudi', null, ['Nama', 'ASC'], 2);
        
        log_akses('View', 'Melihat Daftar Data Kuisioner Prodi');
        
        return view('kuisioner.edom.prodi.v_edom_prodi', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $post = $request->all();
        $tahunSemester = $post['tahunSemester'] ?? '';
        $keyword = $post['keyword'] ?? '';
        
        $query = $this->service->getProdiRekap($tahunSemester, $keyword);
        
        $data['query'] = $query;
        $data['TahunSemester'] = $tahunSemester;
        
        return view('kuisioner.edom.prodi.s_edom_prodi', $data);
    }

    public function mk($ProdiID, $TahunID)
    {
        $query2 = $this->service->getMkByProdi($ProdiID, $TahunID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->jadwalid][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->jadwalid][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->jadwalid][$roow->KategoriKuisionerID] += (int)$roow->JumlahRate;
            
            if (!isset($MhswTotal[$roow->jadwalid])) {
                $MhswTotal[$roow->jadwalid] = 0;
            }
            $MhswTotal[$roow->jadwalid] += (int)$roow->JumlahRate;
            
            if (!isset($Total[$roow->jadwalid])) {
                $Total[$roow->jadwalid] = 0;
            }
            $Total[$roow->jadwalid] += ($roow->Skala * $roow->RecData);
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['prodiID'] = $ProdiID;
        $data['tahunID'] = $TahunID;
        
        return view('kuisioner.edom.prodi.mk', $data);
    }

    public function dosen($prodiID, $TahunID, $JadwalID)
    {
        $query2 = $this->service->getDosenByJadwal($prodiID, $TahunID, $JadwalID);
        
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
        $data['prodiID'] = $prodiID;
        
        return view('kuisioner.edom.prodi.dosen', $data);
    }

    public function detail($DosenID, $TahunID, $JadwalID, $prodiID)
    {
        $query2 = $this->service->getDetailRate($DosenID, $TahunID, $JadwalID, $prodiID);
        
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
        $data['prodiID'] = $prodiID;
        $data['dosenID'] = $DosenID;
        $data['tahunID'] = $TahunID;
        $data['jadwalID'] = $JadwalID;
        
        return view('kuisioner.edom.prodi.detail', $data);
    }

    public function excel_perprodi(Request $request)
    {
        $TahunID = $request->input('tahun');
        $ProdiID = $request->input('id');
        
        $query2 = $this->service->getMkByProdi($ProdiID, $TahunID);
        
        $MhswData = [];
        $MhswTotal = [];
        $Total = [];
        $KategoriNama = [];
        
        foreach ($query2 as $roow) {
            if (!isset($MhswData[$roow->jadwalid][$roow->KategoriKuisionerID])) {
                $MhswData[$roow->jadwalid][$roow->KategoriKuisionerID] = 0;
            }
            $MhswData[$roow->jadwalid][$roow->KategoriKuisionerID] += (int)$roow->JumlahRate;
            
            if (!isset($MhswTotal[$roow->jadwalid])) {
                $MhswTotal[$roow->jadwalid] = 0;
            }
            $MhswTotal[$roow->jadwalid] += (int)$roow->JumlahRate;
            
            if (!isset($Total[$roow->jadwalid])) {
                $Total[$roow->jadwalid] = 0;
            }
            $Total[$roow->jadwalid] += ($roow->Skala * $roow->RecData);
            
            $KategoriNama[$roow->KategoriKuisionerID] = $roow->KategoriKuisionerNama;
        }
        
        $data['data'] = $MhswData;
        $data['NamaKategori'] = $KategoriNama;
        $data['JmlNamaKategori'] = count($KategoriNama);
        $data['sumEdom'] = $MhswTotal;
        $data['sumTotal'] = $Total;
        $data['prodiID'] = $ProdiID;
        $data['tahunID'] = $TahunID;
        
        $filename = "data_laporan_rekap_nilai_kuisioner_prodi_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.edom.prodi.ex_edom_prodi', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }
}
