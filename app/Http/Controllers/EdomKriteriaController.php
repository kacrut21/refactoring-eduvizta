<?php

namespace App\Http\Controllers;

use App\Services\EdomKriteriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class EdomKriteriaController extends Controller
{
    protected EdomKriteriaService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(EdomKriteriaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_edom_kriteria', 'Create');
            $this->Update = cek_level($levelUser, 'c_edom_kriteria', 'Update');
            $this->Delete = cek_level($levelUser, 'c_edom_kriteria', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['dataTahun'] = $this->service->getDataWith('ID, Nama, ProsesBuka', null, 'tahun', null, ['TahunID', 'DESC'], 2);
        $data['dataProgram'] = $this->service->getDataWith('ID, Nama', null, 'program', null, ['ID', 'ASC'], 2);
        $data['dataProdi'] = $this->service->getDataWith('ID, Nama', null, 'programstudi', null, ['Nama', 'ASC'], 2);
        
        log_akses('View', 'Melihat Daftar Data Kuisioner Kriteria');
        
        return view('kuisioner.edom.kriteria.v_edom_kriteria', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $post = $request->all();
        $tahunSemester = $post['tahunSemester'] ?? '';
        $prodiID = $post['prodiID'] ?? '';
        
        $limit = 1000000;
        $dosen_data = $this->service->getDataDosenRekapNilaiEDOM($tahunSemester, $prodiID, '', $limit, $offset);
        
        $s_baik = 0;
        $baik = 0;
        $cukup = 0;
        $kurang = 0;
        $s_kurang = 0;
        $jumtot = 0;
        
        foreach ($dosen_data as $row) {
            $query2 = $this->service->getRateByDosen($row->ID, $tahunSemester);
            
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
            
            $i = 0; $no = 0;
            foreach ($MhswData as $key => $tr) {
                $nilai = (($Total[$key] ?? 0) > 0) ? ($MhswTotal[$key] / $Total[$key]) * 100 : 0;
                $i += $nilai;
                $no++;
            }
            
            $angka = ($no > 0) ? number_format($i / $no, 1, '.', '.') : 0;
            
            if ($angka >= 90 && $angka <= 100) {
                $s_baik++;
            } else if ($angka >= 80 && $angka <= 89.9) {
                $baik++;
            } else if ($angka >= 70 && $angka <= 79.9) {
                $cukup++;
            } else if ($angka >= 60 && $angka <= 69.9) {
                $kurang++;
            } else if ($angka <= 59.9) {
                $s_kurang++;
            }
            $jumtot++;
        }
        
        $data['s_baik'] = $s_baik;
        $data['baik'] = $baik;
        $data['cukup'] = $cukup;
        $data['kurang'] = $kurang;
        $data['s_kurang'] = $s_kurang;
        $data['jumtot'] = $jumtot;
        $data['tahunSemester'] = $tahunSemester;
        $data['prodiID'] = $prodiID;
        
        return view('kuisioner.edom.kriteria.s_edom_kriteria', $data);
    }

    public function lists($nilai = '', $tahunSemester = '', $prodiID = '')
    {
        $kriteria = '';
        if ($nilai == '5') {
            $kriteria = 'SANGAT BAIK';
        } else if ($nilai == '4') {
            $kriteria = 'BAIK';
        } else if ($nilai == '3') {
            $kriteria = 'CUKUP';
        } else if ($nilai == '2') {
            $kriteria = 'KURANG';
        } else if ($nilai == '1') {
            $kriteria = 'SANGAT KURANG';
        }
        
        $dosen = $this->service->getDataDosenRekapNilaiEDOM($tahunSemester, $prodiID, '', 1000000, 0);
        $dosenArr = [];
        $nilaiEdom = [];
        
        if (!empty($dosen)) {
            foreach ($dosen as $row) {
                $query2 = $this->service->getRateByDosen($row->ID, $tahunSemester);
                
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
                
                $i = 0; $no = 0;
                foreach ($MhswData as $key => $tr) {
                    $nilai_calc = (($Total[$key] ?? 0) > 0) ? ($MhswTotal[$key] / $Total[$key]) * 100 : 0;
                    $i += $nilai_calc;
                    $no++;
                }
                
                $angka = ($no > 0) ? number_format($i / $no, 1, '.', '.') : 0;
                if ($kriteria == getKriteriaKuisioner($angka)) {
                    $nilaiEdom[$row->ID] = $angka;
                    $dosenArr[] = $row;
                }
            }
        }
        
        $data['nilaiEdom'] = $nilaiEdom;
        $data['dosen'] = $dosenArr;
        $data['offset'] = 0; // Tambahkan inisialisasi offset agar tidak error di view
        
        return view('kuisioner.edom.kriteria.detail', $data);
    }
}
