<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\LevelModulController;
use App\Http\Controllers\MasterModulController;
use App\Http\Controllers\ModulGrupController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\SubmodulController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ListDosenKbkController;
use App\Http\Controllers\RekapPembimbingController;
use App\Http\Controllers\RekapPembimbingSkripsiController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\TahunController;
use App\Http\Controllers\C_generatenim;
use App\Http\Controllers\C_editnpm;
use App\Http\Controllers\StudentRecordController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\KonversiController;
use App\Http\Controllers\DetailKurikulumController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\AgamaController;
use App\Http\Controllers\JenisSekolahController;
use App\Http\Controllers\JurusanSekolahController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\PenghasilanController;
use App\Http\Controllers\StatusMahasiswaController;
use App\Http\Controllers\JenisPendaftaranController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\JenjangController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\KampusController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PesertaWisudaController;
use App\Http\Controllers\VerifikasiLayakWisudaController;
use App\Http\Controllers\WisudaController;
use App\Http\Controllers\SetDosenKbkController;
use App\Http\Controllers\SetPembimbingSkripsiController;
use App\Http\Controllers\SetPembimbingProposalController;
use App\Http\Controllers\ApprovalDosenKbkController;
use App\Http\Controllers\MonitoringBimbinganProposalController;
use App\Http\Controllers\MonitoringBimbinganSkripsiController;
use App\Http\Controllers\ApprovalPengajuanProposalController;
use App\Http\Controllers\LihatNilaiPengajuanProposalController;
use App\Http\Controllers\ListPengajuanSidangController;
use App\Http\Controllers\JadwalSidangController;
use App\Http\Controllers\ListNilaiMahasiswaSidangController;
use App\Http\Controllers\SetYudisiumController;
use App\Http\Controllers\EdomDosenController;
use App\Http\Controllers\EdomMatakuliahController;
use App\Http\Controllers\EdomProdiController;
use App\Http\Controllers\EdomKriteriaController;
use App\Http\Controllers\LaporanEvaluasiInstitusiMahasiswaController;
use App\Http\Controllers\LaporanEvaluasiInstitusiDosenController;
use App\Http\Controllers\KuisionerController;
use App\Http\Controllers\AlumniPartnerController;
use App\Http\Controllers\AlumniLowonganController;
use App\Http\Controllers\AlumniLamaranController;
use App\Http\Controllers\AlumniTestimonialController;
use App\Http\Controllers\AlumniPerusahaanController;
use App\Http\Controllers\AlumniInfoController;
use App\Http\Controllers\AlumniAboutController;
use App\Http\Controllers\AlumniAgendaController;
use App\Http\Controllers\AlumniArtikelController;
use App\Http\Controllers\AlumniBannerController;
use App\Http\Controllers\AlumniPageController;
use App\Http\Controllers\AlumniMenuController;
use App\Http\Controllers\AlumniGalleryController;
use App\Http\Controllers\AlumniVideoController;
use App\Http\Controllers\AlumniContactController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AlumniDaftaralumniController;
use App\Http\Controllers\AlumniFormulirController;
use App\Http\Controllers\AlumniFormulirPerusahaanController;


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
    Route::get('/devmode', [WelcomeController::class , 'devmode']);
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

Route::middleware(['CheckUserSession'])->prefix('c_mastermodul')->group(function () {
    Route::get('/', [MasterModulController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [MasterModulController::class, 'search']);
    Route::get('add', [MasterModulController::class, 'add']);
    Route::get('view/{id}', [MasterModulController::class, 'view']);
    Route::post('save/{save}', [MasterModulController::class, 'save']);
    Route::post('delete', [MasterModulController::class, 'delete']);
    Route::get('pdf', [MasterModulController::class, 'pdf']);
    Route::get('excel', [MasterModulController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('mastermodul')->group(function () {
    Route::get('/', [MasterModulController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [MasterModulController::class, 'search']);
    Route::get('add', [MasterModulController::class, 'add']);
    Route::get('view/{id}', [MasterModulController::class, 'view']);
    Route::post('save/{save}', [MasterModulController::class, 'save']);
    Route::post('delete', [MasterModulController::class, 'delete']);
    Route::get('pdf', [MasterModulController::class, 'pdf']);
    Route::get('excel', [MasterModulController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_modulgrup')->group(function () {
    Route::get('/', [ModulGrupController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ModulGrupController::class, 'search']);
    Route::get('add', [ModulGrupController::class, 'add']);
    Route::get('view/{id}', [ModulGrupController::class, 'view']);
    Route::post('save/{save}', [ModulGrupController::class, 'save']);
    Route::post('delete', [ModulGrupController::class, 'delete']);
    Route::get('pdf', [ModulGrupController::class, 'pdf']);
    Route::get('excel', [ModulGrupController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('modulgrup')->group(function () {
    Route::get('/', [ModulGrupController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ModulGrupController::class, 'search']);
    Route::get('add', [ModulGrupController::class, 'add']);
    Route::get('view/{id}', [ModulGrupController::class, 'view']);
    Route::post('save/{save}', [ModulGrupController::class, 'save']);
    Route::post('delete', [ModulGrupController::class, 'delete']);
    Route::get('pdf', [ModulGrupController::class, 'pdf']);
    Route::get('excel', [ModulGrupController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_modul')->group(function () {
    Route::get('/', [ModulController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ModulController::class, 'search']);
    Route::get('add', [ModulController::class, 'add']);
    Route::get('view/{id}', [ModulController::class, 'view']);
    Route::post('save/{save}', [ModulController::class, 'save']);
    Route::post('delete', [ModulController::class, 'delete']);
    Route::get('pdf', [ModulController::class, 'pdf']);
    Route::get('excel', [ModulController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('modul')->group(function () {
    Route::get('/', [ModulController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ModulController::class, 'search']);
    Route::get('add', [ModulController::class, 'add']);
    Route::get('view/{id}', [ModulController::class, 'view']);
    Route::post('save/{save}', [ModulController::class, 'save']);
    Route::post('delete', [ModulController::class, 'delete']);
    Route::get('pdf', [ModulController::class, 'pdf']);
    Route::get('excel', [ModulController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_submodul')->group(function () {
    Route::get('/', [SubmodulController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SubmodulController::class, 'search']);
    Route::get('add', [SubmodulController::class, 'add']);
    Route::get('view/{id}', [SubmodulController::class, 'view']);
    Route::post('save/{save}', [SubmodulController::class, 'save']);
    Route::post('delete', [SubmodulController::class, 'delete']);
    Route::get('pdf', [SubmodulController::class, 'pdf']);
    Route::get('excel', [SubmodulController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('submodul')->group(function () {
    Route::get('/', [SubmodulController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SubmodulController::class, 'search']);
    Route::get('add', [SubmodulController::class, 'add']);
    Route::get('view/{id}', [SubmodulController::class, 'view']);
    Route::post('save/{save}', [SubmodulController::class, 'save']);
    Route::post('delete', [SubmodulController::class, 'delete']);
    Route::get('pdf', [SubmodulController::class, 'pdf']);
    Route::get('excel', [SubmodulController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_agama')->group(function () {
    Route::get('/', [AgamaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [AgamaController::class, 'search']);
    Route::get('add', [AgamaController::class, 'add']);
    Route::get('view/{id}', [AgamaController::class, 'view']);
    Route::post('save/{save}', [AgamaController::class, 'save']);
    Route::post('delete', [AgamaController::class, 'delete']);
    Route::get('pdf', [AgamaController::class, 'pdf']);
    Route::get('excel', [AgamaController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('agama')->group(function () {
    Route::get('/', [AgamaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [AgamaController::class, 'search']);
    Route::get('add', [AgamaController::class, 'add']);
    Route::get('view/{id}', [AgamaController::class, 'view']);
    Route::post('save/{save}', [AgamaController::class, 'save']);
    Route::post('delete', [AgamaController::class, 'delete']);
    Route::get('pdf', [AgamaController::class, 'pdf']);
    Route::get('excel', [AgamaController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_jenissekolah')->group(function () {
    Route::get('/', [JenisSekolahController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JenisSekolahController::class, 'search']);
    Route::get('add', [JenisSekolahController::class, 'add']);
    Route::get('view/{id}', [JenisSekolahController::class, 'view']);
    Route::post('save/{save}', [JenisSekolahController::class, 'save']);
    Route::post('delete', [JenisSekolahController::class, 'delete']);
    Route::get('pdf', [JenisSekolahController::class, 'pdf']);
    Route::get('excel', [JenisSekolahController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('jenissekolah')->group(function () {
    Route::get('/', [JenisSekolahController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JenisSekolahController::class, 'search']);
    Route::get('add', [JenisSekolahController::class, 'add']);
    Route::get('view/{id}', [JenisSekolahController::class, 'view']);
    Route::post('save/{save}', [JenisSekolahController::class, 'save']);
    Route::post('delete', [JenisSekolahController::class, 'delete']);
    Route::get('pdf', [JenisSekolahController::class, 'pdf']);
    Route::get('excel', [JenisSekolahController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_jurusansekolah')->group(function () {
    Route::get('/', [JurusanSekolahController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JurusanSekolahController::class, 'search']);
    Route::get('add', [JurusanSekolahController::class, 'add']);
    Route::get('view/{id}', [JurusanSekolahController::class, 'view']);
    Route::post('save/{save}', [JurusanSekolahController::class, 'save']);
    Route::post('delete', [JurusanSekolahController::class, 'delete']);
    Route::get('pdf', [JurusanSekolahController::class, 'pdf']);
    Route::get('excel', [JurusanSekolahController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('jurusansekolah')->group(function () {
    Route::get('/', [JurusanSekolahController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JurusanSekolahController::class, 'search']);
    Route::get('add', [JurusanSekolahController::class, 'add']);
    Route::get('view/{id}', [JurusanSekolahController::class, 'view']);
    Route::post('save/{save}', [JurusanSekolahController::class, 'save']);
    Route::post('delete', [JurusanSekolahController::class, 'delete']);
    Route::get('pdf', [JurusanSekolahController::class, 'pdf']);
    Route::get('excel', [JurusanSekolahController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_pekerjaan')->group(function () {
    Route::get('/', [PekerjaanController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PekerjaanController::class, 'search']);
    Route::get('add', [PekerjaanController::class, 'add']);
    Route::get('view/{id}', [PekerjaanController::class, 'view']);
    Route::post('save/{save}', [PekerjaanController::class, 'save']);
    Route::post('delete', [PekerjaanController::class, 'delete']);
    Route::get('pdf', [PekerjaanController::class, 'pdf']);
    Route::get('excel', [PekerjaanController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('pekerjaan')->group(function () {
    Route::get('/', [PekerjaanController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PekerjaanController::class, 'search']);
    Route::get('add', [PekerjaanController::class, 'add']);
    Route::get('view/{id}', [PekerjaanController::class, 'view']);
    Route::post('save/{save}', [PekerjaanController::class, 'save']);
    Route::post('delete', [PekerjaanController::class, 'delete']);
    Route::get('pdf', [PekerjaanController::class, 'pdf']);
    Route::get('excel', [PekerjaanController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_penghasilan')->group(function () {
    Route::get('/', [PenghasilanController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PenghasilanController::class, 'search']);
    Route::get('add', [PenghasilanController::class, 'add']);
    Route::get('view/{id}', [PenghasilanController::class, 'view']);
    Route::post('save/{save}', [PenghasilanController::class, 'save']);
    Route::post('delete', [PenghasilanController::class, 'delete']);
    Route::get('pdf', [PenghasilanController::class, 'pdf']);
    Route::get('excel', [PenghasilanController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('penghasilan')->group(function () {
    Route::get('/', [PenghasilanController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PenghasilanController::class, 'search']);
    Route::get('add', [PenghasilanController::class, 'add']);
    Route::get('view/{id}', [PenghasilanController::class, 'view']);
    Route::post('save/{save}', [PenghasilanController::class, 'save']);
    Route::post('delete', [PenghasilanController::class, 'delete']);
    Route::get('pdf', [PenghasilanController::class, 'pdf']);
    Route::get('excel', [PenghasilanController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_statusmahasiswa')->group(function () {
    Route::get('/', [StatusMahasiswaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [StatusMahasiswaController::class, 'search']);
    Route::get('add', [StatusMahasiswaController::class, 'add']);
    Route::get('view/{id}', [StatusMahasiswaController::class, 'view']);
    Route::post('save/{save}', [StatusMahasiswaController::class, 'save']);
    Route::post('delete', [StatusMahasiswaController::class, 'delete']);
    Route::get('pdf', [StatusMahasiswaController::class, 'pdf']);
    Route::get('excel', [StatusMahasiswaController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('statusmahasiswa')->group(function () {
    Route::get('/', [StatusMahasiswaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [StatusMahasiswaController::class, 'search']);
    Route::get('add', [StatusMahasiswaController::class, 'add']);
    Route::get('view/{id}', [StatusMahasiswaController::class, 'view']);
    Route::post('save/{save}', [StatusMahasiswaController::class, 'save']);
    Route::post('delete', [StatusMahasiswaController::class, 'delete']);
    Route::get('pdf', [StatusMahasiswaController::class, 'pdf']);
    Route::get('excel', [StatusMahasiswaController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_jenis_pendaftaran')->group(function () {
    Route::get('/', [JenisPendaftaranController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JenisPendaftaranController::class, 'search']);
    Route::get('add', [JenisPendaftaranController::class, 'add']);
    Route::get('view/{id}', [JenisPendaftaranController::class, 'view']);
    Route::post('save/{save}', [JenisPendaftaranController::class, 'save']);
    Route::post('changestatus', [JenisPendaftaranController::class, 'changestatus']);
    Route::post('delete', [JenisPendaftaranController::class, 'delete']);
    Route::get('pdf', [JenisPendaftaranController::class, 'pdf']);
    Route::get('excel', [JenisPendaftaranController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('jenis_pendaftaran')->group(function () {
    Route::get('/', [JenisPendaftaranController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JenisPendaftaranController::class, 'search']);
    Route::get('add', [JenisPendaftaranController::class, 'add']);
    Route::get('view/{id}', [JenisPendaftaranController::class, 'view']);
    Route::post('save/{save}', [JenisPendaftaranController::class, 'save']);
    Route::post('changestatus', [JenisPendaftaranController::class, 'changestatus']);
    Route::post('delete', [JenisPendaftaranController::class, 'delete']);
    Route::get('pdf', [JenisPendaftaranController::class, 'pdf']);
    Route::get('excel', [JenisPendaftaranController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_program')->group(function () {
    Route::get('/', [ProgramController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ProgramController::class, 'search']);
    Route::get('add', [ProgramController::class, 'add']);
    Route::get('view/{id}', [ProgramController::class, 'view']);
    Route::post('save/{save}', [ProgramController::class, 'save']);
    Route::post('delete', [ProgramController::class, 'delete']);
    Route::get('pdf', [ProgramController::class, 'pdf']);
    Route::get('excel', [ProgramController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('program')->group(function () {
    Route::get('/', [ProgramController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [ProgramController::class, 'search']);
    Route::get('add', [ProgramController::class, 'add']);
    Route::get('view/{id}', [ProgramController::class, 'view']);
    Route::post('save/{save}', [ProgramController::class, 'save']);
    Route::post('delete', [ProgramController::class, 'delete']);
    Route::get('pdf', [ProgramController::class, 'pdf']);
    Route::get('excel', [ProgramController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_jenjang')->group(function () {
    Route::get('/', [JenjangController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JenjangController::class, 'search']);
    Route::get('add', [JenjangController::class, 'add']);
    Route::get('view/{id}', [JenjangController::class, 'view']);
    Route::post('save/{save}', [JenjangController::class, 'save']);
    Route::post('delete', [JenjangController::class, 'delete']);
    Route::get('pdf', [JenjangController::class, 'pdf']);
    Route::get('excel', [JenjangController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('jenjang')->group(function () {
    Route::get('/', [JenjangController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [JenjangController::class, 'search']);
    Route::get('add', [JenjangController::class, 'add']);
    Route::get('view/{id}', [JenjangController::class, 'view']);
    Route::post('save/{save}', [JenjangController::class, 'save']);
    Route::post('delete', [JenjangController::class, 'delete']);
    Route::get('pdf', [JenjangController::class, 'pdf']);
    Route::get('excel', [JenjangController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_fakultas')->group(function () {
    Route::get('/', [FakultasController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [FakultasController::class, 'search']);
    Route::get('add', [FakultasController::class, 'add']);
    Route::get('view/{id}', [FakultasController::class, 'view']);
    Route::post('save/{save}', [FakultasController::class, 'save']);
    Route::post('delete', [FakultasController::class, 'delete']);
    Route::get('pdf', [FakultasController::class, 'pdf']);
    Route::get('excel', [FakultasController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('fakultas')->group(function () {
    Route::get('/', [FakultasController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [FakultasController::class, 'search']);
    Route::get('add', [FakultasController::class, 'add']);
    Route::get('view/{id}', [FakultasController::class, 'view']);
    Route::post('save/{save}', [FakultasController::class, 'save']);
    Route::post('delete', [FakultasController::class, 'delete']);
    Route::get('pdf', [FakultasController::class, 'pdf']);
    Route::get('excel', [FakultasController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_programstudi')->group(function () {
    Route::match(['get', 'post'], 'search/{offset?}', [ProgramStudiController::class, 'search']);
    Route::get('add/{fakid?}', [ProgramStudiController::class, 'add'])->whereNumber('fakid');
    Route::get('view/{id}', [ProgramStudiController::class, 'view']);
    Route::post('save/{save}', [ProgramStudiController::class, 'save']);
    Route::post('delete', [ProgramStudiController::class, 'delete']);
    Route::get('pdf', [ProgramStudiController::class, 'pdf']);
    Route::get('excel', [ProgramStudiController::class, 'excel']);
    Route::get('/{fakid?}', [ProgramStudiController::class, 'index'])->whereNumber('fakid');
});

Route::middleware(['CheckUserSession'])->prefix('programstudi')->group(function () {
    Route::match(['get', 'post'], 'search/{offset?}', [ProgramStudiController::class, 'search']);
    Route::get('add/{fakid?}', [ProgramStudiController::class, 'add'])->whereNumber('fakid');
    Route::get('view/{id}', [ProgramStudiController::class, 'view']);
    Route::post('save/{save}', [ProgramStudiController::class, 'save']);
    Route::post('delete', [ProgramStudiController::class, 'delete']);
    Route::get('pdf', [ProgramStudiController::class, 'pdf']);
    Route::get('excel', [ProgramStudiController::class, 'excel']);
    Route::get('/{fakid?}', [ProgramStudiController::class, 'index'])->whereNumber('fakid');
});

Route::middleware(['CheckUserSession'])->prefix('c_fakultas/program_studi')->group(function () {
    Route::match(['get', 'post'], 'search/{offset?}', [ProgramStudiController::class, 'search']);
    Route::get('add/{fakid?}', [ProgramStudiController::class, 'add'])->whereNumber('fakid');
    Route::get('view/{id}', [ProgramStudiController::class, 'view']);
    Route::post('save/{save}', [ProgramStudiController::class, 'save']);
    Route::post('delete', [ProgramStudiController::class, 'delete']);
    Route::get('pdf', [ProgramStudiController::class, 'pdf']);
    Route::get('excel', [ProgramStudiController::class, 'excel']);
    Route::get('/{fakid?}', [ProgramStudiController::class, 'index'])->whereNumber('fakid');
});

Route::middleware(['CheckUserSession'])->prefix('fakultas/program_studi')->group(function () {
    Route::match(['get', 'post'], 'search/{offset?}', [ProgramStudiController::class, 'search']);
    Route::get('add/{fakid?}', [ProgramStudiController::class, 'add'])->whereNumber('fakid');
    Route::get('view/{id}', [ProgramStudiController::class, 'view']);
    Route::post('save/{save}', [ProgramStudiController::class, 'save']);
    Route::post('delete', [ProgramStudiController::class, 'delete']);
    Route::get('pdf', [ProgramStudiController::class, 'pdf']);
    Route::get('excel', [ProgramStudiController::class, 'excel']);
    Route::get('/{fakid?}', [ProgramStudiController::class, 'index'])->whereNumber('fakid');
});

Route::middleware(['CheckUserSession'])->prefix('c_kampus')->group(function () {
    Route::get('/', [KampusController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [KampusController::class, 'search']);
    Route::get('add', [KampusController::class, 'add']);
    Route::get('view/{id}', [KampusController::class, 'view']);
    Route::post('save/{save}', [KampusController::class, 'save']);
    Route::post('delete', [KampusController::class, 'delete']);
    Route::get('pdf', [KampusController::class, 'pdf']);
    Route::get('excel', [KampusController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('kampus')->group(function () {
    Route::get('/', [KampusController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [KampusController::class, 'search']);
    Route::get('add', [KampusController::class, 'add']);
    Route::get('view/{id}', [KampusController::class, 'view']);
    Route::post('save/{save}', [KampusController::class, 'save']);
    Route::post('delete', [KampusController::class, 'delete']);
    Route::get('pdf', [KampusController::class, 'pdf']);
    Route::get('excel', [KampusController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('c_pengumuman')->group(function () {
    Route::get('/', [PengumumanController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PengumumanController::class, 'search']);
    Route::get('add', [PengumumanController::class, 'add']);
    Route::get('view/{id}', [PengumumanController::class, 'view']);
    Route::post('save/{save}', [PengumumanController::class, 'save']);
    Route::post('delete', [PengumumanController::class, 'delete']);
    Route::get('pdf', [PengumumanController::class, 'pdf']);
    Route::get('excel', [PengumumanController::class, 'excel']);
    Route::get('sendMessage/{userID}/{tipe}/{pesan}', [PengumumanController::class, 'sendMessage'])->where('pesan', '.*');
});

Route::middleware(['CheckUserSession'])->prefix('pengumuman')->group(function () {
    Route::get('/', [PengumumanController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PengumumanController::class, 'search']);
    Route::get('add', [PengumumanController::class, 'add']);
    Route::get('view/{id}', [PengumumanController::class, 'view']);
    Route::post('save/{save}', [PengumumanController::class, 'save']);
    Route::post('delete', [PengumumanController::class, 'delete']);
    Route::get('pdf', [PengumumanController::class, 'pdf']);
    Route::get('excel', [PengumumanController::class, 'excel']);
    Route::get('sendMessage/{userID}/{tipe}/{pesan}', [PengumumanController::class, 'sendMessage'])->where('pesan', '.*');
});

Route::middleware(['CheckUserSession'])->prefix('c_verifikasi_layak_wisuda')->group(function () {
    Route::get('/', [VerifikasiLayakWisudaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [VerifikasiLayakWisudaController::class, 'search']);
    Route::post('changeKurikulum', [VerifikasiLayakWisudaController::class, 'changeKurikulum']);
    Route::post('changeTahunMasuk', [VerifikasiLayakWisudaController::class, 'changeTahunMasuk']);
    Route::post('changeKelas', [VerifikasiLayakWisudaController::class, 'changeKelas']);
    Route::post('wisuda', [VerifikasiLayakWisudaController::class, 'wisuda']);
    Route::post('wisuda_all', [VerifikasiLayakWisudaController::class, 'wisudaAll']);
});

Route::middleware(['CheckUserSession'])->prefix('verifikasi_layak_wisuda')->group(function () {
    Route::get('/', [VerifikasiLayakWisudaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [VerifikasiLayakWisudaController::class, 'search']);
    Route::post('changeKurikulum', [VerifikasiLayakWisudaController::class, 'changeKurikulum']);
    Route::post('changeTahunMasuk', [VerifikasiLayakWisudaController::class, 'changeTahunMasuk']);
    Route::post('changeKelas', [VerifikasiLayakWisudaController::class, 'changeKelas']);
    Route::post('wisuda', [VerifikasiLayakWisudaController::class, 'wisuda']);
    Route::post('wisuda_all', [VerifikasiLayakWisudaController::class, 'wisudaAll']);
});

Route::middleware(['CheckUserSession'])->prefix('c_wisuda')->group(function () {
    Route::get('/', [WisudaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [WisudaController::class, 'search']);
    Route::get('add', [WisudaController::class, 'add']);
    Route::get('view/{id}', [WisudaController::class, 'view']);
    Route::post('save/{save}', [WisudaController::class, 'save']);
    Route::post('delete', [WisudaController::class, 'delete']);
    Route::post('bukatutup', [WisudaController::class, 'bukatutup']);
});

Route::middleware(['CheckUserSession'])->prefix('wisuda')->group(function () {
    Route::get('/', [WisudaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [WisudaController::class, 'search']);
    Route::get('add', [WisudaController::class, 'add']);
    Route::get('view/{id}', [WisudaController::class, 'view']);
    Route::post('save/{save}', [WisudaController::class, 'save']);
    Route::post('delete', [WisudaController::class, 'delete']);
    Route::post('bukatutup', [WisudaController::class, 'bukatutup']);
});

Route::middleware(['CheckUserSession'])->prefix('c_peserta_wisuda')->group(function () {
    Route::get('/', [PesertaWisudaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PesertaWisudaController::class, 'search']);
    Route::post('detailDaftar', [PesertaWisudaController::class, 'detailDaftar']);
    Route::post('editdaftar/{save?}', [PesertaWisudaController::class, 'editdaftar']);
    Route::post('buktiBayar', [PesertaWisudaController::class, 'buktiBayar']);
    Route::post('bayar', [PesertaWisudaController::class, 'bayar']);
    Route::post('bayar_all', [PesertaWisudaController::class, 'bayar_all']);
    Route::post('update_status', [PesertaWisudaController::class, 'update_status']);
    Route::post('load_form_peserta_wisuda', [PesertaWisudaController::class, 'load_form_peserta_wisuda']);
    Route::get('blanko', [PesertaWisudaController::class, 'blanko']);
    Route::get('cetakBuku', [PesertaWisudaController::class, 'cetakBuku']);
    Route::get('cetakDaftarHadir', [PesertaWisudaController::class, 'cetakDaftarHadir']);
    Route::get('downloaddatazip', [PesertaWisudaController::class, 'downloaddatazip']);
});

Route::middleware(['CheckUserSession'])->prefix('peserta_wisuda')->group(function () {
    Route::get('/', [PesertaWisudaController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [PesertaWisudaController::class, 'search']);
    Route::post('detailDaftar', [PesertaWisudaController::class, 'detailDaftar']);
    Route::post('editdaftar/{save?}', [PesertaWisudaController::class, 'editdaftar']);
    Route::post('buktiBayar', [PesertaWisudaController::class, 'buktiBayar']);
    Route::post('bayar', [PesertaWisudaController::class, 'bayar']);
    Route::post('bayar_all', [PesertaWisudaController::class, 'bayar_all']);
    Route::post('update_status', [PesertaWisudaController::class, 'update_status']);
    Route::post('load_form_peserta_wisuda', [PesertaWisudaController::class, 'load_form_peserta_wisuda']);
    Route::get('blanko', [PesertaWisudaController::class, 'blanko']);
    Route::get('cetakBuku', [PesertaWisudaController::class, 'cetakBuku']);
    Route::get('cetakDaftarHadir', [PesertaWisudaController::class, 'cetakDaftarHadir']);
    Route::get('downloaddatazip', [PesertaWisudaController::class, 'downloaddatazip']);
});

Route::middleware(['CheckUserSession'])->prefix('c_ijazah_mahasiswa')->group(function () {
    Route::get('/', 'App\Http\Controllers\IjazahMahasiswaController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\IjazahMahasiswaController@search');
    Route::get('cetakIjazah', 'App\Http\Controllers\IjazahMahasiswaController@cetakIjazah');
    Route::get('cetak_ijazah_all', 'App\Http\Controllers\IjazahMahasiswaController@cetakIjazahAll');
});

Route::middleware(['CheckUserSession'])->prefix('ijazah_mahasiswa')->group(function () {
    Route::get('/', 'App\Http\Controllers\IjazahMahasiswaController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\IjazahMahasiswaController@search');
    Route::get('cetakIjazah', 'App\Http\Controllers\IjazahMahasiswaController@cetakIjazah');
    Route::get('cetak_ijazah_all', 'App\Http\Controllers\IjazahMahasiswaController@cetakIjazahAll');
});

Route::middleware(['CheckUserSession'])->prefix('c_cek_ambil_krs_skripsi')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsSkripsiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsSkripsiController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsSkripsiController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsSkripsiController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsSkripsiController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsSkripsiController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsSkripsiController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsSkripsiController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('cek_ambil_krs_skripsi')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsSkripsiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsSkripsiController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsSkripsiController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsSkripsiController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsSkripsiController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsSkripsiController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsSkripsiController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsSkripsiController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('c_cek_ambil_krs_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsPklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsPklController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsPklController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsPklController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsPklController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsPklController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsPklController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsPklController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('cek_ambil_krs_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsPklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsPklController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsPklController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsPklController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsPklController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsPklController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsPklController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsPklController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('c_cek_ambil_krs_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsKknController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsKknController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsKknController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsKknController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsKknController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsKknController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsKknController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('cek_ambil_krs_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsKknController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsKknController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsKknController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsKknController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsKknController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsKknController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsKknController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('c_cek_ambil_krs_komprehensif')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('cek_ambil_krs_komprehensif')->group(function () {
    Route::get('/', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@search');
    Route::get('add', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@add');
    Route::get('view/{id}', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@view');
    Route::post('save/{save}', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@save');
    Route::post('delete', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@delete');
    Route::get('pdf', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@pdf');
    Route::get('excel', 'App\Http\Controllers\CekAmbilKrsKomprehensifController@excel');
});

Route::middleware(['CheckUserSession'])->prefix('c_setup_bimbingan_proposal')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetupBimbinganProposalController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetupBimbinganProposalController@search');
    Route::get('view/{prodiID}', 'App\Http\Controllers\SetupBimbinganProposalController@view');
    Route::post('save/{save}', 'App\Http\Controllers\SetupBimbinganProposalController@save');
});

Route::middleware(['CheckUserSession'])->prefix('setup_bimbingan_proposal')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetupBimbinganProposalController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetupBimbinganProposalController@search');
    Route::get('view/{prodiID}', 'App\Http\Controllers\SetupBimbinganProposalController@view');
    Route::post('save/{save}', 'App\Http\Controllers\SetupBimbinganProposalController@save');
});

Route::middleware(['CheckUserSession'])->prefix('c_setup_jumlah_penguji')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetupJumlahPengujiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetupJumlahPengujiController@search');
    Route::get('add', 'App\Http\Controllers\SetupJumlahPengujiController@add');
    Route::get('view/{id}', 'App\Http\Controllers\SetupJumlahPengujiController@view');
    Route::post('save/{save}', 'App\Http\Controllers\SetupJumlahPengujiController@save');
    Route::post('delete', 'App\Http\Controllers\SetupJumlahPengujiController@delete');
});

Route::middleware(['CheckUserSession'])->prefix('setup_jumlah_penguji')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetupJumlahPengujiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetupJumlahPengujiController@search');
    Route::get('add', 'App\Http\Controllers\SetupJumlahPengujiController@add');
    Route::get('view/{id}', 'App\Http\Controllers\SetupJumlahPengujiController@view');
    Route::post('save/{save}', 'App\Http\Controllers\SetupJumlahPengujiController@save');
    Route::post('delete', 'App\Http\Controllers\SetupJumlahPengujiController@delete');
});

Route::middleware(['CheckUserSession'])->prefix('c_setup_bimbingan_skripsi')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetupBimbinganSkripsiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetupBimbinganSkripsiController@search');
    Route::get('view/{prodiID}', 'App\Http\Controllers\SetupBimbinganSkripsiController@view');
    Route::post('save/{save}', 'App\Http\Controllers\SetupBimbinganSkripsiController@save');
});

Route::middleware(['CheckUserSession'])->prefix('setup_bimbingan_skripsi')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetupBimbinganSkripsiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetupBimbinganSkripsiController@search');
    Route::get('view/{prodiID}', 'App\Http\Controllers\SetupBimbinganSkripsiController@view');
    Route::post('save/{save}', 'App\Http\Controllers\SetupBimbinganSkripsiController@save');
});

Route::middleware(['CheckUserSession'])->prefix('c_periode_sidang')->group(function () {
    Route::get('/', 'App\Http\Controllers\PeriodeSidangController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\PeriodeSidangController@search');
    Route::get('add', 'App\Http\Controllers\PeriodeSidangController@add');
    Route::get('view/{id}', 'App\Http\Controllers\PeriodeSidangController@view');
    Route::post('save/{save}', 'App\Http\Controllers\PeriodeSidangController@save');
    Route::post('delete', 'App\Http\Controllers\PeriodeSidangController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\PeriodeSidangController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('periode_sidang')->group(function () {
    Route::get('/', 'App\Http\Controllers\PeriodeSidangController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\PeriodeSidangController@search');
    Route::get('add', 'App\Http\Controllers\PeriodeSidangController@add');
    Route::get('view/{id}', 'App\Http\Controllers\PeriodeSidangController@view');
    Route::post('save/{save}', 'App\Http\Controllers\PeriodeSidangController@save');
    Route::post('delete', 'App\Http\Controllers\PeriodeSidangController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\PeriodeSidangController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('c_periode_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\PeriodePklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\PeriodePklController@search');
    Route::get('add', 'App\Http\Controllers\PeriodePklController@add');
    Route::get('view/{id}', 'App\Http\Controllers\PeriodePklController@view');
    Route::post('save/{save}', 'App\Http\Controllers\PeriodePklController@save');
    Route::post('delete', 'App\Http\Controllers\PeriodePklController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\PeriodePklController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('periode_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\PeriodePklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\PeriodePklController@search');
    Route::get('add', 'App\Http\Controllers\PeriodePklController@add');
    Route::get('view/{id}', 'App\Http\Controllers\PeriodePklController@view');
    Route::post('save/{save}', 'App\Http\Controllers\PeriodePklController@save');
    Route::post('delete', 'App\Http\Controllers\PeriodePklController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\PeriodePklController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('c_periode_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\PeriodeKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\PeriodeKknController@search');
    Route::get('add', 'App\Http\Controllers\PeriodeKknController@add');
    Route::get('view/{id}', 'App\Http\Controllers\PeriodeKknController@view');
    Route::post('save/{save}', 'App\Http\Controllers\PeriodeKknController@save');
    Route::post('delete', 'App\Http\Controllers\PeriodeKknController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\PeriodeKknController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('periode_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\PeriodeKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\PeriodeKknController@search');
    Route::get('add', 'App\Http\Controllers\PeriodeKknController@add');
    Route::get('view/{id}', 'App\Http\Controllers\PeriodeKknController@view');
    Route::post('save/{save}', 'App\Http\Controllers\PeriodeKknController@save');
    Route::post('delete', 'App\Http\Controllers\PeriodeKknController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\PeriodeKknController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('c_upload_template_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\UploadTemplatePklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\UploadTemplatePklController@search');
    Route::get('add', 'App\Http\Controllers\UploadTemplatePklController@add');
    Route::get('view/{id}', 'App\Http\Controllers\UploadTemplatePklController@view');
    Route::post('save/{save}', 'App\Http\Controllers\UploadTemplatePklController@save');
    Route::post('delete', 'App\Http\Controllers\UploadTemplatePklController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\UploadTemplatePklController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('upload_template_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\UploadTemplatePklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\UploadTemplatePklController@search');
    Route::get('add', 'App\Http\Controllers\UploadTemplatePklController@add');
    Route::get('view/{id}', 'App\Http\Controllers\UploadTemplatePklController@view');
    Route::post('save/{save}', 'App\Http\Controllers\UploadTemplatePklController@save');
    Route::post('delete', 'App\Http\Controllers\UploadTemplatePklController@delete');
    Route::post('bukatutup', 'App\Http\Controllers\UploadTemplatePklController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('c_tempat_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\TempatKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\TempatKknController@search');
    Route::get('add', 'App\Http\Controllers\TempatKknController@add');
    Route::get('view/{id}', 'App\Http\Controllers\TempatKknController@view');
    Route::post('save/{save}', 'App\Http\Controllers\TempatKknController@save');
    Route::post('delete', 'App\Http\Controllers\TempatKknController@delete');
    Route::get('pdf', 'App\Http\Controllers\TempatKknController@pdf');
    Route::get('excel', 'App\Http\Controllers\TempatKknController@excel');
    Route::post('bukatutup', 'App\Http\Controllers\TempatKknController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('tempat_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\TempatKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\TempatKknController@search');
    Route::get('add', 'App\Http\Controllers\TempatKknController@add');
    Route::get('view/{id}', 'App\Http\Controllers\TempatKknController@view');
    Route::post('save/{save}', 'App\Http\Controllers\TempatKknController@save');
    Route::post('delete', 'App\Http\Controllers\TempatKknController@delete');
    Route::get('pdf', 'App\Http\Controllers\TempatKknController@pdf');
    Route::get('excel', 'App\Http\Controllers\TempatKknController@excel');
    Route::post('bukatutup', 'App\Http\Controllers\TempatKknController@bukatutup');
});

Route::middleware(['CheckUserSession'])->prefix('c_list_pendaftaran_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListPendaftaranKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListPendaftaranKknController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListPendaftaranKknController@getPeriode');
    Route::post('detailKknMhsw', 'App\Http\Controllers\ListPendaftaranKknController@detailKknMhsw');
    Route::post('approve', 'App\Http\Controllers\ListPendaftaranKknController@approve');
    Route::get('excel', 'App\Http\Controllers\ListPendaftaranKknController@excel');
    Route::post('delete', 'App\Http\Controllers\ListPendaftaranKknController@delete');
});

Route::middleware(['CheckUserSession'])->prefix('list_pendaftaran_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListPendaftaranKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListPendaftaranKknController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListPendaftaranKknController@getPeriode');
    Route::post('detailKknMhsw', 'App\Http\Controllers\ListPendaftaranKknController@detailKknMhsw');
    Route::post('approve', 'App\Http\Controllers\ListPendaftaranKknController@approve');
    Route::get('excel', 'App\Http\Controllers\ListPendaftaranKknController@excel');
    Route::post('delete', 'App\Http\Controllers\ListPendaftaranKknController@delete');
});

Route::middleware(['CheckUserSession'])->prefix('c_list_pendaftaran_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListPendaftaranPklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListPendaftaranPklController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListPendaftaranPklController@getPeriode');
    Route::post('detailPklMhsw', 'App\Http\Controllers\ListPendaftaranPklController@detailPklMhsw');
    Route::post('pembimbingpkl', 'App\Http\Controllers\ListPendaftaranPklController@pembimbingpkl');
    Route::post('uploadfilesurat', 'App\Http\Controllers\ListPendaftaranPklController@uploadfilesurat');
    Route::post('save_pemb', 'App\Http\Controllers\ListPendaftaranPklController@save_pemb');
    Route::post('run_upload_file_surat', 'App\Http\Controllers\ListPendaftaranPklController@run_upload_file_surat');
    Route::post('approve', 'App\Http\Controllers\ListPendaftaranPklController@approve');
    Route::get('excel', 'App\Http\Controllers\ListPendaftaranPklController@excel');
    Route::post('delete', 'App\Http\Controllers\ListPendaftaranPklController@delete');
});

Route::middleware(['CheckUserSession'])->prefix('list_pendaftaran_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListPendaftaranPklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListPendaftaranPklController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListPendaftaranPklController@getPeriode');
    Route::post('detailPklMhsw', 'App\Http\Controllers\ListPendaftaranPklController@detailPklMhsw');
    Route::post('pembimbingpkl', 'App\Http\Controllers\ListPendaftaranPklController@pembimbingpkl');
    Route::post('uploadfilesurat', 'App\Http\Controllers\ListPendaftaranPklController@uploadfilesurat');
    Route::post('save_pemb', 'App\Http\Controllers\ListPendaftaranPklController@save_pemb');
    Route::post('run_upload_file_surat', 'App\Http\Controllers\ListPendaftaranPklController@run_upload_file_surat');
    Route::post('approve', 'App\Http\Controllers\ListPendaftaranPklController@approve');
    Route::get('excel', 'App\Http\Controllers\ListPendaftaranPklController@excel');
    Route::post('delete', 'App\Http\Controllers\ListPendaftaranPklController@delete');
});

Route::middleware(['CheckUserSession'])->prefix('c_list_nilai_mahasiswa_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListNilaiMahasiswaPklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListNilaiMahasiswaPklController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListNilaiMahasiswaPklController@getPeriode');
    Route::get('excel', 'App\Http\Controllers\ListNilaiMahasiswaPklController@excel');
    Route::post('publish_ke_mahasiswa', 'App\Http\Controllers\ListNilaiMahasiswaPklController@publish_ke_mahasiswa');
});

Route::middleware(['CheckUserSession'])->prefix('list_nilai_mahasiswa_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListNilaiMahasiswaPklController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListNilaiMahasiswaPklController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListNilaiMahasiswaPklController@getPeriode');
    Route::get('excel', 'App\Http\Controllers\ListNilaiMahasiswaPklController@excel');
    Route::post('publish_ke_mahasiswa', 'App\Http\Controllers\ListNilaiMahasiswaPklController@publish_ke_mahasiswa');
});

Route::middleware(['CheckUserSession'])->prefix('c_list_nilai_mahasiswa_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListNilaiMahasiswaKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListNilaiMahasiswaKknController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListNilaiMahasiswaKknController@getPeriode');
    Route::get('excel', 'App\Http\Controllers\ListNilaiMahasiswaKknController@excel');
    Route::post('publish_ke_mahasiswa', 'App\Http\Controllers\ListNilaiMahasiswaKknController@publish_ke_mahasiswa');
});

Route::middleware(['CheckUserSession'])->prefix('list_nilai_mahasiswa_kkn')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListNilaiMahasiswaKknController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListNilaiMahasiswaKknController@search');
    Route::post('getPeriode', 'App\Http\Controllers\ListNilaiMahasiswaKknController@getPeriode');
    Route::get('excel', 'App\Http\Controllers\ListNilaiMahasiswaKknController@excel');
    Route::post('publish_ke_mahasiswa', 'App\Http\Controllers\ListNilaiMahasiswaKknController@publish_ke_mahasiswa');
});

Route::middleware(['CheckUserSession'])->prefix('c_list_mahasiswa_skripsi')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListMahasiswaSkripsiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListMahasiswaSkripsiController@search');
    Route::post('edit_pembimbing_skripsi', 'App\Http\Controllers\ListMahasiswaSkripsiController@edit_pembimbing_skripsi');
    Route::post('edit_pembimbing_proposal', 'App\Http\Controllers\ListMahasiswaSkripsiController@edit_pembimbing_proposal');
    Route::post('edit_dosen_kbk', 'App\Http\Controllers\ListMahasiswaSkripsiController@edit_dosen_kbk');
    Route::get('excel', 'App\Http\Controllers\ListMahasiswaSkripsiController@excel');
    Route::get('pdf', 'App\Http\Controllers\ListMahasiswaSkripsiController@pdf');
    Route::get('detail_judul/{SkripsiID?}', 'App\Http\Controllers\ListMahasiswaSkripsiController@detail_judul');
    Route::get('detail_judul_alt/{SkripsiID?}', 'App\Http\Controllers\ListMahasiswaSkripsiController@detail_judul_alt');
    Route::get('pdf_sk', 'App\Http\Controllers\ListMahasiswaSkripsiController@pdf_sk');
    Route::post('ubah_data', 'App\Http\Controllers\ListMahasiswaSkripsiController@ubah_data');
    Route::post('save_ubah_jadwal', 'App\Http\Controllers\ListMahasiswaSkripsiController@save_ubah_jadwal');
    Route::post('get_pengajuan', 'App\Http\Controllers\ListMahasiswaSkripsiController@get_pengajuan');
    Route::get('get_pembimbing', 'App\Http\Controllers\ListMahasiswaSkripsiController@get_pembimbing');
    Route::post('save_pembimbing', 'App\Http\Controllers\ListMahasiswaSkripsiController@save_pembimbing');
});

Route::middleware(['CheckUserSession'])->prefix('list_mahasiswa_skripsi')->group(function () {
    Route::get('/', 'App\Http\Controllers\ListMahasiswaSkripsiController@index');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\ListMahasiswaSkripsiController@search');
    Route::post('edit_pembimbing_skripsi', 'App\Http\Controllers\ListMahasiswaSkripsiController@edit_pembimbing_skripsi');
    Route::post('edit_pembimbing_proposal', 'App\Http\Controllers\ListMahasiswaSkripsiController@edit_pembimbing_proposal');
    Route::post('edit_dosen_kbk', 'App\Http\Controllers\ListMahasiswaSkripsiController@edit_dosen_kbk');
    Route::get('excel', 'App\Http\Controllers\ListMahasiswaSkripsiController@excel');
    Route::get('pdf', 'App\Http\Controllers\ListMahasiswaSkripsiController@pdf');
    Route::get('detail_judul/{SkripsiID?}', 'App\Http\Controllers\ListMahasiswaSkripsiController@detail_judul');
    Route::get('detail_judul_alt/{SkripsiID?}', 'App\Http\Controllers\ListMahasiswaSkripsiController@detail_judul_alt');
    Route::get('pdf_sk', 'App\Http\Controllers\ListMahasiswaSkripsiController@pdf_sk');
    Route::post('ubah_data', 'App\Http\Controllers\ListMahasiswaSkripsiController@ubah_data');
    Route::post('save_ubah_jadwal', 'App\Http\Controllers\ListMahasiswaSkripsiController@save_ubah_jadwal');
    Route::post('get_pengajuan', 'App\Http\Controllers\ListMahasiswaSkripsiController@get_pengajuan');
    Route::get('get_pembimbing', 'App\Http\Controllers\ListMahasiswaSkripsiController@get_pembimbing');
    Route::post('save_pembimbing', 'App\Http\Controllers\ListMahasiswaSkripsiController@save_pembimbing');
});

Route::middleware(['CheckUserSession'])->prefix('set_pembimbing_pkl')->group(function () {
    Route::get('/', 'App\Http\Controllers\SetPembimbingPklController@index');
    Route::post('getPeriode', 'App\Http\Controllers\SetPembimbingPklController@getPeriode');
    Route::match(['get', 'post'], 'search/{offset?}', 'App\Http\Controllers\SetPembimbingPklController@search');
    Route::get('add_student/{pemid?}/{PeriodePKLID?}', 'App\Http\Controllers\SetPembimbingPklController@add_student');
    Route::get('statusbimbingan/{dos?}/{PeriodePKLID?}', 'App\Http\Controllers\SetPembimbingPklController@statusbimbingan');
    Route::post('search_statusbimbingan', 'App\Http\Controllers\SetPembimbingPklController@search_statusbimbingan');
    Route::match(['get', 'post'], 'paging/{offset?}', 'App\Http\Controllers\SetPembimbingPklController@paging');
    Route::match(['get', 'post'], 'paging2/{offset?}', 'App\Http\Controllers\SetPembimbingPklController@paging2');
    Route::post('save/{PembimbingPKL?}/{PeriodePKLID?}', 'App\Http\Controllers\SetPembimbingPklController@save');
    Route::post('delete/{PembimbingPKL?}/{PeriodePKLID?}', 'App\Http\Controllers\SetPembimbingPklController@delete');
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
    Route::get('json_mahasiswa/{type}', [MahasiswaController::class , 'json_mahasiswa']);
});

Route::middleware(['CheckUserSession'])->prefix('mahasiswa')->group(function () {
    Route::get('json_mahasiswa/{type}', [MahasiswaController::class , 'json_mahasiswa']);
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
    Route::get('/', [KelasController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [KelasController::class, 'search']);
    Route::get('add', [KelasController::class, 'add']);
    Route::get('view/{id}', [KelasController::class, 'view']);
    Route::post('save/{save}', [KelasController::class, 'save']);
    Route::post('delete', [KelasController::class, 'delete']);
    Route::get('pdf', [KelasController::class, 'pdf']);
    Route::get('excel', [KelasController::class, 'excel']);
    Route::get('excel_', [KelasController::class, 'excel_']);
    Route::post('changekelas', [KelasController::class, 'changekelas']);
});

Route::middleware(['CheckUserSession'])->prefix('kelas')->group(function () {
    Route::get('/', [KelasController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [KelasController::class, 'search']);
    Route::get('add', [KelasController::class, 'add']);
    Route::get('view/{id}', [KelasController::class, 'view']);
    Route::post('save/{save}', [KelasController::class, 'save']);
    Route::post('delete', [KelasController::class, 'delete']);
    Route::get('pdf', [KelasController::class, 'pdf']);
    Route::get('excel', [KelasController::class, 'excel']);
    Route::get('excel_', [KelasController::class, 'excel_']);
    Route::post('changekelas', [KelasController::class, 'changekelas']);
});

Route::middleware(['CheckUserSession'])->prefix('c_student_record')->group(function () {
    Route::get('/', [StudentRecordController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [StudentRecordController::class, 'search']);
    Route::get('disetujui/{mhswID}/{approval}', [StudentRecordController::class, 'disetujui']);
    Route::post('s_disetujui', [StudentRecordController::class, 's_disetujui']);
    Route::get('pelanggaran/{MhswID}', [StudentRecordController::class, 'pelanggaran']);
    Route::post('s_pelanggaran', [StudentRecordController::class, 's_pelanggaran']);
    Route::get('hasilstudi/{IDMhsw}', [StudentRecordController::class, 'hasilstudi']);
    Route::get('transkrip/{MhswID}', [StudentRecordController::class, 'transkrip']);
    Route::post('s_hasilstudi', [StudentRecordController::class, 's_hasilstudi']);
    Route::get('kehadiran/{MhswID}', [StudentRecordController::class, 'kehadiran']);
    Route::post('s_kehadiran', [StudentRecordController::class, 's_kehadiran']);
    Route::get('detail_kehadiran/{MhswID}/{JadwalID}', [StudentRecordController::class, 'detail_kehadiran']);
    Route::get('ipk/{mhswID}', [StudentRecordController::class, 'ipk']);
    Route::get('pembayaran/{MhswID}', [StudentRecordController::class, 'pembayaran']);
    Route::get('assesment/{MhswID}', [StudentRecordController::class, 'assesment']);
    Route::post('s_assesment', [StudentRecordController::class, 's_assesment']);
    Route::get('rekap_kehadiran/{MhswID}', [StudentRecordController::class, 'rekap_kehadiran']);
    Route::post('s_rekap_kehadiran', [StudentRecordController::class, 's_rekap_kehadiran']);
    Route::get('tagihan/{MhswID}', [StudentRecordController::class, 'tagihan']);
    Route::post('s_tagihan', [StudentRecordController::class, 's_tagihan']);
    Route::get('kwitansi', [StudentRecordController::class, 'kwitansi']);
    Route::post('kirim_sp', [StudentRecordController::class, 'kirim_sp']);
    Route::get('RiwayatSP/{MhswID}', [StudentRecordController::class, 'RiwayatSP']);
    Route::post('riwayat_sp', [StudentRecordController::class, 'riwayat_sp']);
    Route::get('cetakSP/{MhswID}/{ID}', [StudentRecordController::class, 'cetakSP']);
    Route::post('list_diskon', [StudentRecordController::class, 'list_diskon']);
    Route::get('pdf', [StudentRecordController::class, 'pdf']);
    Route::get('excel_', [StudentRecordController::class, 'excel_']);
    Route::get('excel', [StudentRecordController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('student_record')->group(function () {
    Route::get('/', [StudentRecordController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [StudentRecordController::class, 'search']);
    Route::get('disetujui/{mhswID}/{approval}', [StudentRecordController::class, 'disetujui']);
    Route::post('s_disetujui', [StudentRecordController::class, 's_disetujui']);
    Route::get('pelanggaran/{MhswID}', [StudentRecordController::class, 'pelanggaran']);
    Route::post('s_pelanggaran', [StudentRecordController::class, 's_pelanggaran']);
    Route::get('hasilstudi/{IDMhsw}', [StudentRecordController::class, 'hasilstudi']);
    Route::get('transkrip/{MhswID}', [StudentRecordController::class, 'transkrip']);
    Route::post('s_hasilstudi', [StudentRecordController::class, 's_hasilstudi']);
    Route::get('kehadiran/{MhswID}', [StudentRecordController::class, 'kehadiran']);
    Route::post('s_kehadiran', [StudentRecordController::class, 's_kehadiran']);
    Route::get('detail_kehadiran/{MhswID}/{JadwalID}', [StudentRecordController::class, 'detail_kehadiran']);
    Route::get('ipk/{mhswID}', [StudentRecordController::class, 'ipk']);
    Route::get('pembayaran/{MhswID}', [StudentRecordController::class, 'pembayaran']);
    Route::get('assesment/{MhswID}', [StudentRecordController::class, 'assesment']);
    Route::post('s_assesment', [StudentRecordController::class, 's_assesment']);
    Route::get('rekap_kehadiran/{MhswID}', [StudentRecordController::class, 'rekap_kehadiran']);
    Route::post('s_rekap_kehadiran', [StudentRecordController::class, 's_rekap_kehadiran']);
    Route::get('tagihan/{MhswID}', [StudentRecordController::class, 'tagihan']);
    Route::post('s_tagihan', [StudentRecordController::class, 's_tagihan']);
    Route::get('kwitansi', [StudentRecordController::class, 'kwitansi']);
    Route::post('kirim_sp', [StudentRecordController::class, 'kirim_sp']);
    Route::get('RiwayatSP/{MhswID}', [StudentRecordController::class, 'RiwayatSP']);
    Route::post('riwayat_sp', [StudentRecordController::class, 'riwayat_sp']);
    Route::get('cetakSP/{MhswID}/{ID}', [StudentRecordController::class, 'cetakSP']);
    Route::post('list_diskon', [StudentRecordController::class, 'list_diskon']);
    Route::get('pdf', [StudentRecordController::class, 'pdf']);
    Route::get('excel_', [StudentRecordController::class, 'excel_']);
    Route::get('excel', [StudentRecordController::class, 'excel']);
});

Route::middleware(['CheckUserSession'])->prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [UserController::class, 'search']);
    Route::post('changeid', [UserController::class, 'changeid']);
    Route::get('add', [UserController::class, 'add']);
    Route::get('view/{id}', [UserController::class, 'view']);
    Route::post('save/{save}', [UserController::class, 'save']);
    Route::post('delete', [UserController::class, 'delete']);
    Route::get('pdf', [UserController::class, 'pdf']);
    Route::get('excel', [UserController::class, 'excel']);
    Route::get('generate_user/{tabel}', [UserController::class, 'generate_user']);
    Route::get('generate_all_user', [UserController::class, 'generate_all_user']);
});

Route::middleware(['CheckUserSession'])->prefix('c_user')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [UserController::class, 'search']);
    Route::post('changeid', [UserController::class, 'changeid']);
    Route::get('add', [UserController::class, 'add']);
    Route::get('view/{id}', [UserController::class, 'view']);
    Route::post('save/{save}', [UserController::class, 'save']);
    Route::post('delete', [UserController::class, 'delete']);
    Route::get('pdf', [UserController::class, 'pdf']);
    Route::get('excel', [UserController::class, 'excel']);
    Route::get('generate_user/{tabel}', [UserController::class, 'generate_user']);
    Route::get('generate_all_user', [UserController::class, 'generate_all_user']);
});

// Reset Password - prefix: resetpassword (menu nav) + reset_password + c_resetpassword (backward compat)
foreach (['resetpassword', 'reset_password', 'c_resetpassword'] as $resetPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($resetPrefix)->group(function () {
        Route::get('/', [ResetPasswordController::class, 'index']);
        Route::post('search/{offset?}', [ResetPasswordController::class, 'search']);
        Route::post('save', [ResetPasswordController::class, 'save']);
        Route::post('save_moodle', [ResetPasswordController::class, 'save_moodle']);
        Route::get('dosen', [ResetPasswordController::class, 'dosen']);
        Route::post('filterdosen/{offset?}', [ResetPasswordController::class, 'filterdosen']);
        Route::get('karyawan', [ResetPasswordController::class, 'karyawan']);
        Route::post('filterkaryawan/{offset?}', [ResetPasswordController::class, 'filterkaryawan']);
    });
}

foreach (['konversi', 'c_konversi'] as $konversiPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($konversiPrefix)->group(function () {
        Route::get('add_internal/{type?}', [KonversiController::class, 'add_internal']);
        Route::get('view/{id}', [KonversiController::class, 'view']);
        Route::post('save_internal/{save}', [KonversiController::class, 'save_internal']);
        Route::post('json_nilai', [KonversiController::class, 'json_nilai']);
        Route::post('change_bobot', [KonversiController::class, 'change_bobot']);
        Route::post('cek_npm', [KonversiController::class, 'cek_npm']);
        Route::post('get_last_npm', [KonversiController::class, 'get_last_npm']);
        Route::post('get_param_mahasiswa', [KonversiController::class, 'get_param_mahasiswa']);
        Route::post('delete_detail', [KonversiController::class, 'delete_detail']);
    });
}

Route::middleware(['CheckUserSession'])->prefix('c_detailkurikulum')->group(function () {
    Route::get('json_mk', [DetailKurikulumController::class, 'json_mk']);
});

Route::middleware(['CheckUserSession'])->prefix('c_kurikulum')->group(function () {
    Route::post('onchange', [KurikulumController::class, 'onchange']);
});

Route::middleware(['CheckUserSession'])->prefix('c_set_dosen_kbk')->group(function () {
    Route::get('/', [SetDosenKbkController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SetDosenKbkController::class, 'search']);
    Route::get('add_student/{pemid?}/{TahunID?}', [SetDosenKbkController::class, 'add_student']);
    Route::get('statusbimbingan/{dos?}/{TahunID?}', [SetDosenKbkController::class, 'statusbimbingan']);
    Route::match(['get', 'post'], 'search_statusbimbingan', [SetDosenKbkController::class, 'search_statusbimbingan']);
    Route::match(['get', 'post'], 'paging/{offset?}', [SetDosenKbkController::class, 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [SetDosenKbkController::class, 'paging2']);
    Route::post('save/{DosenKBK?}/{TahunID?}', [SetDosenKbkController::class, 'save']);
    Route::post('delete', [SetDosenKbkController::class, 'delete']);
});

Route::middleware(['CheckUserSession'])->prefix('set_dosen_kbk')->group(function () {
    Route::get('/', [SetDosenKbkController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SetDosenKbkController::class, 'search']);
    Route::get('add_student/{pemid?}/{TahunID?}', [SetDosenKbkController::class, 'add_student']);
    Route::get('statusbimbingan/{dos?}/{TahunID?}', [SetDosenKbkController::class, 'statusbimbingan']);
    Route::match(['get', 'post'], 'search_statusbimbingan', [SetDosenKbkController::class, 'search_statusbimbingan']);
    Route::match(['get', 'post'], 'paging/{offset?}', [SetDosenKbkController::class, 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [SetDosenKbkController::class, 'paging2']);
    Route::post('save/{DosenKBK?}/{TahunID?}', [SetDosenKbkController::class, 'save']);
    Route::post('delete', [SetDosenKbkController::class, 'delete']);
});

Route::middleware(['CheckUserSession'])->prefix('c_set_pembimbing_skripsi')->group(function () {
    Route::get('/', [SetPembimbingSkripsiController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SetPembimbingSkripsiController::class, 'search']);
    Route::get('add_student/{pemid?}/{TahunID?}', [SetPembimbingSkripsiController::class, 'add_student']);
    Route::get('statusbimbingan/{dos?}/{TahunID?}', [SetPembimbingSkripsiController::class, 'statusbimbingan']);
    Route::match(['get', 'post'], 'search_statusbimbingan', [SetPembimbingSkripsiController::class, 'search_statusbimbingan']);
    Route::match(['get', 'post'], 'paging/{offset?}', [SetPembimbingSkripsiController::class, 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [SetPembimbingSkripsiController::class, 'paging2']);
    Route::post('save/{PembimbingSkripsi?}/{TahunID?}', [SetPembimbingSkripsiController::class, 'save']);
    Route::post('delete', [SetPembimbingSkripsiController::class, 'delete']);
});

Route::middleware(['CheckUserSession'])->prefix('set_pembimbing_skripsi')->group(function () {
    Route::get('/', [SetPembimbingSkripsiController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SetPembimbingSkripsiController::class, 'search']);
    Route::get('add_student/{pemid?}/{TahunID?}', [SetPembimbingSkripsiController::class, 'add_student']);
    Route::get('statusbimbingan/{dos?}/{TahunID?}', [SetPembimbingSkripsiController::class, 'statusbimbingan']);
    Route::match(['get', 'post'], 'search_statusbimbingan', [SetPembimbingSkripsiController::class, 'search_statusbimbingan']);
    Route::match(['get', 'post'], 'paging/{offset?}', [SetPembimbingSkripsiController::class, 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [SetPembimbingSkripsiController::class, 'paging2']);
    Route::post('save/{PembimbingSkripsi?}/{TahunID?}', [SetPembimbingSkripsiController::class, 'save']);
    Route::post('delete', [SetPembimbingSkripsiController::class, 'delete']);
});

Route::middleware(['CheckUserSession'])->prefix('c_set_pembimbing_proposal')->group(function () {
    Route::get('/', [SetPembimbingProposalController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SetPembimbingProposalController::class, 'search']);
    Route::get('add_student/{pemid?}/{TahunID?}', [SetPembimbingProposalController::class, 'add_student']);
    Route::get('statusbimbingan/{dos?}/{TahunID?}', [SetPembimbingProposalController::class, 'statusbimbingan']);
    Route::match(['get', 'post'], 'search_statusbimbingan', [SetPembimbingProposalController::class, 'search_statusbimbingan']);
    Route::match(['get', 'post'], 'paging/{offset?}', [SetPembimbingProposalController::class, 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [SetPembimbingProposalController::class, 'paging2']);
    Route::post('save/{PembimbingProposal?}/{TahunID?}', [SetPembimbingProposalController::class, 'save']);
    Route::post('delete', [SetPembimbingProposalController::class, 'delete']);
});

Route::middleware(['CheckUserSession'])->prefix('set_pembimbing_proposal')->group(function () {
    Route::get('/', [SetPembimbingProposalController::class, 'index']);
    Route::match(['get', 'post'], 'search/{offset?}', [SetPembimbingProposalController::class, 'search']);
    Route::get('add_student/{pemid?}/{TahunID?}', [SetPembimbingProposalController::class, 'add_student']);
    Route::get('statusbimbingan/{dos?}/{TahunID?}', [SetPembimbingProposalController::class, 'statusbimbingan']);
    Route::match(['get', 'post'], 'search_statusbimbingan', [SetPembimbingProposalController::class, 'search_statusbimbingan']);
    Route::match(['get', 'post'], 'paging/{offset?}', [SetPembimbingProposalController::class, 'paging']);
    Route::match(['get', 'post'], 'paging2/{offset?}', [SetPembimbingProposalController::class, 'paging2']);
    Route::post('save/{PembimbingProposal?}/{TahunID?}', [SetPembimbingProposalController::class, 'save']);
    Route::post('delete', [SetPembimbingProposalController::class, 'delete']);
});

Route::middleware(['CheckUserSession'])->prefix('c_approval_dosen_kbk')->group(function () {
    Route::get('/', [ApprovalDosenKbkController::class, 'index']);
    Route::post('search/{offset?}', [ApprovalDosenKbkController::class, 'search']);
    Route::post('approve', [ApprovalDosenKbkController::class, 'approve']);
});

Route::middleware(['CheckUserSession'])->prefix('approval_dosen_kbk')->group(function () {
    Route::get('/', [ApprovalDosenKbkController::class, 'index']);
    Route::post('search/{offset?}', [ApprovalDosenKbkController::class, 'search']);
    Route::post('approve', [ApprovalDosenKbkController::class, 'approve']);
});

Route::middleware(['CheckUserSession'])->prefix('c_monitoring_bimbingan_proposal')->group(function () {
    Route::get('/', [MonitoringBimbinganProposalController::class, 'index']);
    Route::post('search/{offset?}', [MonitoringBimbinganProposalController::class, 'search']);
    Route::get('detailBimbingan_proposal/{SkripsiID}', [MonitoringBimbinganProposalController::class, 'detailBimbingan_proposal']);
    Route::get('pdf_kartu_bimbingan', [MonitoringBimbinganProposalController::class, 'pdf_kartu_bimbingan']);
});

Route::middleware(['CheckUserSession'])->prefix('monitoring_bimbingan_proposal')->group(function () {
    Route::get('/', [MonitoringBimbinganProposalController::class, 'index']);
    Route::post('search/{offset?}', [MonitoringBimbinganProposalController::class, 'search']);
    Route::get('detailBimbingan_proposal/{SkripsiID}', [MonitoringBimbinganProposalController::class, 'detailBimbingan_proposal']);
    Route::get('pdf_kartu_bimbingan', [MonitoringBimbinganProposalController::class, 'pdf_kartu_bimbingan']);
});

Route::middleware(['CheckUserSession'])->prefix('c_monitoring_bimbingan_skripsi')->group(function () {
    Route::get('/', [MonitoringBimbinganSkripsiController::class, 'index']);
    Route::post('search/{offset?}', [MonitoringBimbinganSkripsiController::class, 'search']);
    Route::get('detailBimbingan_skripsi/{SkripsiID}', [MonitoringBimbinganSkripsiController::class, 'detailBimbingan_skripsi']);
    Route::get('pdf_kartu_bimbingan', [MonitoringBimbinganSkripsiController::class, 'pdf_kartu_bimbingan']);
});

Route::middleware(['CheckUserSession'])->prefix('monitoring_bimbingan_skripsi')->group(function () {
    Route::get('/', [MonitoringBimbinganSkripsiController::class, 'index']);
    Route::post('search/{offset?}', [MonitoringBimbinganSkripsiController::class, 'search']);
    Route::get('detailBimbingan_skripsi/{SkripsiID}', [MonitoringBimbinganSkripsiController::class, 'detailBimbingan_skripsi']);
    Route::get('pdf_kartu_bimbingan', [MonitoringBimbinganSkripsiController::class, 'pdf_kartu_bimbingan']);
});

Route::middleware(['CheckUserSession'])->prefix('c_approval_pengajuan_proposal')->group(function () {
    Route::get('/', [ApprovalPengajuanProposalController::class, 'index']);
    Route::get('perpustakaan', [ApprovalPengajuanProposalController::class, 'perpustakaan']);
    Route::post('search_perpustakaan/{offset?}', [ApprovalPengajuanProposalController::class, 'search_perpustakaan']);
    Route::post('changeKurikulum', [ApprovalPengajuanProposalController::class, 'changeKurikulum']);
    Route::post('changeTahunMasuk', [ApprovalPengajuanProposalController::class, 'changeTahunMasuk']);
    Route::post('changeKelas', [ApprovalPengajuanProposalController::class, 'changeKelas']);
    Route::post('pengajuan_proposal', [ApprovalPengajuanProposalController::class, 'pengajuan_proposal']);
    Route::post('pengajuan_proposal_all', [ApprovalPengajuanProposalController::class, 'pengajuan_proposal_all']);
});

Route::middleware(['CheckUserSession'])->prefix('approval_pengajuan_proposal')->group(function () {
    Route::get('/', [ApprovalPengajuanProposalController::class, 'index']);
    Route::get('perpustakaan', [ApprovalPengajuanProposalController::class, 'perpustakaan']);
    Route::post('search_perpustakaan/{offset?}', [ApprovalPengajuanProposalController::class, 'search_perpustakaan']);
    Route::post('changeKurikulum', [ApprovalPengajuanProposalController::class, 'changeKurikulum']);
    Route::post('changeTahunMasuk', [ApprovalPengajuanProposalController::class, 'changeTahunMasuk']);
    Route::post('changeKelas', [ApprovalPengajuanProposalController::class, 'changeKelas']);
    Route::post('pengajuan_proposal', [ApprovalPengajuanProposalController::class, 'pengajuan_proposal']);
    Route::post('pengajuan_proposal_all', [ApprovalPengajuanProposalController::class, 'pengajuan_proposal_all']);
});

Route::middleware(['CheckUserSession'])->prefix('c_lihat_nilai_pengajuan_proposal')->group(function () {
    Route::get('/', [LihatNilaiPengajuanProposalController::class, 'index']);
    Route::post('search/{offset?}', [LihatNilaiPengajuanProposalController::class, 'search']);
    Route::post('changeKurikulum', [LihatNilaiPengajuanProposalController::class, 'changeKurikulum']);
    Route::post('changeTahunMasuk', [LihatNilaiPengajuanProposalController::class, 'changeTahunMasuk']);
    Route::post('changeKelas', [LihatNilaiPengajuanProposalController::class, 'changeKelas']);
});

Route::middleware(['CheckUserSession'])->prefix('lihat_nilai_pengajuan_proposal')->group(function () {
    Route::get('/', [LihatNilaiPengajuanProposalController::class, 'index']);
    Route::post('search/{offset?}', [LihatNilaiPengajuanProposalController::class, 'search']);
    Route::post('changeKurikulum', [LihatNilaiPengajuanProposalController::class, 'changeKurikulum']);
    Route::post('changeTahunMasuk', [LihatNilaiPengajuanProposalController::class, 'changeTahunMasuk']);
    Route::post('changeKelas', [LihatNilaiPengajuanProposalController::class, 'changeKelas']);
});

Route::middleware(['CheckUserSession'])->prefix('c_list_pengajuan_sidang')->group(function () {
    Route::get('/', [ListPengajuanSidangController::class, 'index']);
    Route::post('search/{offset?}', [ListPengajuanSidangController::class, 'search']);
    Route::post('edit_pembimbing_skripsi', [ListPengajuanSidangController::class, 'edit_pembimbing_skripsi']);
    Route::post('edit_pembimbing_proposal', [ListPengajuanSidangController::class, 'edit_pembimbing_proposal']);
    Route::get('excel', [ListPengajuanSidangController::class, 'excel']);
    Route::get('pdf', [ListPengajuanSidangController::class, 'pdf']);
});

Route::middleware(['CheckUserSession'])->prefix('list_pengajuan_sidang')->group(function () {
    Route::get('/', [ListPengajuanSidangController::class, 'index']);
    Route::post('search/{offset?}', [ListPengajuanSidangController::class, 'search']);
    Route::post('edit_pembimbing_skripsi', [ListPengajuanSidangController::class, 'edit_pembimbing_skripsi']);
    Route::post('edit_pembimbing_proposal', [ListPengajuanSidangController::class, 'edit_pembimbing_proposal']);
    Route::get('excel', [ListPengajuanSidangController::class, 'excel']);
    Route::get('pdf', [ListPengajuanSidangController::class, 'pdf']);
});

Route::middleware(['CheckUserSession'])->prefix('c_jadwal_sidang')->group(function () {
    Route::get('/', [JadwalSidangController::class, 'index']);
    Route::post('search/{offset?}', [JadwalSidangController::class, 'search']);
    Route::post('edit_jadwal_sidang', [JadwalSidangController::class, 'edit_jadwal_sidang']);
});

Route::middleware(['CheckUserSession'])->prefix('jadwal_sidang')->group(function () {
    Route::get('/', [JadwalSidangController::class, 'index']);
    Route::post('search/{offset?}', [JadwalSidangController::class, 'search']);
    Route::post('edit_jadwal_sidang', [JadwalSidangController::class, 'edit_jadwal_sidang']);
});

Route::middleware(['CheckUserSession'])->prefix('c_list_nilai_mahasiswa_sidang')->group(function () {
    Route::get('/', [ListNilaiMahasiswaSidangController::class, 'index']);
    Route::post('search/{offset?}', [ListNilaiMahasiswaSidangController::class, 'search']);
    Route::post('publish_ke_mahasiswa', [ListNilaiMahasiswaSidangController::class, 'publish_ke_mahasiswa']);
});

Route::middleware(['CheckUserSession'])->prefix('list_nilai_mahasiswa_sidang')->group(function () {
    Route::get('/', [ListNilaiMahasiswaSidangController::class, 'index']);
    Route::post('search/{offset?}', [ListNilaiMahasiswaSidangController::class, 'search']);
    Route::post('publish_ke_mahasiswa', [ListNilaiMahasiswaSidangController::class, 'publish_ke_mahasiswa']);
});

Route::middleware(['CheckUserSession'])->prefix('c_set_yudisium')->group(function () {
    Route::get('/', [SetYudisiumController::class, 'index']);
    Route::post('search/{offset?}', [SetYudisiumController::class, 'search']);
    Route::post('set_lulus', [SetYudisiumController::class, 'set_lulus']);
    Route::get('excel', [SetYudisiumController::class, 'excel']);
    Route::get('excel_format2', [SetYudisiumController::class, 'excel_format2']);
    Route::post('simpan_skl', [SetYudisiumController::class, 'simpan_skl']);
    Route::get('cetak_skl', [SetYudisiumController::class, 'cetak_skl']);
});

Route::middleware(['CheckUserSession'])->prefix('set_yudisium')->group(function () {
    Route::get('/', [SetYudisiumController::class, 'index']);
    Route::post('search/{offset?}', [SetYudisiumController::class, 'search']);
    Route::post('set_lulus', [SetYudisiumController::class, 'set_lulus']);
    Route::get('excel', [SetYudisiumController::class, 'excel']);
    Route::get('excel_format2', [SetYudisiumController::class, 'excel_format2']);
    Route::post('simpan_skl', [SetYudisiumController::class, 'simpan_skl']);
    Route::get('cetak_skl', [SetYudisiumController::class, 'cetak_skl']);
});

// EDOM Dosen
foreach (['edom_dosen', 'c_edom_dosen'] as $edomPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($edomPrefix)->group(function () {
        Route::get('/', [EdomDosenController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [EdomDosenController::class, 'search']);
        Route::get('mk/{DosenID}/{TahunID}', [EdomDosenController::class, 'mk']);
        Route::get('detail/{DosenID}/{TahunID}/{DetKurID}', [EdomDosenController::class, 'detail']);
        Route::get('pdf_perdosen', [EdomDosenController::class, 'pdf_perdosen']);
        Route::get('pdf_perdosen2', [EdomDosenController::class, 'pdf_perdosen2']);
        Route::get('excel_perdosen', [EdomDosenController::class, 'excel_perdosen']);
        Route::get('excel_perdosen2', [EdomDosenController::class, 'excel_perdosen2']);
        Route::get('excel_perdosen_permk', [EdomDosenController::class, 'excel_perdosen_permk']);
    });
}

// EDOM Mata Kuliah
foreach (['edom_matakuliah', 'c_edom_matakuliah'] as $edomMkPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($edomMkPrefix)->group(function () {
        Route::get('/', [EdomMatakuliahController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [EdomMatakuliahController::class, 'search']);
        Route::get('dosen/{JadwalID}/{TahunID}', [EdomMatakuliahController::class, 'dosen']);
        Route::get('detail/{DosenID}/{TahunID}/{JadwalID}', [EdomMatakuliahController::class, 'detail']);
        Route::get('cetak_permk', [EdomMatakuliahController::class, 'cetak_permk']);
        Route::get('excel_permk', [EdomMatakuliahController::class, 'excel_permk']);
    });
}

// EDOM Prodi
foreach (['edom_prodi', 'c_edom_prodi'] as $edomProdiPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($edomProdiPrefix)->group(function () {
        Route::get('/', [EdomProdiController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [EdomProdiController::class, 'search']);
        Route::get('mk/{ProdiID}/{TahunID}', [EdomProdiController::class, 'mk']);
        Route::get('dosen/{prodiID}/{TahunID}/{JadwalID}', [EdomProdiController::class, 'dosen']);
        Route::get('detail/{DosenID}/{TahunID}/{JadwalID}/{prodiID}', [EdomProdiController::class, 'detail']);
        Route::get('excel_perprodi', [EdomProdiController::class, 'excel_perprodi']);
    });
}

// EDOM Kriteria
foreach (['edom_kriteria', 'c_edom_kriteria'] as $edomKriteriaPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($edomKriteriaPrefix)->group(function () {
        Route::get('/', [EdomKriteriaController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [EdomKriteriaController::class, 'search']);
        Route::get('lists/{nilai}/{tahunSemester}/{prodiID?}', [EdomKriteriaController::class, 'lists']);
    });
}



// Laporan Evaluasi Institusi Mahasiswa
foreach (['laporan_evaluasi_institusi_mahasiswa', 'c_laporan_evaluasi_institusi_mahasiswa'] as $institusiPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($institusiPrefix)->group(function () {
        Route::get('/', [LaporanEvaluasiInstitusiMahasiswaController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [LaporanEvaluasiInstitusiMahasiswaController::class, 'search']);
        Route::get('pdf', [LaporanEvaluasiInstitusiMahasiswaController::class, 'pdf']);
        Route::get('excel', [LaporanEvaluasiInstitusiMahasiswaController::class, 'excel']);
    });
}

// Laporan Evaluasi Institusi Dosen
foreach (['laporan_evaluasi_institusi_dosen', 'c_laporan_evaluasi_institusi_dosen'] as $institusiDosenPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($institusiDosenPrefix)->group(function () {
        Route::get('/', [LaporanEvaluasiInstitusiDosenController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [LaporanEvaluasiInstitusiDosenController::class, 'search']);
        Route::get('pdf', [LaporanEvaluasiInstitusiDosenController::class, 'pdf']);
        Route::get('excel', [LaporanEvaluasiInstitusiDosenController::class, 'excel']);
    });
}

// Kuisioner Master
foreach (['kuisioner', 'c_kuisioner'] as $kuisionerPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($kuisionerPrefix)->group(function () {
        Route::get('/', [KuisionerController::class, 'index']);
        Route::post('searchDataMaster', [KuisionerController::class, 'searchDataMaster']);
        Route::post('changeKategori', [KuisionerController::class, 'changeKategori']);
        Route::get('addDataMaster', [KuisionerController::class, 'addDataMaster']);
        Route::get('viewDataMaster/{id}/{groupKategori}', [KuisionerController::class, 'viewDataMaster']);
        Route::post('saveDataMaster/{jenis}', [KuisionerController::class, 'saveDataMaster']);
        Route::post('deleteDataMaster', [KuisionerController::class, 'deleteDataMaster']);
        Route::get('cetakDataMasterPdf', [KuisionerController::class, 'cetakDataMasterPdf']);
        Route::get('cetakDataMasterExcel', [KuisionerController::class, 'cetakDataMasterExcel']);

        // Kategori Kuisioner
        Route::get('kategori', [KuisionerController::class, 'kategori']);
        Route::post('searchDataKategori', [KuisionerController::class, 'searchDataKategori']);
        Route::get('addDataKategori', [KuisionerController::class, 'addDataKategori']);
        Route::get('viewDataKategori/{id}', [KuisionerController::class, 'viewDataKategori']);
        Route::post('saveDataKategori/{jenis}', [KuisionerController::class, 'saveDataKategori']);
        Route::post('deleteDataKategori', [KuisionerController::class, 'deleteDataKategori']);
        Route::get('cetakDataKategoriPdf', [KuisionerController::class, 'cetakDataKategoriPdf']);
        Route::get('cetakDataKategoriExcel', [KuisionerController::class, 'cetakDataKategoriExcel']);

        // Tipe Kategori Kuisioner
        Route::get('tipe_kategori', [KuisionerController::class, 'tipe_kategori']);
        Route::post('searchDataTipeKategori', [KuisionerController::class, 'searchDataTipeKategori']);
        Route::get('addDataTipeKategori', [KuisionerController::class, 'addDataTipeKategori']);
        Route::get('viewDataTipeKategori/{id}', [KuisionerController::class, 'viewDataTipeKategori']);
        Route::post('saveDataTipeKategori/{jenis}', [KuisionerController::class, 'saveDataTipeKategori']);
        Route::post('deleteDataTipeKategori', [KuisionerController::class, 'deleteDataTipeKategori']);
        Route::get('cetakDataTipeKategoriPdf', [KuisionerController::class, 'cetakDataTipeKategoriPdf']);
        Route::get('cetakDataTipeKategoriExcel', [KuisionerController::class, 'cetakDataTipeKategoriExcel']);
    });
}

// Alumni Perusahaan
foreach (['alumni_perusahaan', 'c_alumni_perusahaan'] as $perusahaanPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($perusahaanPrefix)->group(function () {
        Route::get('/', [AlumniPerusahaanController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniPerusahaanController::class, 'search']);
        Route::get('add', [AlumniPerusahaanController::class, 'add']);
        Route::get('view/{id}', [AlumniPerusahaanController::class, 'view']);
        Route::post('save/{save}', [AlumniPerusahaanController::class, 'save']);
        Route::post('delete', [AlumniPerusahaanController::class, 'delete']);
        Route::post('updateStatus', [AlumniPerusahaanController::class, 'updateStatus']);
        Route::post('getJudul', [AlumniPerusahaanController::class, 'getJudul']);
    });
}

// Alumni Info
foreach (['alumni_info', 'c_alumni_info'] as $infoPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($infoPrefix)->group(function () {
        Route::get('/', [AlumniInfoController::class, 'index']);
        Route::post('save', [AlumniInfoController::class, 'save']);
    });
}

// Alumni About
foreach (['alumni_about', 'c_alumni_about'] as $aboutPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($aboutPrefix)->group(function () {
        Route::get('/', [AlumniAboutController::class, 'index']);
        Route::post('save/{save}', [AlumniAboutController::class, 'save']);
        Route::post('upload_file', [AlumniAboutController::class, 'upload_file']);
    });
}

// Alumni Partner
foreach (['alumni_partner', 'c_alumni_partner'] as $partnerPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($partnerPrefix)->group(function () {
        Route::get('/', [AlumniPartnerController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniPartnerController::class, 'search']);
        Route::get('add', [AlumniPartnerController::class, 'add']);
        Route::get('view/{id}', [AlumniPartnerController::class, 'view']);
        Route::post('save/{save}', [AlumniPartnerController::class, 'save']);
        Route::post('delete', [AlumniPartnerController::class, 'delete']);
        Route::post('getJudul', [AlumniPartnerController::class, 'getJudul']);
    });
}

// Alumni Lowongan
foreach (['alumni_lowongan', 'c_alumni_lowongan'] as $lowonganPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($lowonganPrefix)->group(function () {
        Route::get('/', [AlumniLowonganController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniLowonganController::class, 'search']);
        Route::get('add', [AlumniLowonganController::class, 'add']);
        Route::get('view/{id}', [AlumniLowonganController::class, 'view']);
        Route::post('save/{save}', [AlumniLowonganController::class, 'save']);
        Route::post('delete', [AlumniLowonganController::class, 'delete']);
        Route::post('getJudul', [AlumniLowonganController::class, 'getJudul']);
    });
}

// Alumni Lamaran
foreach (['alumni_lamaran', 'c_alumni_lamaran'] as $lamaranPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($lamaranPrefix)->group(function () {
        Route::get('index/{id}', [AlumniLamaranController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniLamaranController::class, 'search']);
        Route::get('view/{id}', [AlumniLamaranController::class, 'view']);
        Route::post('save/{save}', [AlumniLamaranController::class, 'save']);
        Route::post('delete', [AlumniLamaranController::class, 'delete']);
        Route::post('getJudul', [AlumniLamaranController::class, 'getJudul']);
        Route::post('changeStatus/{status}', [AlumniLamaranController::class, 'changeStatus']);
    });
}

// Alumni Testimonial
foreach (['alumni_testimonial', 'c_alumni_testimonial'] as $testimonialPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($testimonialPrefix)->group(function () {
        Route::get('/', [AlumniTestimonialController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniTestimonialController::class, 'search']);
        Route::get('add', [AlumniTestimonialController::class, 'add']);
        Route::get('view/{id}', [AlumniTestimonialController::class, 'view']);
        Route::post('save/{save}', [AlumniTestimonialController::class, 'save']);
        Route::post('delete', [AlumniTestimonialController::class, 'delete']);
        Route::post('getJudul', [AlumniTestimonialController::class, 'getJudul']);
    });
}

// Alumni Agenda
foreach (['alumni_agenda', 'c_alumni_agenda'] as $agendaPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($agendaPrefix)->group(function () {
        Route::get('/', [AlumniAgendaController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniAgendaController::class, 'search']);
        Route::get('add', [AlumniAgendaController::class, 'add']);
        Route::get('view/{id}', [AlumniAgendaController::class, 'view']);
        Route::post('save/{save}', [AlumniAgendaController::class, 'save']);
        Route::post('delete', [AlumniAgendaController::class, 'delete']);
        Route::post('getJudul', [AlumniAgendaController::class, 'getJudul']);
        Route::post('upload_file', [AlumniAgendaController::class, 'upload_file']);
    });
}

// Alumni Gallery
foreach (['alumni_gallery', 'c_alumni_gallery'] as $galleryPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($galleryPrefix)->group(function () {
        Route::get('/', [AlumniGalleryController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniGalleryController::class, 'search']);
        Route::get('add', [AlumniGalleryController::class, 'add']);
        Route::get('view/{id}', [AlumniGalleryController::class, 'view']);
        Route::post('save/{save}', [AlumniGalleryController::class, 'save']);
        Route::post('delete', [AlumniGalleryController::class, 'delete']);
        Route::post('getJudul', [AlumniGalleryController::class, 'getJudul']);
    });
}

// Alumni Video
foreach (['alumni_video', 'c_alumni_video'] as $videoPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($videoPrefix)->group(function () {
        Route::get('/', [AlumniVideoController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniVideoController::class, 'search']);
        Route::get('add', [AlumniVideoController::class, 'add']);
        Route::get('view/{id}', [AlumniVideoController::class, 'view']);
        Route::post('save/{save}', [AlumniVideoController::class, 'save']);
        Route::post('delete', [AlumniVideoController::class, 'delete']);
        Route::post('getJudul', [AlumniVideoController::class, 'getJudul']);
    });
}

// Alumni (Main Module)
foreach (['alumni', 'c_alumni'] as $alumniPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($alumniPrefix)->group(function () {
        Route::get('/', [AlumniController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniController::class, 'search']);
        Route::match(['get', 'post'], 'filter/{offset?}', [AlumniController::class, 'filter']);
        Route::get('tracer/{NPM}', [AlumniController::class, 'tracer']);
        Route::get('newtracer/{NPM}', [AlumniController::class, 'newtracer']);
        Route::get('pdf', [AlumniController::class, 'pdf']);
        Route::get('excel', [AlumniController::class, 'excel']);
    });
}

// Alumni Daftar Alumni
foreach (['alumni_daftaralumni', 'c_alumni_daftaralumni'] as $daftarAlumniPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($daftarAlumniPrefix)->group(function () {
        Route::get('/', [AlumniDaftaralumniController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniDaftaralumniController::class, 'search']);
        Route::match(['get', 'post'], 'filter/{offset?}', [AlumniDaftaralumniController::class, 'filter']);
        Route::get('add', [AlumniDaftaralumniController::class, 'add']);
        Route::get('view/{id}', [AlumniDaftaralumniController::class, 'view']);
        Route::post('save/{save}', [AlumniDaftaralumniController::class, 'save']);
        Route::post('delete', [AlumniDaftaralumniController::class, 'delete']);
        Route::post('getJudul', [AlumniDaftaralumniController::class, 'getJudul']);
    });
}

// Alumni Formulir
foreach (['alumni_formulir', 'c_alumni_formulir'] as $formulirPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($formulirPrefix)->group(function () {
        Route::get('/', [AlumniFormulirController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniFormulirController::class, 'search']);
        Route::get('add', [AlumniFormulirController::class, 'add']);
        Route::get('view/{id}', [AlumniFormulirController::class, 'view']);
        Route::get('detail_formulir/{id}', [AlumniFormulirController::class, 'detail_formulir']);
        Route::get('new_detail_formulir', [AlumniFormulirController::class, 'new_detail_formulir']);
        Route::match(['get', 'post'], 'search_new_formulir', [AlumniFormulirController::class, 'search_new_formulir']);
        Route::get('add_formulir_default', [AlumniFormulirController::class, 'add_formulir_default']);
        Route::post('save_formulir_default/{save}', [AlumniFormulirController::class, 'save_formulir_default']);
        Route::get('new_detail_formulir2/{type}', [AlumniFormulirController::class, 'new_detail_formulir2']);
        Route::match(['get', 'post'], 'search_detail_formulirnew2/{offset?}', [AlumniFormulirController::class, 'search_detail_formulirnew2']);
        Route::post('save/{save}', [AlumniFormulirController::class, 'save']);
        Route::post('delete', [AlumniFormulirController::class, 'delete']);
        Route::post('delete_data_tracer', [AlumniFormulirController::class, 'delete_data_tracer']);
        Route::post('getJudul', [AlumniFormulirController::class, 'getJudul']);
        Route::post('getNamaPengisiTracer', [AlumniFormulirController::class, 'getNamaPengisiTracer']);
        Route::post('changeprodi', [AlumniFormulirController::class, 'changeprodi']);
        Route::get('new_tracer_excel', [AlumniFormulirController::class, 'new_tracer_excel']);
    });
}

// Alumni Formulir Perusahaan
foreach (['alumni_formulir_perusahaan', 'c_alumni_formulir_perusahaan'] as $formPerusahaanPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($formPerusahaanPrefix)->group(function () {
        Route::get('/', [AlumniFormulirPerusahaanController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniFormulirPerusahaanController::class, 'search']);
        Route::get('add', [AlumniFormulirPerusahaanController::class, 'add']);
        Route::get('view/{id}', [AlumniFormulirPerusahaanController::class, 'view']);
        Route::get('detail_formulir_perusahaan/{id}', [AlumniFormulirPerusahaanController::class, 'detail_formulir_perusahaan']);
        Route::match(['get', 'post'], 'search_detail_formulir_perusahaan', [AlumniFormulirPerusahaanController::class, 'search_detail_formulir_perusahaan']);
        Route::post('save/{save}', [AlumniFormulirPerusahaanController::class, 'save']);
        Route::post('delete', [AlumniFormulirPerusahaanController::class, 'delete']);
        Route::post('updateStatus', [AlumniFormulirPerusahaanController::class, 'updateStatus']);
        Route::post('getJudul', [AlumniFormulirPerusahaanController::class, 'getJudul']);
        Route::get('excel', [AlumniFormulirPerusahaanController::class, 'excel']);
    });
}

// Alumni Contact
foreach (['alumni_contact', 'c_alumni_contact'] as $contactPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($contactPrefix)->group(function () {
        Route::get('/', [AlumniContactController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniContactController::class, 'search']);
        Route::post('delete', [AlumniContactController::class, 'delete']);
        Route::post('getJudul', [AlumniContactController::class, 'getJudul']);
    });
}

// Alumni Artikel
foreach (['alumni_artikel', 'c_alumni_artikel'] as $artikelPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($artikelPrefix)->group(function () {
        Route::get('/', [AlumniArtikelController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniArtikelController::class, 'search']);
        Route::get('add', [AlumniArtikelController::class, 'add']);
        Route::get('view/{id}', [AlumniArtikelController::class, 'view']);
        Route::post('save/{save}', [AlumniArtikelController::class, 'save']);
        Route::post('delete', [AlumniArtikelController::class, 'delete']);
        Route::post('getJudul', [AlumniArtikelController::class, 'getJudul']);
        Route::post('upload_file', [AlumniArtikelController::class, 'upload_file']);
    });
}

// Alumni Banner
foreach (['alumni_banner', 'c_alumni_banner'] as $bannerPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($bannerPrefix)->group(function () {
        Route::get('/', [AlumniBannerController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniBannerController::class, 'search']);
        Route::get('add', [AlumniBannerController::class, 'add']);
        Route::get('view/{id}', [AlumniBannerController::class, 'view']);
        Route::post('save/{save}', [AlumniBannerController::class, 'save']);
        Route::post('delete', [AlumniBannerController::class, 'delete']);
        Route::post('getJudul', [AlumniBannerController::class, 'getJudul']);
    });
}

// Alumni Page
foreach (['alumni_page', 'c_alumni_page'] as $pagePrefix) {
    Route::middleware(['CheckUserSession'])->prefix($pagePrefix)->group(function () {
        Route::get('/', [AlumniPageController::class, 'index']);
        Route::match(['get', 'post'], 'search/{offset?}', [AlumniPageController::class, 'search']);
        Route::get('add', [AlumniPageController::class, 'add']);
        Route::get('view/{id}', [AlumniPageController::class, 'view']);
        Route::post('save/{save}', [AlumniPageController::class, 'save']);
        Route::post('delete', [AlumniPageController::class, 'delete']);
        Route::post('getJudul', [AlumniPageController::class, 'getJudul']);
        Route::post('upload_file', [AlumniPageController::class, 'upload_file']);
    });
}

// Alumni Menu (Kanal, Subkanal, Childsubkanal)
foreach (['alumni_menu', 'c_alumni_menu'] as $menuPrefix) {
    Route::middleware(['CheckUserSession'])->prefix($menuPrefix)->group(function () {
        // Kanal (Menu Utama)
        Route::get('/', [AlumniMenuController::class, 'index']);
        Route::match(['get', 'post'], 'search', [AlumniMenuController::class, 'search']);
        Route::get('add', [AlumniMenuController::class, 'add']);
        Route::get('view/{id}', [AlumniMenuController::class, 'view']);
        Route::post('save/{save}', [AlumniMenuController::class, 'save']);
        Route::post('delete', [AlumniMenuController::class, 'delete']);
        Route::post('getJudul', [AlumniMenuController::class, 'getJudul']);
        Route::get('sort', [AlumniMenuController::class, 'sort']);
        Route::post('save_sort', [AlumniMenuController::class, 'save_sort']);

        // Subkanal (Level 1)
        Route::get('submenu/{id}', [AlumniMenuController::class, 'submenu']);
        Route::post('search_submenu', [AlumniMenuController::class, 'search_submenu']);
        Route::get('submenu_add/{id}', [AlumniMenuController::class, 'submenu_add']);
        Route::get('submenu_view/{idkanal}/{id}', [AlumniMenuController::class, 'submenu_view']);
        Route::post('submenu_save/{save}', [AlumniMenuController::class, 'submenu_save']);
        Route::post('submenu_delete', [AlumniMenuController::class, 'submenu_delete']);
        Route::post('submenu_getJudul', [AlumniMenuController::class, 'submenu_getJudul']);

        // Childsubkanal (Level 2)
        Route::get('childsubmenu/{id}', [AlumniMenuController::class, 'childsubmenu']);
        Route::post('search_childsubmenu', [AlumniMenuController::class, 'search_childsubmenu']);
        Route::get('childsubmenu_add/{id}', [AlumniMenuController::class, 'childsubmenu_add']);
        Route::get('childsubmenu_view/{idsubkanal}/{id}', [AlumniMenuController::class, 'childsubmenu_view']);
        Route::post('childsubmenu_save/{save}', [AlumniMenuController::class, 'childsubmenu_save']);
        Route::post('childsubmenu_delete', [AlumniMenuController::class, 'childsubmenu_delete']);
        Route::post('childsubmenu_getJudul', [AlumniMenuController::class, 'childsubmenu_getJudul']);
    });
}



