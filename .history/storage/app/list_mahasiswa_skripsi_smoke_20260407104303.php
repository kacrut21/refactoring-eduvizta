<?php

use App\Http\Controllers\ListMahasiswaSkripsiController;
use App\Services\ListMahasiswaSkripsiService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$session = app('session')->driver();
$session->start();
$session->put('UserID', 1);
$session->put('LevelUser', 1);
$session->put('language', 'indonesia');
app()->instance('session.store', $session);

function makeRequest(string $method, string $uri, array $payload = []): Request
{
    global $session;

    $request = Request::create($uri, $method, $payload);
    $request->setLaravelSession($session);
    app()->instance('request', $request);

    return $request;
}

$controller = app(ListMahasiswaSkripsiController::class);
$controller->Create = 1;
$controller->Update = 1;
$controller->Delete = 1;

$service = app(ListMahasiswaSkripsiService::class);
$rows = $service->getData(5, 0);
$row = $rows->first();
$skripsiRow = DB::table('skripsi')->whereNotNull('KRSID')->first();

try {
    $index = $controller->index()->render();
    echo 'index:' . (str_contains($index, 'Tahun Akademik') ? 'ok' : 'fail') . PHP_EOL;
} catch (Throwable $throwable) {
    echo 'index:fail:' . $throwable->getMessage() . PHP_EOL;
}

try {
    $searchRequest = makeRequest('POST', '/c_list_mahasiswa_skripsi/search', [
        'TahunMasuk' => '',
        'TahunID' => '',
        'ProgramID' => '',
        'ProdiID' => '',
        'keyword' => '',
        'PengajuanProposal' => '',
    ]);
    $search = $controller->search($searchRequest)->render();
    echo 'search:' . ((str_contains($search, 'Data Kosong') || str_contains($search, 'Pembimbing Skripsi')) ? 'ok' : 'fail') . PHP_EOL;
} catch (Throwable $throwable) {
    echo 'search:fail:' . $throwable->getMessage() . PHP_EOL;
}

if ($skripsiRow) {
    try {
        $ubahRequest = makeRequest('POST', '/c_list_mahasiswa_skripsi/ubah_data', ['ID' => $skripsiRow->KRSID]);
        $ubah = $controller->ubah_data($ubahRequest)->render();
        echo 'ubah_data:' . (str_contains($ubah, 'Topik') ? 'ok' : 'fail') . PHP_EOL;
    } catch (Throwable $throwable) {
        echo 'ubah_data:fail:' . $throwable->getMessage() . PHP_EOL;
    }

    try {
        $getPengajuanRequest = makeRequest('POST', '/c_list_mahasiswa_skripsi/get_pengajuan', ['ID' => $skripsiRow->KRSID]);
        $getPengajuan = $controller->get_pengajuan($getPengajuanRequest)->render();
        echo 'get_pengajuan:' . (str_contains($getPengajuan, 'Pembimbing Proposal') ? 'ok' : 'fail') . PHP_EOL;
    } catch (Throwable $throwable) {
        echo 'get_pengajuan:fail:' . $throwable->getMessage() . PHP_EOL;
    }

    try {
        $saveJudulRequest = makeRequest('POST', '/c_list_mahasiswa_skripsi/save_ubah_jadwal', [
            'ID' => $skripsiRow->ID,
            'Topik' => $skripsiRow->Topik ?? '',
            'TopikEng' => $skripsiRow->Topik_eng ?? '',
            'Judul' => $skripsiRow->Judul ?? '',
            'JudulEng' => $skripsiRow->Judul_eng ?? '',
        ]);
        $saveJudul = $controller->save_ubah_jadwal($saveJudulRequest)->getData(true);
        echo 'save_ubah_jadwal:' . (($saveJudul['status'] ?? false) ? 'ok' : 'fail') . PHP_EOL;
    } catch (Throwable $throwable) {
        echo 'save_ubah_jadwal:fail:' . $throwable->getMessage() . PHP_EOL;
    }

    try {
        $savePembimbingRequest = makeRequest('POST', '/c_list_mahasiswa_skripsi/save_pembimbing', [
            'ID' => $skripsiRow->ID,
            'PembimbingTugasAkhir' => ['-'],
            'PembimbingProposal' => ['-'],
        ]);
        $savePembimbing = $controller->save_pembimbing($savePembimbingRequest)->getData(true);
        echo 'save_pembimbing:' . (($savePembimbing['status'] ?? false) ? 'ok' : 'fail') . PHP_EOL;
    } catch (Throwable $throwable) {
        echo 'save_pembimbing:fail:' . $throwable->getMessage() . PHP_EOL;
    }
}

try {
    $pembimbingRequest = makeRequest('GET', '/c_list_mahasiswa_skripsi/get_pembimbing', ['q' => '', 'except' => '']);
    $pembimbing = $controller->get_pembimbing($pembimbingRequest)->getData(true);
    echo 'get_pembimbing:' . (array_key_exists('items', $pembimbing) ? 'ok' : 'fail') . PHP_EOL;
} catch (Throwable $throwable) {
    echo 'get_pembimbing:fail:' . $throwable->getMessage() . PHP_EOL;
}

if ($row && $row->SkripsiID) {
    try {
        $detailJudul = $controller->detail_judul($row->SkripsiID)->render();
        echo 'detail_judul:' . (str_contains($detailJudul, 'Judul') ? 'ok' : 'fail') . PHP_EOL;
    } catch (Throwable $throwable) {
        echo 'detail_judul:fail:' . $throwable->getMessage() . PHP_EOL;
    }

    try {
        $detailJudulAlt = $controller->detail_judul_alt($row->SkripsiID)->render();
        echo 'detail_judul_alt:' . (str_contains($detailJudulAlt, 'Judul') ? 'ok' : 'fail') . PHP_EOL;
    } catch (Throwable $throwable) {
        echo 'detail_judul_alt:fail:' . $throwable->getMessage() . PHP_EOL;
    }
}
