<?php

namespace App\Http\Controllers;

use App\Services\ResetPasswordService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ResetPasswordController extends Controller
{
    protected ResetPasswordService $service;
    protected UserService $userService;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(ResetPasswordService $service, UserService $userService)
    {
        $this->service = $service;
        $this->userService = $userService;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language');
            if (!$lang && !request()->cookie('language')) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_resetpassword', 'Create');
            $this->Update = cek_level($levelUser, 'c_resetpassword', 'Update');
            $this->Delete = cek_level($levelUser, 'c_resetpassword', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Daftar Data Mahasiswa');

        return view('reset_password.v_resetpassword', [
            'Create' => $this->Create,
            'tahun' => $this->service->getTahun(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $limit = 10;
        $programId = $request->input('ProgramID', '');
        $prodiId = $request->input('ProdiID', '');
        $statusMhswId = $request->input('StatusMhswID', '');
        $tahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');

        $total = $this->userService->count_data_mahasiswa($programId, $prodiId, $statusMhswId, $tahunMasuk, $keyword);
        $rows = $this->userService->get_data_mahasiswa($limit, $offset, $programId, $prodiId, $statusMhswId, $tahunMasuk, $keyword);

        return view('reset_password.s_resetpassword', [
            'query' => $rows,
            'offset' => (int) $offset,
            'link' => load_pagination($total, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($total, $limit, $offset),
            'button_moodle' => $this->getMoodleButtonStatus(),
            'lastActivities' => $this->getLastActivities($rows->pluck('NPM')->all()),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function save(Request $request)
    {
        $this->service->save($request->input('ID'));

        return response('ok');
    }

    public function save_moodle(Request $request)
    {
        return response()->json(
            $this->service->save_moodle(
                $request->input('ID'),
                $request->input('Jenis', '')
            )
        );
    }

    public function dosen()
    {
        log_akses('View', 'Melihat Daftar Data Dosen');

        return view('reset_password.v_resetpassworddosen', [
            'Create' => $this->Create,
        ]);
    }

    public function filterdosen(Request $request, $offset = 0)
    {
        $limit = 10;
        $prodi = $request->input('prodi', '');
        $jabatan = $request->input('jabatan', '');
        $status = $request->input('status', '');
        $cari = $request->input('cari', '');

        $total = $this->userService->count_data_dosen($prodi, $jabatan, $status, $cari);
        $rows = $this->userService->get_data_dosen($limit, $offset, $prodi, $jabatan, $status, $cari);

        return view('reset_password.s_resetpassworddosen', [
            'query' => $rows,
            'offset' => (int) $offset,
            'link' => load_pagination($total, $limit, $offset, 'filterdosen', 'filter'),
            'total_row' => total_row($total, $limit, $offset),
            'button_moodle' => $this->getMoodleButtonStatus(),
            'lastActivities' => $this->getLastActivities($rows->pluck('NIDN')->all()),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function karyawan()
    {
        log_akses('View', 'Melihat Daftar Data Karyawan');

        return view('reset_password.v_resetpasswordkaryawan', [
            'Create' => $this->Create,
        ]);
    }

    public function filterkaryawan(Request $request, $offset = 0)
    {
        $limit = 10;
        $jabatan1 = $request->input('Jabatan1', '');
        $keyword = $request->input('keyword', '');

        $total = $this->userService->count_data_karyawan($jabatan1, $keyword);
        $rows = $this->userService->get_data_karyawan($limit, $offset, $jabatan1, $keyword);

        return view('reset_password.s_resetpasswordkaryawan', [
            'query' => $rows,
            'offset' => (int) $offset,
            'link' => load_pagination($total, $limit, $offset, 'filterkaryawan', 'filterkaryawan'),
            'total_row' => total_row($total, $limit, $offset),
            'lastActivities' => $this->getLastActivities($rows->pluck('NIP')->all()),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    private function getMoodleButtonStatus(): int
    {
        $setupMoodle = get_setup_app('integrasi_moodle');
        if (!$setupMoodle || !property_exists($setupMoodle, 'metadata')) {
            return 0;
        }

        $metadata = json_decode($setupMoodle->metadata, true);

        return !empty($metadata['is_conected']) ? 1 : 0;
    }

    private function getLastActivities(array $usernames)
    {
        $usernames = array_values(array_filter(array_unique($usernames)));
        if (empty($usernames)) {
            return collect();
        }

        return DB::table('log_login')
            ->select('Username', 'CreatedAt')
            ->where('Status', 1)
            ->whereIn('Username', $usernames)
            ->orderByDesc('CreatedAt')
            ->get()
            ->unique('Username')
            ->keyBy('Username');
    }
}
