<?php

namespace App\Http\Controllers;

use App\Services\WisudaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class WisudaController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(WisudaService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_wisuda', 'Create');
            $this->Update = cek_level($levelUser, 'c_wisuda', 'Update');
            $this->Delete = cek_level($levelUser, 'c_wisuda', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Wisuda');

        return view('wisuda.v_wisuda', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);
        $query = $this->service->attachRelations($this->service->get_data($limit, $offset, $keyword));

        return view('wisuda.s_wisuda', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
            'activePeriod' => $this->service->getActivePeriod(),
            'jumlah_peserta_wisuda' => $this->service->getJumlahPesertaLayakBelumDaftar(),
        ]);
    }

    public function add()
    {
        return view('wisuda.f_wisuda', [
            'save' => 1,
            'row' => null,
        ]);
    }

    public function view($id)
    {
        return view('wisuda.f_wisuda', [
            'row' => $this->service->get_id($id),
            'save' => 2,
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $namaPeriode = $request->input('NamaPeriode');

        $input = [
            'NamaPeriode' => $namaPeriode,
            'TanggalMulai' => $this->normalizeDate($request->input('TanggalMulai')),
            'TanggalSelesai' => $this->normalizeDate($request->input('TanggalSelesai')),
            'TanggalWisuda' => $this->normalizeDate($request->input('TanggalWisuda')),
            'Kuota' => $request->input('Kuota'),
            'TahunID' => $request->input('TahunID'),
            'NoSK' => $request->input('NoSK'),
            'TanggalSK' => $this->normalizeDate($request->input('TanggalSK')),
            'Tempat' => $request->input('Tempat'),
            'AlamatTempat' => $request->input('AlamatTempat'),
            'JamMulai' => $request->input('JamMulai'),
            'JamSelesai' => $request->input('JamSelesai'),
        ];

        if ((string) $save === '1') {
            $created = $this->service->add($input);
            log_akses('Tambah', 'Menambah Data Wisuda Dengan Nama ' . $namaPeriode);

            return response((string) $created->ID);
        }

        $this->service->edit($id, $input);
        log_akses('Ubah', 'Mengubah Data Wisuda Dengan Nama ' . $namaPeriode, $id, 'wisuda');

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data Wisuda Dengan Nama ' . get_field($id, 'wisuda', 'NamaPeriode'));
            $this->service->delete($id);
            $html .= '<script>$(".wisuda_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function bukatutup(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        $this->service->updateStatus($id, $status);

        if ((string) $status === '2') {
            $this->setLulus($id);
        }

        return response('');
    }

    protected function setLulus($periodeWisuda)
    {
        $get = $this->service->getPesertaLulusByPeriode($periodeWisuda);
        $wisuda = get_id($periodeWisuda, 'wisuda');

        $alasan = 'Sudah Wisuda';
        $statusMhswId = 1;

        foreach ($get as $sel) {
            $input = [
                'ProdiID' => $sel->ProdiID,
                'TahunID' => $wisuda->TahunID ?? null,
                'MhswID' => $sel->ID,
                'StatusMahasiswaID' => $statusMhswId,
                'Status' => get_field($statusMhswId, 'statusmahasiswa', 'Nama'),
                'Nomor_Surat' => $wisuda->NoSK ?? '',
                'Alasan' => $alasan,
                'Tgl' => $wisuda->TanggalSK ?? null,
            ];

            $this->service->insertKeteranganStatusMahasiswa($input);
            log_akses('Tambah', 'Menambah Set Lulus keterangan Status Mahasiswa melalui tutup periode wisuda Dengan NPM ' . $sel->NPM);

            $lock = $statusMhswId === 3 ? 0 : 1;
            $this->service->updateUserLock($sel->ID, $lock);
            $this->service->updateMahasiswaStatus($sel->ID, $statusMhswId);
        }
    }

    protected function normalizeDate($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return tgl($value, '05');
    }
}