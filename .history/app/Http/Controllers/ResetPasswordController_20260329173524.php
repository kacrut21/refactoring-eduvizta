<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ResetPasswordService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ResetPasswordController extends Controller
{
    protected $service;
    protected $userService;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ResetPasswordService $service, UserService $userService)
    {
        $this->service     = $service;
        $this->userService = $userService;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language');
            if (!$lang && !request()->cookie('language')) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }
            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser   = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_resetpassword', 'Create');
            $this->Update = cek_level($levelUser, 'c_resetpassword', 'Update');
            $this->Delete = cek_level($levelUser, 'c_resetpassword', 'Delete');

            return $next($request);
        });
    }

    // ─── Mahasiswa Reset ────────────────────────────────────────────────────────

    public function index()
    {
        log_akses('View', 'Melihat Daftar Data Mahasiswa');
        return view('reset_password.v_resetpassword', array_merge([
            'Create' => $this->Create,
            'tahun'  => $this->service->getTahun(),
        ], $this->getMahasiswaResetData()));
    }

    public function search(Request $request, $offset = 0)
    {
        return view('reset_password.s_resetpassword', $this->getMahasiswaResetData(
            $offset,
            $request->input('ProgramID', ''),
            $request->input('ProdiID', ''),
            $request->input('StatusMhswID', ''),
            $request->input('TahunMasuk', ''),
            $request->input('keyword', '')
        ));
    }

    // ─── Request Reset ──────────────────────────────────────────────────────────

    public function request(Request $request)
    {
        log_akses('View', 'Melihat Daftar Data Mahasiswa');
        return view('reset_password.v_resetpasswordreq', [
            'Create' => $this->Create,
        ]);
    }

    public function searchreq(Request $request)
    {
        return view('reset_password.s_resetpasswordreq', [
            'query'  => $this->service->searchreq(),
            'offset' => 0,
            'link'   => '',
        ]);
    }

    // ─── Mahasiswa Per Prodi ─────────────────────────────────────────────────────

    public function mahasiswaperprodi()
    {
        log_akses('View', 'Melihat Daftar Data Mahasiswa');
        return view('mahasiswa.v_mahasiswaperprodi', [
            'Create' => $this->Create,
        ]);
    }

    public function searchmahasiswaperprodi(Request $request, $offset = 0)
    {
        $limit        = 10;
        $ProgramID    = $request->input('ProgramID', '');
        $ProdiID      = $request->input('ProdiID', '');
        $StatusMhswID = $request->input('StatusMhswID', '');
        $TahunMasuk   = $request->input('TahunMasuk', '');
        $JenjangID    = $request->input('JenjangID', '');
        $keyword      = $request->input('keyword', '');

        $jml   = $this->service->count_mahasiswaperprodi($ProgramID, $ProdiID, $StatusMhswID, $TahunMasuk, $JenjangID, $keyword);
        $query = $this->service->get_mahasiswaperprodi($limit, $offset, $ProgramID, $ProdiID, $StatusMhswID, $TahunMasuk, $JenjangID, $keyword);

        return view('mahasiswa.s_laporanmahasiswaperprodi', [
            'query'     => $query,
            'offset'    => $offset,
            'link'      => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update'    => $this->Update,
            'Delete'    => $this->Delete,
        ]);
    }

    public function cetakper($ID, $tahun)
    {
        $data = $this->service->cetakper_data($ID, $tahun);
        return view('pdf.cetakper', $data);
    }

    // ─── Add / View Mahasiswa ────────────────────────────────────────────────────

    public function add()
    {
        return view('mahasiswa.f_mahasiswa', ['save' => 1]);
    }

    public function view($id)
    {
        $row = DB::table('mahasiswa')->where('ID', $id)->first();
        return view('mahasiswa.f_mahasiswa', ['row' => $row, 'save' => 2]);
    }

    public function test()
    {
        // Placeholder — tidak digunakan di produksi
        return response('ok');
    }

    // ─── Save (Reset Password) ───────────────────────────────────────────────────

    public function save(Request $request)
    {
        $ID = $request->input('ID');
        $this->service->save($ID);
    }

    public function save_moodle(Request $request)
    {
        $ID    = $request->input('ID');
        $Jenis = $request->input('Jenis', '');
        $result = $this->service->save_moodle($ID, $Jenis);
        return response()->json($result);
    }

    // ─── Dosen Reset ────────────────────────────────────────────────────────────

    public function dosen()
    {
        log_akses('View', 'Melihat Daftar Data Dosen');
        return view('reset_password.v_resetpassworddosen', array_merge([
            'Create' => $this->Create,
        ], $this->getDosenResetData()));
    }

    public function filterdosen(Request $request, $offset = 0)
    {
        return view('reset_password.s_resetpassworddosen', $this->getDosenResetData(
            $offset,
            $request->input('prodi', ''),
            $request->input('jabatan', ''),
            $request->input('status', ''),
            $request->input('cari', '')
        ));
    }

    // ─── Karyawan Reset ─────────────────────────────────────────────────────────

    public function karyawan()
    {
        log_akses('View', 'Melihat Daftar Data Karyawan');
        return view('reset_password.v_resetpasswordkaryawan', array_merge([
            'Create' => $this->Create,
        ], $this->getKaryawanResetData()));
    }

    public function filterkaryawan(Request $request, $offset = 0)
    {
        return view('reset_password.s_resetpasswordkaryawan', $this->getKaryawanResetData(
            $offset,
            $request->input('Jabatan1', ''),
            $request->input('keyword', '')
        ));
    }

    protected function getMahasiswaResetData($offset = 0, $ProgramID = '', $ProdiID = '', $StatusMhswID = '', $TahunMasuk = '', $keyword = '')
    {
        $limit = 10;
        $jml = $this->userService->count_data_mahasiswa($ProgramID, $ProdiID, $StatusMhswID, $TahunMasuk, $keyword);
        $query = $this->userService->get_data_mahasiswa($limit, $offset, $ProgramID, $ProdiID, $StatusMhswID, $TahunMasuk, $keyword);

        $setup_moodle = get_setup_app('integrasi_moodle');
        $button_moodle = 0;
        if ($setup_moodle && property_exists($setup_moodle, 'metadata')) {
            $meta = json_decode($setup_moodle->metadata, true);
            if (isset($meta['is_conected'])) {
                $button_moodle = $meta['is_conected'];
            }
        }

        return [
            'query' => $query,
            'offset' => $offset,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'button_moodle' => $button_moodle,
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ];
    }

    protected function getDosenResetData($offset = 0, $prodi = '', $jabatan = '', $status = '', $cari = '')
    {
        $limit = 10;
        $jml = $this->userService->count_data_dosen($prodi, $jabatan, $status, $cari);
        $query = $this->userService->get_data_dosen($limit, $offset, $prodi, $jabatan, $status, $cari);

        $setup_moodle = get_setup_app('integrasi_moodle');
        $button_moodle = 0;
        if ($setup_moodle && property_exists($setup_moodle, 'metadata')) {
            $meta = json_decode($setup_moodle->metadata, true);
            if (isset($meta['is_conected'])) {
                $button_moodle = $meta['is_conected'];
            }
        }

        return [
            'query' => $query,
            'offset' => $offset,
            'link' => load_pagination($jml, $limit, $offset, 'filterdosen', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'button_moodle' => $button_moodle,
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ];
    }

    protected function getKaryawanResetData($offset = 0, $Jabatan1 = '', $keyword = '')
    {
        $limit = 10;
        $jml = $this->userService->count_data_karyawan($Jabatan1, $keyword);
        $query = $this->userService->get_data_karyawan($limit, $offset, $Jabatan1, $keyword);

        return [
            'query' => $query,
            'offset' => $offset,
            'link' => load_pagination($jml, $limit, $offset, 'filterkaryawan', 'filterkaryawan'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ];
    }

    // ─── Delete Mahasiswa ────────────────────────────────────────────────────────

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        foreach ($checkid as $id) {
            $row = DB::table('mahasiswa')->where('ID', $id)->first();
            if ($row && $row->Foto) {
                @unlink(public_path('dosen/foto/' . $row->Foto)); // path asli CI3 (dosen/foto)
            }

            DB::table('user')->where('TabelUserID', '4')->where('EntityID', $id)->delete();
            DB::table('leveluser')->where('LevelID', '4')->where('UserID', $id)->delete();

            if ($row) {
                log_akses('Hapus', 'Menghapus Data Mahasiswa Dengan NIM ' . $row->NPM);
            }
            DB::table('mahasiswa')->where('ID', $id)->delete();

            echo '<script>$(".mahasiswa_' . (int)$id . '").remove();</script>';
        }
    }

    // ─── PDF / Excel ─────────────────────────────────────────────────────────────

    public function pdf(Request $request)
    {
        $ProdiID = $request->input('ProdiID', '');
        $query   = $this->service->pdf_data($ProdiID);

        header('Content-Type: application/pdf');
        echo cetak_header_excel();
        return view('pdf.p_mahasiswa', ['query' => $query, 'ProdiID' => $ProdiID]);
    }

    public function excel(Request $request)
    {
        $ProdiID = $request->input('ProdiID', '');
        $query   = $this->service->pdf_data($ProdiID);

        return response(view('excel.ex_mahasiswa', ['query' => $query])->render())
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=data_mahasiswa_' . date('d-m-Y') . '.xls');
    }

    // ─── AJAX Helpers ────────────────────────────────────────────────────────────

    public function changemahasiswaprodi(Request $request)
    {
        $ProgramID = $request->input('ProgramID', '');
        $ProdiID   = $request->input('ProdiID', '');
        $Angkatan  = $request->input('Angkatan', '');
        echo $this->service->changemahasiswaprodi($ProgramID, $ProdiID, $Angkatan);
    }

    public function changemahasiswaprodipindahan(Request $request)
    {
        $ProgramID = $request->input('ProgramID', '');
        $ProdiID   = $request->input('ProdiID', '');
        $Angkatan  = $request->input('Angkatan', '');
        echo $this->service->changemahasiswaprodipindahan($ProgramID, $ProdiID, $Angkatan);
    }

    public function biodata(Request $request)
    {
        $key = $request->input('key', '');
        echo $this->service->biodata($key);
    }

    public function biodata2(Request $request)
    {
        $key = $request->input('key', '');
        echo $this->service->biodata2($key);
    }

    public function lihat_mahasiswa(Request $request)
    {
        $MhswID  = $request->input('MhswID', '');
        $TahunID = $request->input('TahunID', '');
        $query   = $this->service->lihat_mahasiswa($MhswID);
        if ($query === null || $query->isEmpty()) return;
        return view('mahasiswa.s_mahasiswa2', ['query' => $query, 'tahunid' => $TahunID]);
    }
}
