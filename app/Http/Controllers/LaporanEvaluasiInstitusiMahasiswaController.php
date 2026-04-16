<?php

namespace App\Http\Controllers;

use App\Services\LaporanEvaluasiInstitusiMahasiswaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class LaporanEvaluasiInstitusiMahasiswaController extends Controller
{
    protected LaporanEvaluasiInstitusiMahasiswaService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(LaporanEvaluasiInstitusiMahasiswaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_laporan_evaluasi_institusi_mahasiswa', 'Create');
            $this->Update = cek_level($levelUser, 'c_laporan_evaluasi_institusi_mahasiswa', 'Update');
            $this->Delete = cek_level($levelUser, 'c_laporan_evaluasi_institusi_mahasiswa', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['dataTahun'] = $this->service->getDataWith('ID, Nama, ProsesBuka', null, 'tahun', null, ['TahunID', 'DESC'], 2);
        $data['dataProdi'] = $this->service->getDataWith('ID, Nama', null, 'programstudi', null, ['Nama', 'ASC'], 2);
        
        log_akses('View', 'Melihat Daftar Data Kuisioner Institusi Mahasiswa');
        
        return view('kuisioner.institusi.mahasiswa.v_laporan_institusi', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $post = $request->all();
        $tahunSemester = $post['tahunSemester'] ?? '';
        $keyword = $post['keyword'] ?? '';
        $ProdiID = $post['ProdiID'] ?? '';
        $TahunMasuk = $post['TahunMasuk'] ?? '';
        
        $limit = 10;
        $jumlah = $this->service->countDataEvaluasiInstitusi($keyword);
        $data_institusi = $this->service->getDataEvaluasiInstitusi($keyword, $limit, $offset);
        
        $kategori_institusi = [];
        $nilaiEdom = [];
        
        foreach ($data_institusi as $row) {
            $kategori_institusi[$row->KategoriKuisionerID][] = $row;
            
            $query2 = $this->service->getRateInstitusi($tahunSemester, $row->ID, $ProdiID, $TahunMasuk);
            
            $MhswData = [];
            $MhswTotal = [];
            $Total = [];
            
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
            }
            
            $i = 0; 
            $countMhsw = count($MhswData);
            foreach ($MhswData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($MhswTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
            }
            
            $nilaiEdom[$row->ID] = ($countMhsw > 0) ? number_format($i / $countMhsw, 1) : 0;
        }
        
        $data['query'] = $kategori_institusi;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        $data['offset'] = $offset;
        $data['link'] = load_pagination($jumlah, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        
        return view('kuisioner.institusi.mahasiswa.s_laporan_institusi', $data);
    }

    public function pdf(Request $request)
    {
        $tahunSemester = $request->input('tahun');
        $keyword = $request->input('keyword');
        $ProdiID = $request->input('ProdiID');
        $TahunMasuk = $request->input('TahunMasuk');
        
        $data_institusi = $this->service->getDataEvaluasiInstitusi($keyword, null, null);
        $kategori_institusi = [];
        $nilaiEdom = [];
        
        foreach ($data_institusi as $row) {
            $kategori_institusi[$row->KategoriKuisionerID][] = $row;
            
            $query2 = $this->service->getRateInstitusi($tahunSemester, $row->ID, $ProdiID, $TahunMasuk);
            
            $MhswData = [];
            $MhswTotal = [];
            $Total = [];
            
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
            }
            
            $i = 0; 
            $countMhsw = count($MhswData);
            foreach ($MhswData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($MhswTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
            }
            
            $nilaiEdom[$row->ID] = ($countMhsw > 0) ? number_format($i / $countMhsw, 1) : 0;
        }
        
        $data['query'] = $kategori_institusi;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        $data['ProdiID'] = $ProdiID;
        $data['TahunMasuk'] = $TahunMasuk;
        
        return view('kuisioner.institusi.mahasiswa.p_laporan_institusi', $data);
    }

    public function excel(Request $request)
    {
        $tahunSemester = $request->input('tahun');
        $keyword = $request->input('keyword');
        $ProdiID = $request->input('ProdiID');
        $TahunMasuk = $request->input('TahunMasuk');
        
        $data_institusi = $this->service->getDataEvaluasiInstitusi($keyword, null, null);
        $kategori_institusi = [];
        $nilaiEdom = [];
        
        foreach ($data_institusi as $row) {
            $kategori_institusi[$row->KategoriKuisionerID][] = $row;
            
            $query2 = $this->service->getRateInstitusi($tahunSemester, $row->ID, $ProdiID, $TahunMasuk);
            
            $MhswData = [];
            $MhswTotal = [];
            $Total = [];
            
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
            }
            
            $i = 0; 
            $countMhsw = count($MhswData);
            foreach ($MhswData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($MhswTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
            }
            
            $nilaiEdom[$row->ID] = ($countMhsw > 0) ? number_format($i / $countMhsw, 1) : 0;
        }
        
        $data['query'] = $kategori_institusi;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        $data['ProdiID'] = $ProdiID;
        $data['TahunMasuk'] = $TahunMasuk;
        
        $filename = "data_laporan_rekap_nilai_kuisioner_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.institusi.mahasiswa.ex_laporan_institusi', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }
}
