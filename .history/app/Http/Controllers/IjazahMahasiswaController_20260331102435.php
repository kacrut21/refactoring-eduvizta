<?php

namespace App\Http\Controllers;

use App\Services\IjazahMahasiswaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class IjazahMahasiswaController extends Controller
{
<?php

namespace App\Http\Controllers;

use App\Services\IjazahMahasiswaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class IjazahMahasiswaController extends Controller
{
    protected IjazahMahasiswaService $service;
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
        log_akses('View', 'Melihat Data Ijazah Mahasiswa');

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
        $jumlah = $this->service->count_all_lulus($programID, $prodiID, $tahunMasuk, $keyword);

        return view('ijazah.s_ijazah_mahasiswa', [
            'offset' => $offset,
            'query' => $this->service->get_data_lulus($limit, $offset, $programID, $prodiID, $tahunMasuk, $keyword),
            'link' => load_pagination($jumlah, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jumlah, $limit, $offset),
        ]);
    }

    public function cetakIjazah(Request $request)
    {
        $mhswID = $request->query('MhswID');

        if (!$mhswID || !$this->service->getMahasiswaById($mhswID)) {
            abort(404);
        }

        $this->service->updateMahasiswaIjazah($mhswID, [
            'NoIjazahNasional' => $request->query('NoIjazah', ''),
            'NoSeriIjazah' => $request->query('NoSeriIjazah', ''),
            'TanggalLulus' => $request->query('TanggalYudisium', ''),
            'NoSK' => $request->query('NoSK', ''),
        ]);

        $data = $this->service->buildCetakData($mhswID, [
            'TanggalCetak' => $request->query('TanggalCetak', ''),
            'TahunID' => $request->query('TahunID', ''),
            'Tahun' => $request->query('Tahun', ''),
        ]);

        return Pdf::loadView('ijazah.p_ijazah_mahasiswa', $data)
            ->setPaper('a4', 'landscape')
            ->stream('IJAZAH ' . ($data['NPM'] ?? 'mahasiswa') . '.pdf');
    }

    public function cetakIjazahAll(Request $request)
    {
        $data = $this->service->buildBatchCetakData(
            $request->query('ProdiID', ''),
            $request->query('TahunMasuk', ''),
            $request->query('TanggalCetak', '')
        );

        return Pdf::loadView('ijazah.p_ijazah_mahasiswa_all', $data)
            ->setPaper('a4', 'landscape')
            ->stream('IJAZAH-BATCH.pdf');
    }
}
}
