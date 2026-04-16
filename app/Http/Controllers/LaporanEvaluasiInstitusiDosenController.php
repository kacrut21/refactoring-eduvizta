<?php

namespace App\Http\Controllers;

use App\Services\LaporanEvaluasiInstitusiDosenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class LaporanEvaluasiInstitusiDosenController extends Controller
{
    protected LaporanEvaluasiInstitusiDosenService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(LaporanEvaluasiInstitusiDosenService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_laporan_evaluasi_institusi_dosen', 'Create');
            $this->Update = cek_level($levelUser, 'c_laporan_evaluasi_institusi_dosen', 'Update');
            $this->Delete = cek_level($levelUser, 'c_laporan_evaluasi_institusi_dosen', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['dataTahun'] = $this->service->getDataWith('ID, Nama, ProsesBuka', null, 'tahun', null, ['TahunID', 'DESC'], 2);
        
        log_akses('View', 'Melihat Daftar Data Kuisioner Institusi Dosen');
        
        return view('kuisioner.institusi.dosen.v_laporan_institusi', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $post = $request->all();
        $tahunSemester = $post['tahunSemester'] ?? '';
        $keyword = $post['keyword'] ?? '';
        
        $limit = 10;
        $jumlah = $this->service->countDataEvaluasiInstitusiDosen($keyword);
        $data_institusi = $this->service->getDataEvaluasiInstitusiDosen($keyword, $limit, $offset);
        
        $kategori_institusi = [];
        $nilaiEdom = [];
        
        foreach ($data_institusi as $row) {
            $kategori_institusi[$row->KategoriKuisionerID][] = $row;
            
            $query2 = $this->service->getRateInstitusiDosen($tahunSemester, $row->ID);
            
            $DosenData = [];
            $DosenTotal = [];
            $Total = [];
            
            foreach ($query2 as $roow) {
                if (!isset($DosenData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                    $DosenData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
                }
                $DosenData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
                
                if (!isset($DosenTotal[$roow->DosenID])) {
                    $DosenTotal[$roow->DosenID] = 0;
                }
                $DosenTotal[$roow->DosenID] += (int)$roow->Rate;
                
                if (!isset($Total[$roow->DosenID])) {
                    $Total[$roow->DosenID] = 0;
                }
                $Total[$roow->DosenID] += $roow->Skala;
            }
            
            $i = 0; 
            $countDosen = count($DosenData);
            foreach ($DosenData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($DosenTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
            }
            
            $nilaiEdom[$row->ID] = ($countDosen > 0) ? number_format($i / $countDosen, 1) : 0;
        }
        
        $data['query'] = $kategori_institusi;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        $data['offset'] = $offset;
        $data['link'] = load_pagination($jumlah, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        
        return view('kuisioner.institusi.dosen.s_laporan_institusi', $data);
    }

    public function pdf(Request $request)
    {
        $tahunSemester = $request->input('tahun');
        $keyword = $request->input('keyword');
        
        $data_institusi = $this->service->getDataEvaluasiInstitusiDosen($keyword, null, null);
        $kategori_institusi = [];
        $nilaiEdom = [];
        
        foreach ($data_institusi as $row) {
            $kategori_institusi[$row->KategoriKuisionerID][] = $row;
            
            $query2 = $this->service->getRateInstitusiDosen($tahunSemester, $row->ID);
            
            $DosenData = [];
            $DosenTotal = [];
            $Total = [];
            
            foreach ($query2 as $roow) {
                if (!isset($DosenData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                    $DosenData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
                }
                $DosenData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
                
                if (!isset($DosenTotal[$roow->DosenID])) {
                    $DosenTotal[$roow->DosenID] = 0;
                }
                $DosenTotal[$roow->DosenID] += (int)$roow->Rate;
                
                if (!isset($Total[$roow->DosenID])) {
                    $Total[$roow->DosenID] = 0;
                }
                $Total[$roow->DosenID] += $roow->Skala;
            }
            
            $i = 0; 
            $countDosen = count($DosenData);
            foreach ($DosenData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($DosenTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
            }
            
            $nilaiEdom[$row->ID] = ($countDosen > 0) ? number_format($i / $countDosen, 1) : 0;
        }
        
        $data['query'] = $kategori_institusi;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        
        return view('kuisioner.institusi.dosen.p_laporan_institusi', $data);
    }

    public function excel(Request $request)
    {
        $tahunSemester = $request->input('tahun');
        $keyword = $request->input('keyword');
        
        $data_institusi = $this->service->getDataEvaluasiInstitusiDosen($keyword, null, null);
        $kategori_institusi = [];
        $nilaiEdom = [];
        
        foreach ($data_institusi as $row) {
            $kategori_institusi[$row->KategoriKuisionerID][] = $row;
            
            $query2 = $this->service->getRateInstitusiDosen($tahunSemester, $row->ID);
            
            $DosenData = [];
            $DosenTotal = [];
            $Total = [];
            
            foreach ($query2 as $roow) {
                if (!isset($DosenData[$roow->DosenID][$roow->KategoriKuisionerID])) {
                    $DosenData[$roow->DosenID][$roow->KategoriKuisionerID] = 0;
                }
                $DosenData[$roow->DosenID][$roow->KategoriKuisionerID] += (int)$roow->Rate;
                
                if (!isset($DosenTotal[$roow->DosenID])) {
                    $DosenTotal[$roow->DosenID] = 0;
                }
                $DosenTotal[$roow->DosenID] += (int)$roow->Rate;
                
                if (!isset($Total[$roow->DosenID])) {
                    $Total[$roow->DosenID] = 0;
                }
                $Total[$roow->DosenID] += $roow->Skala;
            }
            
            $i = 0; 
            $countDosen = count($DosenData);
            foreach ($DosenData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($DosenTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
            }
            
            $nilaiEdom[$row->ID] = ($countDosen > 0) ? number_format($i / $countDosen, 1) : 0;
        }
        
        $data['query'] = $kategori_institusi;
        $data['nilaiEdom'] = $nilaiEdom;
        $data['TahunSemester'] = $tahunSemester;
        
        $filename = "data_laporan_rekap_nilai_kuisioner_dosen_" . date('d-m-Y') . ".xls";
        
        return response(view('kuisioner.institusi.dosen.ex_laporan_institusi', $data))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }
}
