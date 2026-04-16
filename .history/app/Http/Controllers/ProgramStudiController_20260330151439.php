<?php

namespace App\Http\Controllers;

use App\Services\ProgramStudiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProgramStudiController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ProgramStudiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_fakultas', 'Create');
            $this->Update = cek_level($levelUser, 'c_fakultas', 'Update');
            $this->Delete = cek_level($levelUser, 'c_fakultas', 'Delete');

            return $next($request);
        });
    }

    public function index(Request $request, $fakid = null)
    {
        $fakid = $fakid ?: $request->input('fakid');

        log_akses('View', 'Melihat Daftar Data Program Studi');

        return view('programstudi.v_programstudi', [
            'Create' => $this->Create,
            'fakid' => $fakid,
            'basePath' => $this->basePath($request),
            'backUrl' => url($this->facultyBasePath($request)),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $fakid = $request->input('fakid', '');
        $limit = 10;
        $jml = $this->service->count_all($fakid, $keyword);
        $query = $this->service->attachRelations($this->service->get_data($limit, $offset, $fakid, $keyword));

        return view('programstudi.s_programstudi', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
            'fakid' => $fakid,
            'basePath' => $this->basePath($request),
        ]);
    }

    public function add(Request $request, $fakid = null)
    {
        $fakid = $fakid ?: $request->input('fakid');

        return view('programstudi.f_programstudi', $this->formViewData($request, null, 1, $fakid));
    }

    public function view(Request $request, $id)
    {
        $row = $this->service->get_id($id);

        return view('programstudi.f_programstudi', $this->formViewData($request, $row, 2, $row->FakultasID ?? null));
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $nama = $request->input('Nama');
        $jenjangId = $request->input('JenjangID');
        $signatureName = $request->input('NamaTandaTanganKetuaProdi', '');

        if ($request->hasFile('TandaTanganKetuaProdi')) {
            $directory = public_path('tandatangan_prodi');
            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }

            $extension = strtolower($request->file('TandaTanganKetuaProdi')->getClientOriginalExtension());
            $signatureName = uniqid('tandatangan_', true) . '.' . $extension;
            $request->file('TandaTanganKetuaProdi')->move($directory, $signatureName);
        }

        $input = [
            'FakultasID' => $request->input('FakultasID'),
            'ProdiID' => $request->input('ProdiID'),
            'KodePMB' => $request->input('KodePMB'),
            'JenjangID' => $jenjangId,
            'KaProdiID' => $request->input('KaProdiID'),
            'ProdiDiktiID' => $request->input('ProdiDiktiID'),
            'Nama' => $nama,
            'NamaInggris' => $request->input('NamaInggris'),
            'Akreditasi' => $request->input('Akreditasi'),
            'NoSK' => $request->input('NoSK'),
            'TglSK' => $this->normalizeDate($request->input('TglSK')),
            'TglAK' => $this->normalizeDate($request->input('TglAK')),
            'StatusID' => $request->input('Status'),
            'Email' => $request->input('Email'),
            'TglBerdiri' => $this->normalizeDate($request->input('TglBerdiri')),
            'AwalLapor' => $request->input('AwalLapor'),
            'NoSKBAN' => $request->input('NoSKBAN'),
            'TglSKBAN' => $this->normalizeDate($request->input('TglSKBAN')),
            'TglABAN' => $this->normalizeDate($request->input('TglABAN')),
            'TelponKaprodi' => $request->input('TelponKaprodi'),
            'Telepon' => $request->input('Telepon'),
            'Fax' => $request->input('Fax'),
            'Operator' => $request->input('Operator'),
            'TelponOperator' => $request->input('TelponOperator'),
            'Gelar' => $request->input('Gelar'),
            'SingkatanGelar' => $request->input('SingkatanGelar'),
            'GelarInggris' => $request->input('GelarInggris'),
            'Inisial' => $request->input('Inisial'),
            'Singkatan' => $request->input('Singkatan'),
            'Visi' => $request->input('Visi'),
            'Misi' => $request->input('Misi'),
            'TandaTanganKetuaProdi' => $signatureName,
        ];

        $cek = $this->service->find_duplicate($nama, $jenjangId, $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            logs('Menambah data ' . $nama . ' pada tabel programstudi');
            $created = $this->service->add($input);

            return response((string) $created->ID);
        }

        $namaLama = $id ? get_field($id, 'programstudi', 'Nama') : '';
        logs('Mengubah data ' . $namaLama . ' menjadi ' . $nama . ' pada tabel programstudi');
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Program Studi Dengan Nama ' . get_field($id, 'programstudi', 'Nama'));
            $this->service->delete($id);
            $html .= '<script>$(".programstudi_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $fakid = $request->input('fakid', '');
        $data['query'] = $this->service->attachRelations($this->service->get_data(null, null, $fakid, $keyword));

        $pdf = Pdf::loadView('programstudi.p_programstudi', $data);

        return $pdf->stream('programstudi.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $fakid = $request->input('fakid', '');
        $data['query'] = $this->service->attachRelations($this->service->get_data(null, null, $fakid, $keyword));
        $content = cetak_header_excel() . view('programstudi.ex_programstudi', $data)->render();
        $filename = 'data_programstudi_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    protected function formViewData(Request $request, $row, $save, $fakid)
    {
        $basePath = $this->basePath($request);

        return [
            'row' => $row,
            'save' => $save,
            'fakid' => $fakid,
            'basePath' => $basePath,
            'indexUrl' => url($fakid ? $basePath . '/' . $fakid : $basePath),
            'viewUrl' => $row && !empty($row->ID) ? url($basePath . '/view/' . $row->ID) : '',
            'backUrl' => url($this->facultyBasePath($request)),
            'kaProdiOptions' => $this->service->get_ka_prodi_options(),
        ];
    }

    protected function normalizeDate($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return gantitanggal($value);
    }

    protected function basePath(Request $request)
    {
        $first = $request->segment(1);
        $second = $request->segment(2);

        if (in_array($first, ['c_fakultas', 'fakultas'], true) && $second === 'program_studi') {
            return $first . '/program_studi';
        }

        return $first ?: 'c_programstudi';
    }

    protected function facultyBasePath(Request $request)
    {
        $basePath = $this->basePath($request);

        if (str_starts_with($basePath, 'fakultas')) {
            return 'fakultas';
        }

        return 'c_fakultas';
    }
}
