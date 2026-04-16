<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\LevelModulController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ListDosenKbkController;
use App\Http\Controllers\RekapPembimbingController;
use App\Http\Controllers\RekapPembimbingSkripsiController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\TahunController;
use App\Http\Controllers\C_generatenim;
use App\Http\Controllers\C_editnpm;
use App\Http\Controllers\C_student_record;
use App\Http\Controllers\KelasController;

Route::get('/', [WelcomeController::class , 'index'])->name('welcome');

// Dashboard protected by Session Login
Route::middleware([\App\Http\Middleware\CheckUserSession::class])->group(function () {
    Route::get('dashboard', [DashboardController::class , 'index'])->name('dashboard');
    Route::get('dashboard/reset', [DashboardController::class , 'reset'])->name('dashboard.reset');
    Route::get('dashboard/modul/{id}', [DashboardController::class , 'set_modul'])->name('dashboard.set_modul');
});

Route::prefix('welcome')->group(function () {

    Route::get('/search_alur', [WelcomeController::class , 'search_alur']);
    Route::post('/cek_logout', [WelcomeController::class , 'cek_logout']);
    Route::get('/menu/{id}', [WelcomeController::class , 'menu']);
    Route::get('/help/{id}', [WelcomeController::class , 'help']);
    Route::get('/cariuser/{id}', [WelcomeController::class , 'cariuser']);
    Route::post('/change_language/{lang}/{i18}', [WelcomeController::class , 'change_language']);
    Route::post('/fd', [WelcomeController::class , 'fd']);

});

Route::prefix('level')->group(function () {
    Route::get('/', [LevelController::class , 'index']);
    Route::match (['get', 'post'], 'search/{offset?}', [LevelController::class , 'search']);
    Route::get('add', [LevelController::class , 'add']);
    Route::get('view/{id}', [LevelController::class , 'view']);
    Route::post('save/{save}', [LevelController::class , 'save']);
    Route::post('delete', [LevelController::class , 'delete']);
    Route::get('pdf', [LevelController::class , 'pdf']);
    Route::get('excel', [LevelController::class , 'excel']);
});

Route::prefix('levelmodul')->group(function () {
    Route::get('/', [LevelModulController::class , 'index']);
    Route::match (['get', 'post'], 'search', [LevelModulController::class , 'search']);
    Route::get('add', [LevelModulController::class , 'add']);
    Route::get('view/{id}', [LevelModulController::class , 'view']);
    Route::post('save/{save}', [LevelModulController::class , 'save']);
    Route::post('delete', [LevelModulController::class , 'delete']);
    Route::get('pdf', [LevelModulController::class , 'pdf']);
    Route::get('excel', [LevelModulController::class , 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('mahasiswa')->group(function () {
    Route::get('/', [MahasiswaController::class , 'index']);
    Route::match (['get', 'post'], 'search/{offset?}', [MahasiswaController::class , 'search']);
    Route::get('add', [MahasiswaController::class , 'add']);
    Route::get('view/{id}', [MahasiswaController::class , 'view']);
    Route::post('save/{save}', [MahasiswaController::class , 'save']);
    Route::post('delete', [MahasiswaController::class , 'delete']);
    Route::post('changeStatusKetua', [MahasiswaController::class , 'changeStatusKetua']);
    Route::post('saveKons', [MahasiswaController::class , 'saveKons']);
    Route::post('daftarFile', [MahasiswaController::class , 'daftarFile']);
    Route::get('showDocument', [MahasiswaController::class , 'showDocument']); // Updated to GET since redirect uses it
    Route::get('add_upload', [MahasiswaController::class , 'add_upload']);
    Route::post('upload_excel', [MahasiswaController::class , 'upload_excel']);
    Route::get('template_upload', [MahasiswaController::class , 'template_upload']);
    Route::get('template_upload_biografi', [MahasiswaController::class , 'template_upload_biografi']);
    Route::post('edit_excel', [MahasiswaController::class , 'edit_excel']);
    Route::get('add_student', [MahasiswaController::class , 'add_student']);
    Route::post('generate', [MahasiswaController::class , 'generate']);
    Route::get('pdf', [MahasiswaController::class , 'pdf']);
    Route::get('excel', [MahasiswaController::class , 'excel']);
    Route::get('pdf_ktm', [MahasiswaController::class , 'pdf_ktm']);

    // Ajax endpoints
    Route::get('jsonSekolah', [MahasiswaController::class , 'jsonSekolah']);
    Route::get('jsonPT', [MahasiswaController::class , 'jsonPT']);
    Route::get('jsonNegara', [MahasiswaController::class , 'jsonNegara']);
    Route::get('json_mahasiswa2', [MahasiswaController::class , 'json_mahasiswa2']);
    Route::get('changeProdiPT', [MahasiswaController::class , 'changeProdiPT']);
    Route::post('changeWilayah', [MahasiswaController::class , 'changeWilayah']);
});

Route::middleware(['CheckUserSession'])->prefix('c_mahasiswa')->group(function () {
    Route::get('json_mahasiswa2', [MahasiswaController::class , 'json_mahasiswa2']);
});

Route::middleware(['CheckUserSession'])->prefix('dosen')->group(function () {
    Route::get('/', [DosenController::class , 'index']);
    Route::get('rekap', [DosenController::class , 'rekap_dosen']);
    Route::match (['get', 'post'], 'filter/{offset?}', [DosenController::class , 'filter']);
    Route::get('add', [DosenController::class , 'add']);
    Route::get('view/{id}', [DosenController::class , 'view']);
    Route::post('save/{save}', [DosenController::class , 'save']);
    Route::get('add_upload', [DosenController::class , 'add_upload']);
    Route::get('template_upload', [DosenController::class , 'template_upload']);
    Route::post('upload_excel', [DosenController::class , 'upload_excel']);
    Route::post('hapus', [DosenController::class , 'hapus']);
    Route::get('pdf', [DosenController::class , 'pdf']);
    Route::get('excel', [DosenController::class , 'excel']);
    Route::get('excel_rekap', [DosenController::class , 'excel_rekap']);
    Route::post('generate', [DosenController::class , 'generate']);
    Route::get('json_dosen', [DosenController::class , 'json_dosen']);
    Route::get('json_dosen_id', [DosenController::class , 'json_dosen_id']);
    Route::get('kardos/{id}', [DosenController::class , 'kardos']);
    Route::get('cetak_izin', [DosenController::class , 'cetak_izin']);
});

Route::middleware(['CheckUserSession'])->prefix('pembimbing')->group(function () {
    Route::get('/', [PembimbingController::class , 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PembimbingController::class , 'search']);
    Route::get('add', [PembimbingController::class , 'add']);
    Route::get('add_student/{pemid}', [PembimbingController::class , 'add_student']);
    Route::post('delete_student', [PembimbingController::class , 'delete_student']);
    Route::get('statusbimbingan/{pemid}', [PembimbingController::class , 'statusbimbingan']);
    Route::post('search_statusbimbingan', [PembimbingController::class , 'search_statusbimbingan']);
    Route::get('view/{id}', [PembimbingController::class , 'view']);
    Route::post('save/{save}', [PembimbingController::class , 'save']);
    Route::post('delete', [PembimbingController::class , 'delete']);
    Route::get('pdf', [PembimbingController::class , 'pdf']);
    Route::get('excel', [PembimbingController::class , 'excel']);
    Route::get('excel_', [PembimbingController::class , 'excel_']);
    Route::get('pdf22', [PembimbingController::class , 'pdf22']);
    Route::get('excel22', [PembimbingController::class , 'excel22']);
    Route::match(['get', 'post'], 'paging/{offset?}', [PembimbingController::class , 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [PembimbingController::class , 'paging2']);
    Route::get('changedosenpembimbing', [PembimbingController::class , 'changedosenpembimbing']);
    Route::get('approvalPA', [PembimbingController::class , 'approvalPA']);
    Route::post('searchDraftPA', [PembimbingController::class , 'searchDraftPA']);
    Route::post('changeApproval', [PembimbingController::class , 'changeApproval']);
    Route::get('tools_update_tahun_berlaku', [PembimbingController::class , 'tools_update_tahun_berlaku']);
});

Route::middleware(['CheckUserSession'])->prefix('list_dosen_kbk')->group(function () {
    Route::get('/', [ListDosenKbkController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ListDosenKbkController::class, 'search']);
    Route::post('delete', [ListDosenKbkController::class, 'delete']);
    Route::get('pdf', [ListDosenKbkController::class, 'pdf']);
    Route::get('excel', [ListDosenKbkController::class, 'excel']);
    Route::get('excel_', [ListDosenKbkController::class, 'excel_']);
});

Route::middleware(['CheckUserSession'])->prefix('rekap_pembimbing')->group(function () {
    Route::get('/', [RekapPembimbingController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [RekapPembimbingController::class, 'search']);
    Route::get('view/{id}', [RekapPembimbingController::class, 'view']);
    Route::get('pdf', [RekapPembimbingController::class, 'pdf']);
    Route::get('excel', [RekapPembimbingController::class, 'excel']);
    Route::get('excel_', [RekapPembimbingController::class, 'excel_']);
});

Route::middleware(['CheckUserSession'])->prefix('rekap_pembimbingskripsi')->group(function () {
    Route::get('/', [RekapPembimbingSkripsiController::class, 'index']);
    Route::match(['get', 'post'], 'filter/{offset?}', [RekapPembimbingSkripsiController::class, 'filter']);
    Route::get('pdf', [RekapPembimbingSkripsiController::class, 'pdf']);
    Route::get('excel', [RekapPembimbingSkripsiController::class, 'excel']);
    Route::get('excel_', [RekapPembimbingSkripsiController::class, 'excel_']);
});

Route::middleware(['CheckUserSession'])->prefix('c_tahun')->group(function () {
    Route::post('changetahun', [TahunController::class, 'changetahun']);
});

Route::middleware(['CheckUserSession'])->prefix('c_generatenim')->group(function () {
    Route::get('/', [C_generatenim::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [C_generatenim::class, 'search']);
    Route::post('generate', [C_generatenim::class, 'generate']);
    Route::post('batalGenerate', [C_generatenim::class, 'batalGenerate']);
    Route::get('pdf', [C_generatenim::class, 'pdf']);
    Route::get('excel', [C_generatenim::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('generatenim')->group(function () {
    Route::get('/', [C_generatenim::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [C_generatenim::class, 'search']);
    Route::post('generate', [C_generatenim::class, 'generate']);
    Route::post('batalGenerate', [C_generatenim::class, 'batalGenerate']);
    Route::get('pdf', [C_generatenim::class, 'pdf']);
    Route::get('excel', [C_generatenim::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_editnpm')->group(function () {
    Route::get('/', [C_editnpm::class, 'index']);
    Route::post('lihat_mahasiswa', [C_editnpm::class, 'lihat_mahasiswa']);
    Route::post('save', [C_editnpm::class, 'save']);
});

Route::middleware(['CheckUserSession'])->prefix('editnpm')->group(function () {
    Route::get('/', [C_editnpm::class, 'index']);
    Route::post('lihat_mahasiswa', [C_editnpm::class, 'lihat_mahasiswa']);
    Route::post('save', [C_editnpm::class, 'save']);
});

Route::middleware(['CheckUserSession'])->prefix('c_kelas')->group(function () {
    Route::post('changekelas', function (Request $request) {
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $kelasID = $request->input('KelasID', '');
        $kelasID2 = $request->input('KelasID2', '');

        $query = DB::table('kelas')->orderBy('Nama', 'ASC');
        if ($programID) {
            $query->where(function ($q) use ($programID) {
                $q->where('ProgramID', $programID)->orWhere('ProgramID', '0');
            });
        }
        if ($prodiID) {
            $query->where(function ($q) use ($prodiID) {
                $q->where('ProdiID', $prodiID)->orWhere('ProdiID', '0');
            });
        }

        $rows = $query->get();
        $html = '<option value="">-- Pilih Kelas --</option>';
        $prodiCache = [];
        $jenjangCache = [];

        foreach ($rows as $row) {
            if (!isset($prodiCache[$row->ProdiID])) {
                $prodi = DB::table('programstudi')->select('ID', 'Nama', 'ProdiID', 'JenjangID')->where('ID', $row->ProdiID)->first();
                if (!$prodi) continue;
                $prodiCache[$row->ProdiID] = $prodi;
                $jenjangCache[$row->ProdiID] = DB::table('jenjang')->select('Nama')->where('ID', $prodi->JenjangID)->first();
            }
            $namaProdi = $prodiCache[$row->ProdiID]->Nama;
            $namaJenjang = $jenjangCache[$row->ProdiID]->Nama ?? '';

            $selected = '';
            if ($kelasID2) {
                $selected = in_array($row->ID, explode(',', $kelasID2)) ? 'selected' : '';
            } elseif ($kelasID == $row->ID) {
                $selected = 'selected';
            }

            $html .= '<option ' . $selected . ' value="' . e($row->ID) . '">' . e($namaJenjang) . '-' . e($namaProdi) . ' | Kelas ' . e($row->Nama) . '</option>';
        }

        return $html;
    });
});

Route::middleware(['CheckUserSession'])->prefix('c_student_record')->group(function () {
    Route::get('/', [C_student_record::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [C_student_record::class, 'search']);
    Route::get('disetujui/{mhswID}/{approval}', [C_student_record::class, 'disetujui']);
    Route::post('s_disetujui', [C_student_record::class, 's_disetujui']);
    Route::get('pelanggaran/{MhswID}', [C_student_record::class, 'pelanggaran']);
    Route::post('s_pelanggaran', [C_student_record::class, 's_pelanggaran']);
    Route::get('hasilstudi/{IDMhsw}', [C_student_record::class, 'hasilstudi']);
    Route::get('transkrip/{MhswID}', [C_student_record::class, 'transkrip']);
    Route::post('s_hasilstudi', [C_student_record::class, 's_hasilstudi']);
    Route::get('kehadiran/{MhswID}', [C_student_record::class, 'kehadiran']);
    Route::post('s_kehadiran', [C_student_record::class, 's_kehadiran']);
    Route::get('detail_kehadiran/{MhswID}/{JadwalID}', [C_student_record::class, 'detail_kehadiran']);
    Route::get('ipk/{mhswID}', [C_student_record::class, 'ipk']);
    Route::get('pembayaran/{MhswID}', [C_student_record::class, 'pembayaran']);
    Route::get('assesment/{MhswID}', [C_student_record::class, 'assesment']);
    Route::post('s_assesment', [C_student_record::class, 's_assesment']);
    Route::get('rekap_kehadiran/{MhswID}', [C_student_record::class, 'rekap_kehadiran']);
    Route::post('s_rekap_kehadiran', [C_student_record::class, 's_rekap_kehadiran']);
    Route::get('tagihan/{MhswID}', [C_student_record::class, 'tagihan']);
    Route::post('s_tagihan', [C_student_record::class, 's_tagihan']);
    Route::get('kwitansi', [C_student_record::class, 'kwitansi']);
    Route::post('kirim_sp', [C_student_record::class, 'kirim_sp']);
    Route::get('RiwayatSP/{MhswID}', [C_student_record::class, 'RiwayatSP']);
    Route::post('riwayat_sp', [C_student_record::class, 'riwayat_sp']);
    Route::get('cetakSP/{MhswID}/{ID}', [C_student_record::class, 'cetakSP']);
    Route::post('list_diskon', [C_student_record::class, 'list_diskon']);
    Route::get('pdf', [C_student_record::class, 'pdf']);
    Route::get('excel_', [C_student_record::class, 'excel_']);
    Route::get('excel', [C_student_record::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('student_record')->group(function () {
    Route::get('/', [C_student_record::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [C_student_record::class, 'search']);
    Route::get('disetujui/{mhswID}/{approval}', [C_student_record::class, 'disetujui']);
    Route::post('s_disetujui', [C_student_record::class, 's_disetujui']);
    Route::get('pelanggaran/{MhswID}', [C_student_record::class, 'pelanggaran']);
    Route::post('s_pelanggaran', [C_student_record::class, 's_pelanggaran']);
    Route::get('hasilstudi/{IDMhsw}', [C_student_record::class, 'hasilstudi']);
    Route::get('transkrip/{MhswID}', [C_student_record::class, 'transkrip']);
    Route::post('s_hasilstudi', [C_student_record::class, 's_hasilstudi']);
    Route::get('kehadiran/{MhswID}', [C_student_record::class, 'kehadiran']);
    Route::post('s_kehadiran', [C_student_record::class, 's_kehadiran']);
    Route::get('detail_kehadiran/{MhswID}/{JadwalID}', [C_student_record::class, 'detail_kehadiran']);
    Route::get('ipk/{mhswID}', [C_student_record::class, 'ipk']);
    Route::get('pembayaran/{MhswID}', [C_student_record::class, 'pembayaran']);
    Route::get('assesment/{MhswID}', [C_student_record::class, 'assesment']);
    Route::post('s_assesment', [C_student_record::class, 's_assesment']);
    Route::get('rekap_kehadiran/{MhswID}', [C_student_record::class, 'rekap_kehadiran']);
    Route::post('s_rekap_kehadiran', [C_student_record::class, 's_rekap_kehadiran']);
    Route::get('tagihan/{MhswID}', [C_student_record::class, 'tagihan']);
    Route::post('s_tagihan', [C_student_record::class, 's_tagihan']);
    Route::get('kwitansi', [C_student_record::class, 'kwitansi']);
    Route::post('kirim_sp', [C_student_record::class, 'kirim_sp']);
    Route::get('RiwayatSP/{MhswID}', [C_student_record::class, 'RiwayatSP']);
    Route::post('riwayat_sp', [C_student_record::class, 'riwayat_sp']);
    Route::get('cetakSP/{MhswID}/{ID}', [C_student_record::class, 'cetakSP']);
    Route::post('list_diskon', [C_student_record::class, 'list_diskon']);
    Route::get('pdf', [C_student_record::class, 'pdf']);
    Route::get('excel_', [C_student_record::class, 'excel_']);
    Route::get('excel', [C_student_record::class, 'excel']);
});
