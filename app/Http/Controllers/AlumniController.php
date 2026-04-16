<?php

namespace App\Http\Controllers;

use App\Services\AlumniService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class AlumniController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(AlumniService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language');
            if (!$lang && !request()->cookie('language')) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_alumni', 'Create');
            $this->Update = cek_level($levelUser, 'c_alumni', 'Update');
            $this->Delete = cek_level($levelUser, 'c_alumni', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        
        // Data for dropdowns (Mirroring CI3 v_alumni logic)
        $data['tahun'] = DB::table('tahun')->orderBy('ID', 'desc')->get();
        $data['program'] = $this->service->get_program_options();
        $data['programstudi'] = $this->service->get_prodi_options();
        
        logs('Melihat Daftar Data Alumni'); 
        
        return view('alumni.v_alumni', $data);
    }

    public function filter(Request $request, $offset = 0)
    {
        @extract($request->all());

        $ProgramID = $ProgramID ?? '';
        $ProdiID = $ProdiID ?? '';
        $TahunID = $TahunID ?? '';
        $Status = $Status ?? '';
        $keyword = $keyword ?? '';
        
        $limit = 10;
        $jml = $this->service->count_all($ProgramID, $ProdiID, $TahunID, $Status, $keyword);
        
        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $ProgramID, $ProdiID, $TahunID, $Status, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;
        
        return view('alumni.s_alumni', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        return $this->filter($request, $offset);
    }

    public function tracer($NPM)
    {
        $isian_tracer = $this->service->get_tracer($NPM);
        
        if (!$isian_tracer) {
            return redirect()->back()->with('error', 'Data tracer tidak ditemukan');
        }

        $formulir_tracer = $this->service->get_formulir_tracer($isian_tracer->idform);

        if (!$formulir_tracer) {
            return redirect()->back()->with('error', 'Formulir tracer tidak ditemukan');
        }

        $data['formulir'] = json_decode($formulir_tracer->listfield, true);
        $data['jawaban'] = json_decode($isian_tracer->isifield, true);
        $data['judul'] = $formulir_tracer->judulform;

        return view("alumni.v_tracer", $data);
    }

    public function newtracer($NPM)
    {
        $data['isian'] = $this->service->get_new_tracer($NPM);
        $data['programstudi'] = DB::table('programstudi')->get()->toArray();
        $data['propinsi'] = get_wilayah(0, "01");

        return view("alumni.v_new_tracer", $data);
    }

    public function pdf(Request $request)
    {
        @extract($request->all());
        
        $programID = $programID ?? '';
        $prodiID = $prodiID ?? '';
        $TahunID = $TahunID ?? '';
        $Status = $Status ?? '';
        $keyword = $keyword ?? '';

        $data['query'] = $this->service->get_data_export($programID, $prodiID, $TahunID, $Status, $keyword);
        
        // Increase memory and execution time for PDF
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $pdf = Pdf::loadView('alumni.p_alumni', $data);
        return $pdf->stream('alumni.pdf');
    }

    public function excel(Request $request)
    {
        @extract($request->all());
        
        $programID = $programID ?? '';
        $prodiID = $prodiID ?? '';
        $TahunID = $TahunID ?? '';
        $Status = $Status ?? '';
        $keyword = $keyword ?? '';

        $data['query'] = $this->service->get_data_export($programID, $prodiID, $TahunID, $Status, $keyword);
        
        $content = cetak_header_excel() . view('alumni.ex_alumni', $data)->render();
        
        $filename = 'data_alumni_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
