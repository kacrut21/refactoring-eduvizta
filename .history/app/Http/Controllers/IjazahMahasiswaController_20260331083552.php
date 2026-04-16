<?php

namespace App\Http\Controllers;

use App\Services\IjazahMahasiswaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class IjazahMahasiswaController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(IjazahMahasiswaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_ijazah_mahasiswa', 'Create');
            $this->Update = cek_level($levelUser, 'c_ijazah_mahasiswa', 'Update');
            $this->Delete = cek_level($levelUser, 'c_ijazah_mahasiswa', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        echo create_breadcrumb();

        return view('ijazah.v_ijazah_mahasiswa', [
            'Create' => $this->Create,
            'programList' => $this->service->getProgramList(),
            'prodiList' => $this->service->getProgramStudiList(),
            'tahunList' => $this->service->getTahunList(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $limit = 10;
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');
        $jml = $this->service->countLulus($programID, $prodiID, $tahunMasuk, $keyword);

        return view('ijazah.s_ijazah_mahasiswa', [
            'offset' => $offset,
            'query' => $this->service->getDataLulus($limit, $offset, $programID, $prodiID, $tahunMasuk, $keyword),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
        ]);
    }

    public function cetakIjazah(Request $request)
    {
        $mhswID = $request->query('MhswID');
        $row = $this->service->getMahasiswaById($mhswID);

        if (!$row) {
            abort(404);
        }

        $updateData = [
            'NoIjazahNasional' => $request->query('NoIjazah', ''),
            'NoSeriIjazah' => $request->query('NoSeriIjazah', ''),
            'TanggalLulus' => $request->query('TanggalYudisium', ''),
            'NoSK' => $request->query('NoSK', ''),
        ];

        $this->service->updateMahasiswaIjazah($mhswID, $updateData);
        $row = $this->service->getMahasiswaById($mhswID);
        $identitas = $this->service->getIdentitas();

        $data = [
            'NoIjazah' => $row->NoIjazahNasional,
            'NoSeriIjazah' => $row->NoSeriIjazah,
            'NoSK' => $row->NoSK,
            'TanggalLulus' => $row->TanggalLulus,
            'TanggalCetak' => $request->query('TanggalCetak', ''),
            'TahunID' => $request->query('TahunID', ''),
            'NPM' => $row->NPM,
            'Nama' => ucwords($row->Nama),
            'ProdiID' => $row->ProdiID,
            'ProgramID' => $row->ProgramID,
            'JenjangID' => $row->JenjangID,
            'TempatLahir' => ucwords(strtolower($row->TempatLahir ?? '')),
            'TanggalLahir' => $row->TanggalLahir,
            'TahunMasuk' => $row->TahunMasuk,
            'NoIdentitas' => $row->NoIdentitas,
            'TanggalMasuk' => $row->TanggalMasuk,
            'PEMBID' => $row->PembimbingID,
            'Tahun' => $request->query('Tahun', ''),
            'identitas' => $identitas,
        ];

        return Pdf::loadView('ijazah.p_ijazah_mahasiswa', $data)
            ->setPaper('a4', 'landscape')
            ->stream('IJAZAH ' . $row->NPM . '.pdf');
    }

    public function cetakIjazahAll(Request $request)
    {
        $prodiID = $request->query('ProdiID', '');
        $tahunMasuk = $request->query('TahunMasuk', '');
        $rows = $this->service->getDataLulus(null, null, '', $prodiID, $tahunMasuk, '');
        $identitas = $this->service->getIdentitas();
        $dataMahasiswa = [];

        foreach ($rows as $row) {
            $dataMahasiswa[$row->ID] = [
                'MhswID' => $row->ID,
                'TanggalLulus' => $row->TanggalLulus,
                'NoIjazah' => $row->NoIjazahNasional,
                'NoSeriIjazah' => $row->NoSeriIjazah,
                'NoSK' => $row->NoSK,
                'TanggalCetak' => $request->query('TanggalCetak', ''),
                'NPM' => $row->NPM,
                'Nama' => ucwords($row->Nama),
                'ProdiID' => $row->ProdiID,
                'ProgramID' => $row->ProgramID,
                'JenjangID' => $row->JenjangID,
                'TempatLahir' => ucwords(strtolower($row->TempatLahir ?? '')),
                'TanggalLahir' => $row->TanggalLahir,
                'TahunMasuk' => $row->TahunMasuk,
                'NoIdentitas' => $row->NoIdentitas,
                'TanggalMasuk' => $row->TanggalMasuk,
                'PEMBID' => $row->PembimbingID,
            ];
        }

        return Pdf::loadView('ijazah.p_ijazah_mahasiswa_all', [
            'data_mahasiswa' => $dataMahasiswa,
            'identitas' => $identitas,
        ])
            ->setPaper('a4', 'landscape')
            ->stream('IJAZAH-BATCH.pdf');
    }
}