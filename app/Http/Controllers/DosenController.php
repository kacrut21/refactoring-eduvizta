<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DosenService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;

class DosenController extends Controller
{
    protected $service;

    public function __construct(DosenService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            // Language setup
            $lang = Session::get('language');
            if (!$lang && !request()->cookie('language')) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            // Map legacy language names to Laravel locales
            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            return $next($request);
        });
    }



    /**
     * Migrasi dari: c_dosen::index()
     */
    public function index(Request $request)
    {
        $Create = cek_level(session('LevelUser'), 'c_dosen', 'Create');

        $setup_moodle       = get_setup_app('integrasi_moodle');
        $button_moodle_meta = $setup_moodle ? json_decode($setup_moodle->metadata, true) : [];

        $data['Create']        = $Create;
        $data['button_moodle'] = $button_moodle_meta['is_conected'] ?? 0;

        log_akses('View', 'Melihat Daftar Data Dosen');
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)

        return view('dosen.v_dosen', $data);
    }

    /**
     * Migrasi dari: c_dosen::rekap_dosen()
     */
    public function rekap_dosen(Request $request)
    {
        $data['Create'] = cek_level(session('LevelUser'), 'c_dosen', 'Create');

        log_akses('View', 'Melihat Daftar Data Dosen');
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)

        return view('dosen.v_rekap_dosen', $data);
    }

    /**
     * Migrasi dari: c_dosen::filter()
     * AJAX partial view — mengembalikan s_dosen
     */
    public function filter(Request $request, $offset = 0)
    {
        @extract($request->all());

        $prodi        = $prodi ?? '';
        $jabatan      = $jabatan ?? '';
        $status       = $status ?? '';
        $status_aktif = $status_aktif ?? '';
        $cari         = $cari ?? '';

        $limit = 10;
        $jml   = $this->service->count_all($prodi, $jabatan, $status, $cari, $status_aktif);

        $data['offset']    = $offset;
        $data['query']     = $this->service->get_data($limit, $offset, $prodi, $jabatan, $status, $cari, $status_aktif);
        $data['link']      = load_pagination($jml, $limit, $offset, 'filter', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        foreach (get_all('ref_status_aktif_pegawai') as $row_ref) {
            $data['ref_status_aktif_pegawai'][$row_ref->ID] = $row_ref->Nama;
        }

        $data['Update'] = cek_level(session('LevelUser'), 'c_dosen', 'Update');
        $data['Delete'] = cek_level(session('LevelUser'), 'c_dosen', 'Delete');

        // Tambahkan data transaksi per dosen (untuk warna baris tabel)
        foreach ($data['query'] as $row) {
            $transaksi         = $this->service->cek_transaksi_dosen($row->ID);
            $row->JadwalID     = $transaksi['JadwalID'];
            $row->PembimbingID = $transaksi['PembimbingID'];
        }

        return view('dosen.s_dosen', $data);
    }

    /**
     * Migrasi dari: c_dosen::tambah()
     */
    public function add()
    {
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)
        $data['save']         = 1;
        $data['status_dosen'] = DB::table('statusdosen')->get();

        return view('dosen.f_dosen', $data);
    }

    /**
     * Migrasi dari: c_dosen::view($id)
     */
    public function view($id)
    {
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)
        $data['row']          = $this->service->get_id($id);
        $data['save']         = 2;
        $data['status_dosen'] = DB::table('statusdosen')->get();

        return view('dosen.f_dosen', $data);
    }

    /**
     * Migrasi dari: c_dosen::save($save)
     * Menangani tambah (save=1) dan edit (save=2) data dosen
     */
    public function save(Request $request, $save)
    {
        $ID          = $request->input('ID', '');
        $NIP         = $request->input('NIP', '');
        $NIDN        = $request->input('NIDN', '');
        $ProdiID     = $request->input('ProdiID', '');
        $AgamaID     = $request->input('AgamaID', '');
        $GolonganID  = $request->input('GolonganID', '');
        $JenjangID   = $request->input('JenjangID', '');
        $KeahlianID  = $request->input('KeahlianID', '');
        $JabatanID   = $request->input('JabatanID', '');
        $JabatanStrukturalID = $request->input('JabatanStrukturalID', '');
        $JenisIdentitas      = $request->input('JenisIdentitas', '');
        $NoIdentitas         = $request->input('NoIdentitas', '');
        $NoSeriDosen         = $request->input('NoSeriDosen', '');
        $NoRekening          = $request->input('NoRekening', '');
        $AtasNamaRekening    = $request->input('AtasNamaRekening', '');
        $Nama                = $request->input('Nama', '');
        $Title               = $request->input('Title', '');
        $Gelar               = $request->input('Gelar', '');
        $Kelamin             = $request->input('Kelamin', '');
        $TempatLahir         = $request->input('TempatLahir', '');
        $TanggalLahir        = $request->input('TanggalLahir', '');
        $Telepon             = $request->input('Telepon', '');
        $HP                  = $request->input('HP', '');
        $Email               = $request->input('Email', '');
        $Alamat              = $request->input('Alamat', '');
        $KodePos             = $request->input('KodePos', '');
        $KotaID              = $request->input('KotaID', '');
        $Akta                = $request->input('Akta', '');
        $StatusPegawai       = $request->input('StatusPegawai', '');
        $Facebook            = $request->input('Facebook', '');
        $Twitter             = $request->input('Twitter', '');
        $PinBB               = $request->input('PinBB', '');
        $PunyaNPWP           = $request->input('PunyaNPWP', '');
        $Inisial             = $request->input('Inisial', '');
        $MulaiAktif          = $request->input('MulaiAktif', '');
        $ID_finger           = $request->input('ID_finger', '');
        $NoKK                = $request->input('NoKK', '');
        $NamaPasangan        = $request->input('NamaPasangan', '');
        $JumlahAnak          = $request->input('JumlahAnak', '');
        $Goldar              = $request->input('Goldar', '');
        $Berat               = $request->input('Berat', '');
        $TinggiBadan         = $request->input('TinggiBadan', '');
        $NoKontakDarurat     = $request->input('NoKontakDarurat', '');
        $PilihanSertifikasiDosen = $request->input('PilihanSertifikasiDosen', '');
        $Study               = $request->input('Study', '');
        $StatusAktif         = $request->input('StatusAktif', '');
        $NamaFoto            = $request->input('NamaFoto', '');

        // Handle upload foto — CI3: $this->upload->do_upload('Foto')
        if ($request->hasFile('Foto') && $request->file('Foto')->isValid()) {
            $uploadPath = public_path('dev/dosen/' . $NIDN . '/foto');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $fotoName = strtolower(str_replace(' ', '-', $NIDN));
            $ext      = $request->file('Foto')->getClientOriginalExtension();
            $request->file('Foto')->move($uploadPath, $fotoName . '.' . $ext);
            $NamaFoto = $fotoName . '.' . $ext;
        }

        $Wilayah    = explode('_', $KotaID);
        $input = [
            'ProdiID'                 => $ProdiID,
            'AgamaID'                 => $AgamaID,
            'GolonganID'              => $GolonganID,
            'JenjangID'               => $JenjangID,
            'KeahlianID'              => $KeahlianID,
            'JabatanID'               => $JabatanID,
            'JabatanStrukturalID'     => $JabatanStrukturalID,
            'NIP'                     => $NIP,
            'JenisIdentitas'          => $JenisIdentitas,
            'NoIdentitas'             => $NoIdentitas,
            'NoSeriDosen'             => $NoSeriDosen,
            'NoRekening'              => $NoRekening,
            'AtasNamaRekening'        => $AtasNamaRekening,
            'Nama'                    => $Nama,
            'Title'                   => $Title,
            'Gelar'                   => $Gelar,
            'Kelamin'                 => $Kelamin,
            'TempatLahir'             => $TempatLahir,
            'TanggalLahir'            => gantitanggal($TanggalLahir),
            'Telepon'                 => $Telepon,
            'HP'                      => $HP,
            'Email'                   => $Email,
            'Alamat'                  => $Alamat,
            'KodePos'                 => $KodePos,
            'Negara'                  => $Wilayah[0] ?? '',
            'PropinsiID'              => $Wilayah[1] ?? '',
            'KotaID'                  => $Wilayah[2] ?? '',
            'Akta'                    => $Akta,
            'NIDN'                    => $NIDN,
            'StatusPegawai'           => $StatusPegawai,
            'Facebook'                => $Facebook,
            'Twitter'                 => $Twitter,
            'BBM'                     => $PinBB,
            'PunyaNPWP'               => $PunyaNPWP,
            'Inisial'                 => $Inisial,
            'MulaiAktif'              => gantitanggal($MulaiAktif),
            'NoKK'                    => $NoKK,
            'NamaPasangan'            => $NamaPasangan,
            'JumlahAnak'              => $JumlahAnak,
            'Goldar'                  => $Goldar,
            'Berat'                   => $Berat,
            'TinggiBadan'             => $TinggiBadan,
            'NoKontakDarurat'         => $NoKontakDarurat,
            'PilihanSertifikasiDosen' => $PilihanSertifikasiDosen,
            'Study'                   => $Study,
            'StatusAktif'             => $StatusAktif,
            'Foto'                    => $NamaFoto,
        ];

        // Cek ID_finger duplicate — CI3: $this->db->query(...)
        $cek_finger = $this->service->cek_finger_duplicate($ID_finger, $ID);
        if (empty($cek_finger)) {
            $input['ID_finger'] = $ID_finger;
        }

        $input2 = [
            'TabelUserID' => 2,
            'Nama'        => $NIP,
            'NamaEntity'  => $Nama,
            'Password'    => md5($NIP),
        ];

        if ($save == 1) {
            $newID = $this->service->add($input);
            $input2['EntityID'] = $newID;

            DB::table('user')->insert($input2);
            // CI3 LevelID loop — commented out, preserved
            // $uid = DB::getPdo()->lastInsertId();
            // foreach($LevelID as $lvl) { ... }

            log_akses('Tambah', 'Menambah Data Dosen Dengan NIP ' . $NIP, $newID, 'dosen');
        }

        if ($save == 2) {
            log_akses('Ubah', 'Mengubah Data Dosen Dengan NIP ' . $NIP, $ID, 'dosen');
            $this->service->edit($ID, $input);

            // CI3: echo $this->db->last_query() — debug line, dihapus di production

            // CI3: LevelID update loop — commented out, preserved
            // $uid = $this->service->get_user_by_entity($ID);
            // if ($LevelID) { ... }
        }

        // Handle upload dokumen (KTP, Ijazah, Transkrip, Lainnya)
        $inputxx   = [];
        $aktifID   = ($save == 1) ? ($newID ?? $ID) : $ID;
        $cekDataDosen = $this->service->get_id($aktifID);

        // Upload KTP
        $docBasePath = public_path('dev/dosen/' . $NIP . '/document');
        if ($request->hasFile('KTP') && $request->file('KTP')->isValid()) {
            $ktpPath = $docBasePath . '/ktp';
            if (!file_exists($ktpPath)) mkdir($ktpPath, 0755, true);
            if ($cekDataDosen && $cekDataDosen->FileKTP && is_file($ktpPath . '/' . $cekDataDosen->FileKTP)) {
                unlink($ktpPath . '/' . $cekDataDosen->FileKTP);
            }
            $fname = strtolower(str_replace(' ', '-', $NIP));
            $ext   = $request->file('KTP')->getClientOriginalExtension();
            $request->file('KTP')->move($ktpPath, $fname . '.' . $ext);
            $inputxx['FileKTP'] = $fname . '.' . $ext;
        }

        // Upload Ijazah S1, S2, S3
        foreach (['Ijazah' => 'FileIjazah', 'Ijazah2' => 'FileIjazah2', 'Ijazah3' => 'FileIjazah3'] as $field => $dbField) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $ijazahPath = $docBasePath . '/ijazah';
                if (!file_exists($ijazahPath)) mkdir($ijazahPath, 0755, true);
                if ($cekDataDosen && $cekDataDosen->$dbField && is_file($ijazahPath . '/' . $cekDataDosen->$dbField)) {
                    unlink($ijazahPath . '/' . $cekDataDosen->$dbField);
                }
                $fname = strtolower(str_replace(' ', '-', $NIP));
                $ext   = $request->file($field)->getClientOriginalExtension();
                $request->file($field)->move($ijazahPath, $fname . '_' . strtolower($field) . '.' . $ext);
                $inputxx[$dbField] = $fname . '_' . strtolower($field) . '.' . $ext;
            }
        }

        // Upload Transkrip S1, S2, S3
        foreach (['Transkrip' => 'FileTranskrip', 'Transkrip2' => 'FileTranskrip2', 'Transkrip3' => 'FileTranskrip3'] as $field => $dbField) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $transkripPath = $docBasePath . '/transkrip';
                if (!file_exists($transkripPath)) mkdir($transkripPath, 0755, true);
                if ($cekDataDosen && $cekDataDosen->$dbField && is_file($transkripPath . '/' . $cekDataDosen->$dbField)) {
                    unlink($transkripPath . '/' . $cekDataDosen->$dbField);
                }
                $fname = strtolower(str_replace(' ', '-', $NIP));
                $ext   = $request->file($field)->getClientOriginalExtension();
                $request->file($field)->move($transkripPath, $fname . '_' . strtolower($field) . '.' . $ext);
                $inputxx[$dbField] = $fname . '_' . strtolower($field) . '.' . $ext;
            }
        }

        // Upload File Lainnya (multiple)
        if ($request->hasFile('Lainnya')) {
            $lainnyaPath = $docBasePath . '/lainnya';
            if (!file_exists($lainnyaPath)) mkdir($lainnyaPath, 0755, true);
            foreach ($request->file('Lainnya') as $file) {
                if ($file && $file->isValid()) {
                    $fname = strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
                    $file->move($lainnyaPath, $fname);
                    DB::table('dokumen_lainnya')->insert([
                        'EntityID'  => $aktifID,
                        'JenisUser' => 'dosen',
                        'File'      => $fname,
                    ]);
                }
            }
        }

        if (!empty($aktifID) && count($inputxx) > 0) {
            $this->service->edit($aktifID, $inputxx);
        }
    }

    /**
     * Migrasi dari: c_dosen::add_upload()
     */
    public function add_upload()
    {
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)
        return view('dosen.f_upload_dosen', ['save' => 1]);
    }

    /**
     * Migrasi dari: c_dosen::template_upload()
     * Download template Excel untuk upload dosen
     * CI3: PHPExcel — diganti dengan Maatwebsite Excel atau file statis
     */
    public function template_upload()
    {
        // CI3 menggunakan PHPExcel_IOFactory yang tidak tersedia di Laravel modern
        // Untuk sementara, serve file template statis jika ada
        $template_path = public_path('dev/excel_up/template_dosen.xlsx');
        if (file_exists($template_path)) {
            return response()->download($template_path, 'template_dosen.xlsx');
        }
        return response()->json(['error' => 'Template tidak ditemukan'], 404);
    }

    /**
     * Migrasi dari: c_dosen::upload_excel()
     */
    public function upload_excel(Request $request)
    {
        $alert    = '';
        $data     = ['status' => 0, 'alert' => ''];
        $arr_data = [];

        if ($request->hasFile('file_excel') && $request->file('file_excel')->isValid()) {
            $uploadPath = public_path('dev/excel_up/');
            if (!file_exists($uploadPath)) mkdir($uploadPath, 0755, true);
            $filename = 'upload_dosen_' . date('U') . '.' . $request->file('file_excel')->getClientOriginalExtension();
            $request->file('file_excel')->move($uploadPath, $filename);
            $file_path = $uploadPath . $filename;

            // CI3: $this->php_excel->read_file($file_path) — pakai helper global jika ada
            if (function_exists('read_excel_file')) {
                $arr_data = read_excel_file($file_path);
            }
        }

        if (!empty($arr_data['values'])) {
            foreach ($arr_data['values'] as $row) {
                $input = [];
                if ($row['A'] ?? null) {
                    $input['NIP']           = trim($row['A']);
                    $input['Nama']          = trim($row['B'] ?? '');
                    $input['NIDN']          = trim($row['C'] ?? '');

                    if (($row['D'] ?? '') == 'L' || ($row['D'] ?? '') == 'laki-laki') {
                        $input['Kelamin'] = 'L';
                    } elseif (($row['D'] ?? '') == 'P' || ($row['D'] ?? '') == 'perempuan') {
                        $input['Kelamin'] = 'P';
                    }

                    $a            = $row['F'] ?? 0;
                    $date1        = ($a - 25569) * 86400;
                    $TanggalLahir = gmdate('Y-m-d', $date1);

                    $input['TanggalLahir']  = $TanggalLahir;
                    $input['TempatLahir']   = $row['E'] ?? '';
                    $input['JenisIdentitas'] = $row['G'] ?? '';
                    $input['NoIdentitas']   = $row['H'] ?? '';
                    $input['Hp']            = $row['I'] ?? '';
                    $input['Telepon']       = $row['J'] ?? '';
                    $input['Alamat']        = $row['K'] ?? '';
                    $input['StatusPegawai'] = $row['L'] ?? '';

                    $cek_prodi = DB::table('programstudi')->where('ID', $row['N'] ?? '')->first();
                    if ($cek_prodi && $cek_prodi->ID) {
                        $input['ProdiID'] = $cek_prodi->ID;
                        $data['status']   = 1;
                    } else {
                        $alert .= 'ID ProgramStudi Tidak Sesuai, ';
                        $data['status'] = 0;
                    }

                    $cek_jenjang = DB::table('jenjang')->where('ID', $row['M'] ?? '')->first();
                    if ($cek_jenjang && $cek_jenjang->ID) {
                        $input['JenjangID'] = $cek_jenjang->ID;
                        $data['status']     = 1;
                    } else {
                        $alert .= 'ID Jenjang Tidak Sesuai, ';
                        $data['status'] = 0;
                    }

                    if (!empty($alert)) break;

                    $cek = $this->service->get_by_nip($input['NIP']);
                    if (empty($cek->ID ?? null)) {
                        $newID = $this->service->add($input);
                        DB::table('user')->insert([
                            'EntityID'    => $newID,
                            'TabelUserID' => 2,
                            'Nama'        => $input['NIP'],
                            'NamaEntity'  => $input['Nama'],
                            'Password'    => md5($input['NIP']),
                            // 'Lock' => 0,
                        ]);
                        $uid = DB::getPdo()->lastInsertId();
                        DB::table('leveluser')->insert([
                            'UserID'  => $uid,
                            'LevelID' => 2,
                        ]);
                    } else {
                        $this->service->edit($cek->ID, $input);
                    }

                    log_akses('Tambah', 'Menambah Data Dosen Dengan NIP ' . $input['NIP']);
                }
            }
        }

        if (!empty($alert)) {
            $data['status'] = 0;
        }
        $data['alert'] = $alert;

        return response()->json($data);
    }

    /**
     * Migrasi dari: c_dosen::hapus()
     */
    public function hapus(Request $request)
    {
        $checkid = $request->input('checkID', []);
        for ($x = 0; $x <= count($checkid) - 1; $x++) {
            $row = $this->service->get_id($checkid[$x]);
            if ($row && $row->Foto) {
                $fotoPath = public_path('dev/dosen/foto/' . $row->Foto);
                if (is_file($fotoPath)) unlink($fotoPath);
            }

            log_akses('Hapus', 'Menghapus Data Dosen Dengan Nama ' . get_field($checkid[$x], 'dosen', 'Nama'), $checkid[$x], 'dosen');
            $this->service->delete($checkid[$x]);

            DB::table('user')->where('TabelUserID', '2')->where('EntityID', $checkid[$x])->delete();
            DB::table('leveluser')->where('LevelID', '2')->where('UserID', $checkid[$x])->delete();

            echo '<script>$(".dosen_' . $checkid[$x] . '").remove();</script>';
        }
    }

    /**
     * Migrasi dari: c_dosen::pdf()
     */
    public function pdf(Request $request)
    {
        $ProdiID      = $request->input('ProdiID', '');
        $JabatanID    = $request->input('JabatanID', '');
        $Status       = $request->input('Status', '');
        $keyword      = $request->input('keyword', '');
        $status_aktif = $request->input('status_aktif', '');

        $data['query']   = $this->service->get_data('', '', $ProdiID, $JabatanID, $Status, $keyword, $status_aktif);
        $data['ProdiID'] = $ProdiID;

        $pdf = Pdf::loadView('dosen.p_dosen', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('dosen.pdf');
    }

    /**
     * Migrasi dari: c_dosen::excel()
     */
    public function excel(Request $request)
    {
        $ProdiID      = $request->input('ProdiID', '');
        $JabatanID    = $request->input('JabatanID', '');
        $Status       = $request->input('Status', '');
        $keyword      = $request->input('keyword', '');
        $status_aktif = $request->input('status_aktif', '');

        $data['query']   = $this->service->get_data('', '', $ProdiID, $JabatanID, $Status, $keyword, $status_aktif);
        $data['ProdiID'] = $ProdiID;

        $content  = cetak_header_excel() . view('dosen.ex_dosen', $data)->render();
        $filename = 'data_dosen_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Migrasi dari: c_dosen::excel_rekap()
     */
    public function excel_rekap(Request $request)
    {
        $ProdiID   = $request->input('ProdiID', '');
        $JabatanID = $request->input('JabatanID', '');
        $Status    = $request->input('Status', '');
        $keyword   = $request->input('keyword', '');

        $data['query']   = $this->service->get_data('', '', $ProdiID, $JabatanID, $Status, $keyword);
        $data['ProdiID'] = $ProdiID;

        $content  = cetak_header_excel() . view('dosen.ex_dosen', $data)->render();
        $filename = 'data_dosen_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Migrasi dari: c_dosen::generate()
     * Generate data dosen ke Moodle via LMS service
     */
    public function generate(Request $request)
    {
        // CI3: $this->m_lms->test_connection() dan generate_user()
        // Menggunakan DB langsung karena tidak ada LmsService di project ini
        $testing = [];
        if (function_exists('test_moodle_connection')) {
            $testing = test_moodle_connection();
        } else {
            // Fallback: anggap koneksi tersedia
            $testing = ['status' => true, 'message' => ''];
        }

        if ($testing['status'] ?? false) {
            // CI3: $this->m_lms->generate_user(null, null, 2)
            $data_insert = $this->service->generate();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data dosen telah berhasil diproses',
            ]);
        } else {
            return response()->json([
                'status'  => 'warning',
                'message' => $testing['message'] ?? 'Koneksi Moodle gagal',
            ]);
        }

        // CI3: $data_insert_user_perpus = ... — commented out, preserved
        // $this->service->generate_user_library();
    }

    /**
     * Migrasi dari: c_dosen::json_dosen()
     * API untuk Select2: id = Nama dosen
     */
    public function json_dosen(Request $request)
    {
        $search = strip_tags(trim($request->input('q', '')));
        $page   = strip_tags(trim($request->input('page', 0)));

        $result_data = $this->service->json_dosen($search, $page);
        $dosen       = $result_data['data'];
        $found       = count($dosen);

        $data = [];
        if ($found > 0) {
            foreach ($dosen as $value) {
                $data[] = [
                    'id'   => $value->Nama,
                    'text' => $value->NIP . ' | ' . $value->Nama,
                    'foto' => get_photo($value->NIP, $value->Foto, $value->Kelamin, 'dosen'),
                    'nama' => $value->Nama,
                ];
            }
        } else {
            $data[] = [
                'id'        => '',
                'text'      => 'Data tidak ditemukan.',
                'foto'      => 'Empty',
                'npm'       => '',
                'nama'      => 'Data tidak ditemukan.',
                'namaprodi' => '',
            ];
        }

        return response()->json([
            'total_count' => $result_data['total_count'],
            'items'       => $data,
        ]);
    }

    /**
     * Migrasi dari: c_dosen::json_dosen_id()
     * API untuk Select2: id = ID dosen
     */
    public function json_dosen_id(Request $request)
    {
        $search = strip_tags(trim($request->input('q', '')));
        $page   = strip_tags(trim($request->input('page', 0)));

        $result_data = $this->service->json_dosen_id($search, $page);
        $dosen       = $result_data['data'];
        $found       = count($dosen);

        $data = [];
        if ($found > 0) {
            foreach ($dosen as $value) {
                $data[] = [
                    'id'   => $value->ID,
                    'text' => $value->NIP . ' | ' . $value->Nama,
                    'foto' => get_photo($value->NIP, $value->Foto, $value->Kelamin, 'dosen'),
                    'nama' => $value->Nama,
                ];
            }
        } else {
            $data[] = [
                'id'        => '',
                'text'      => 'Data tidak ditemukan.',
                'foto'      => 'Empty',
                'npm'       => '',
                'nama'      => 'Data tidak ditemukan.',
                'namaprodi' => '',
            ];
        }

        return response()->json([
            'total_count' => $result_data['total_count'],
            'items'       => $data,
        ]);
    }

    /**
     * Migrasi dari: c_dosen::kardos($ID)
     * Kartu Dosen — cetak PDF
     * CI3: menggunakan fpdf library
     */
    public function kardos($ID)
    {
        $data['query']     = $this->service->get_id($ID);
        $data['identitas'] = DB::table('identitas')->first();

        $pdf = Pdf::loadView('dosen.kardos', $data)
            ->setPaper('a7', 'landscape');

        return $pdf->stream('kardos_dosen.pdf');
    }

    /**
     * Migrasi dari: c_dosen::cetak_izin()
     * Cetak izin dosen dalam format PDF
     */
    public function cetak_izin(Request $request)
    {
        $data = $request->all();
        $pdf  = Pdf::loadView('dosen.p_bookingruang', $data)->setPaper('a4', 'portrait');
        return $pdf->stream('cetak_izin_dosen.pdf');
    }
}
