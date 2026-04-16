<?php

use App\Http\Controllers\ListNilaiMahasiswaKknController;
use App\Services\ListNilaiMahasiswaKknService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = $app->make(ListNilaiMahasiswaKknService::class);
$controller = $app->make(ListNilaiMahasiswaKknController::class);
$controller->Update = 'YA';

$tahunAktif = $service->getTahunOptions()->first();
$tahunId = $tahunAktif->ID ?? '';
$periodeList = $service->getPeriodeOptions($tahunId);
$periodeId = $periodeList->first()->ID ?? '';

$indexView = $controller->index();
echo 'index:' . (str_contains($indexView->render(), 'Publish Ke Mahasiswa') ? 'ok' : 'fail') . PHP_EOL;

$getPeriodeResponse = $controller->getPeriode(new Request(['TahunID' => $tahunId]));
$periodeContent = $getPeriodeResponse->getContent();
echo 'periode:' . ((str_contains($periodeContent, '<option') || str_contains($periodeContent, 'Tidak Ada Periode')) ? 'ok' : 'fail') . PHP_EOL;

$searchRequest = new Request([
    'TahunID' => $tahunId,
    'ProgramID' => '',
    'ProdiID' => '',
    'TahunMasuk' => '',
    'PeriodeKKNID' => $periodeId,
    'keyword' => '',
]);
$searchView = $controller->search($searchRequest, 0);
$searchHtml = $searchView->render();
echo 'search:' . (str_contains($searchHtml, 'Publish Ke Mahasiswa') && str_contains($searchHtml, 'Nilai Huruf') ? 'ok' : 'fail') . PHP_EOL;

$excelResponse = $controller->excel($searchRequest);
$excelContent = $excelResponse->getContent();
echo 'excel:' . (str_contains($excelContent, 'List Nilai Mahasiswa KKN') ? 'ok' : 'fail') . PHP_EOL;

$sample = DB::table('mahasiswa_kkn')
    ->join('nilai_kkn', 'mahasiswa_kkn.ID', '=', 'nilai_kkn.MhswKKNID')
    ->where('nilai_kkn.Validasi', 1)
    ->select('mahasiswa_kkn.ID')
    ->first();

if ($sample) {
    $userId = DB::table('user')->value('ID') ?: 1;

    DB::beginTransaction();
    try {
        $publishCount = $service->publishKeMahasiswa([$sample->ID], 1, $userId);
        $nilaiKkn = DB::table('nilai_kkn')->where('MhswKKNID', $sample->ID)->first();
        $mahasiswaKkn = DB::table('mahasiswa_kkn')->where('ID', $sample->ID)->first();
        $nilai = DB::table('nilai')
            ->where('rencanastudiID', $mahasiswaKkn->KRSID)
            ->where('MhswID', $mahasiswaKkn->MhswID)
            ->first();

        $publishOk = $publishCount > 0 && $nilaiKkn && (int) $nilaiKkn->Publish === 1 && !empty($nilai);
        echo 'publish:' . ($publishOk ? 'ok' : 'fail') . PHP_EOL;

        $unpublishCount = $service->publishKeMahasiswa([$sample->ID], 0, $userId);
        $nilaiKknAfter = DB::table('nilai_kkn')->where('MhswKKNID', $sample->ID)->first();
        $nilaiAfter = DB::table('nilai')
            ->where('rencanastudiID', $mahasiswaKkn->KRSID)
            ->where('MhswID', $mahasiswaKkn->MhswID)
            ->first();

        $unpublishOk = $unpublishCount > 0 && $nilaiKknAfter && (int) $nilaiKknAfter->Publish === 0 && empty($nilaiAfter);
        echo 'unpublish:' . ($unpublishOk ? 'ok' : 'fail') . PHP_EOL;
    } finally {
        DB::rollBack();
    }
} else {
    echo 'publish:skip' . PHP_EOL;
    echo 'unpublish:skip' . PHP_EOL;
}