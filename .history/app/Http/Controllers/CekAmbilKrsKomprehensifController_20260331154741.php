<?php

namespace App\Http\Controllers;

use App\Services\CekAmbilKrsKomprehensifService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CekAmbilKrsKomprehensifController extends Controller
{
    protected CekAmbilKrsKomprehensifService $service;
    public $Create;
    public $Update;
    public $Delete;
    protected string $jenis = 'Komprehensif';

    public function __construct(CekAmbilKrsKomprehensifService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_cek_ambil_krs_komprehensif', 'Create');
            $this->Update = cek_level($levelUser, 'c_cek_ambil_krs_komprehensif', 'Update');
            $this->Delete = cek_level($levelUser, 'c_cek_ambil_krs_komprehensif', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Keahlian');

        return view('cek_ambil_krs_komprehensif.v_cek_ambil_krs_komprehensif', [
            'Create' => $this->Create,
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword, $programID, $prodiID);

        return view('cek_ambil_krs_komprehensif.s_cek_ambil_krs_komprehensif', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $keyword, $programID, $prodiID),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('cek_ambil_krs_komprehensif.f_cek_ambil_krs_komprehensif', [
            'save' => 1,
            'row' => null,
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
            'jenisMatakuliahOptions' => $this->service->getJenisMatakuliahOptions(),
        ]);
    }

    public function view($id)
    {
        return view('cek_ambil_krs_komprehensif.f_cek_ambil_krs_komprehensif', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
            'jenisMatakuliahOptions' => $this->service->getJenisMatakuliahOptions(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $post = $request->all();
        $id = $post['ID'] ?? '';
        $programID = $post['ProgramID'] ?? '';
        $prodiID = $post['ProdiID'] ?? '';
        $minimalSKS = $post['MinimalSKS'] ?? 0;
        $adaBiayaKhusus = $post['AdaBiayaKhusus'] ?? '';
        $syaratMK = implode(',', $post['SyaratMK'] ?? []);

        $arrEx = [];
        foreach (($post['Huruf'] ?? []) as $keyHuruf => $huruf) {
            $arrEx[] = [
                'Huruf' => $huruf,
                'Maks' => $post['Maks'][$keyHuruf] ?? 0,
            ];
        }

        $input = [
            'ProgramID' => $programID,
            'ProdiID' => $prodiID,
            'JenjangID' => get_field($prodiID, 'programstudi', 'JenjangID'),
            'MinimalSKS' => $minimalSKS,
            'SyaratMK' => $syaratMK,
            'AdaBiayaKhusus' => $adaBiayaKhusus,
            'Except' => json_encode($arrEx),
            'Jenis' => $this->jenis,
        ];

        $cek = $this->service->findDuplicate($programID, $prodiID, $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            $input['createdAt'] = date('Y-m-d H:i:s');
            logs('Menambah data ' . $programID . ' ' . $prodiID . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) ($created->ID ?? ''));
        }

        $oldRow = $id ? $this->service->get_id($id) : null;
        logs(
            'Mengubah data ' . ($oldRow->ProgramID ?? '') . ' ' . ($oldRow->ProdiID ?? '') .
            ' menjadi ' . $programID . ' ' . $prodiID . ' pada tabel ' . $request->segment(1)
        );
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data cek_ambil_krs_komprehensif Dengan ID =' . $id);
            $this->service->delete($id);
            $html .= '<script>$(".cek_ambil_krs_komprehensif_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $data['query'] = $this->service->get_data(
            null,
            null,
            $request->query('keyword', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', '')
        );

        return Pdf::loadView('cek_ambil_krs_komprehensif.p_cek_ambil_krs_komprehensif', $data)
            ->setPaper('a4', 'portrait')
            ->stream('cek_ambil_krs_komprehensif.pdf');
    }

    public function excel(Request $request)
    {
        $data['query'] = $this->service->get_data(
            null,
            null,
            $request->query('keyword', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', '')
        );

        $content = cetak_header_excel() . view('cek_ambil_krs_komprehensif.ex_cek_ambil_krs_komprehensif', $data)->render();
        $filename = 'data_cek_ambil_krs_komprehensif_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
