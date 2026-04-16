<?php

use App\Http\Controllers\ListNilaiMahasiswaPklController;
use App\Services\ListNilaiMahasiswaPklService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = $app->make(ListNilaiMahasiswaPklService::class);
$controller = $app->make(ListNilaiMahasiswaPklController::class);
$controller->Update = 'YA';

$tahunAktif = $service->getTahunOptions()->first();
$tahunId = $tahunAktif->ID ?? '';
$periodeList = $service->getPeriodeOptions($tahunId);
$periodeId = $periodeList->first()->ID ?? '';

$indexView = $controller->index();
echo 'index:' . (str_contains($indexView->render(), 'Publish Ke Mahasiswa') ? 'ok' : 'fail') . PHP_EOL;

$getPeriodeResponse = $controller->getPeriode(new Request(['TahunID' => $tahunId]));
$periodeContent = $getPeriodeResponse->getContent();
echo 'periode:' . ((str_contains($periodeContent, '<option') || str_contains($periodeContent, 'Tidak Ada Periode PKL')) ? 'ok' : 'fail') . PHP_EOL;

$searchRequest = new Request([
    'TahunID' => $tahunId,
    'ProgramID' => '',
    'ProdiID' => '',
    'TahunMasuk' => '',
    'PeriodePKLID' => $periodeId,
    'keyword' => '',
]);
$searchView = $controller->search($searchRequest, 0);
$searchHtml = $searchView->render();
echo 'search:' . (str_contains($searchHtml, 'Publish Ke Mahasiswa') && str_contains($searchHtml, 'Nilai Huruf') ? 'ok' : 'fail') . PHP_EOL;

$excelResponse = $controller->excel($searchRequest);
$excelContent = $excelResponse->getContent();
echo 'excel:' . (str_contains($excelContent, 'List Nilai Mahasiswa PKL') ? 'ok' : 'fail') . PHP_EOL;

$sample = DB::table('mahasiswa_pkl')
    ->join('nilai_pkl', 'mahasiswa_pkl.ID', '=', 'nilai_pkl.MhswPKLID')
    ->where('nilai_pkl.Validasi', 1)
    ->select('mahasiswa_pkl.ID')
    ->first();

if ($sample) {
    $userId = DB::table('user')->value('ID') ?: 1;

    DB::beginTransaction();
    try {
        $publishCount = $service->publishKeMahasiswa([$sample->ID], 1, $userId);
        $nilaiPkl = DB::table('nilai_pkl')->where('MhswPKLID', $sample->ID)->first();
        $mahasiswaPkl = DB::table('mahasiswa_pkl')->where('ID', $sample->ID)->first();
        $nilai = DB::table('nilai')
            ->where('rencanastudiID', $mahasiswaPkl->KRSID)
            ->where('MhswID', $mahasiswaPkl->MhswID)
            ->first();

        $publishOk = $publishCount > 0 && $nilaiPkl && (int) $nilaiPkl->Publish === 1 && !empty($nilai);
        echo 'publish:' . ($publishOk ? 'ok' : 'fail') . PHP_EOL;

        $unpublishCount = $service->publishKeMahasiswa([$sample->ID], 0, $userId);
        $nilaiPklAfter = DB::table('nilai_pkl')->where('MhswPKLID', $sample->ID)->first();
        $nilaiAfter = DB::table('nilai')
            ->where('rencanastudiID', $mahasiswaPkl->KRSID)
            ->where('MhswID', $mahasiswaPkl->MhswID)
            ->first();

        $unpublishOk = $unpublishCount > 0 && $nilaiPklAfter && (int) $nilaiPklAfter->Publish === 0 && empty($nilaiAfter);
        echo 'unpublish:' . ($unpublishOk ? 'ok' : 'fail') . PHP_EOL;
    } finally {
        DB::rollBack();
    }
} else {
    echo 'publish:skip' . PHP_EOL;
    echo 'unpublish:skip' . PHP_EOL;
}