<?php

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$service = $app->make(App\Services\ListPendaftaranPklService::class);
$controller = new App\Http\Controllers\ListPendaftaranPklController($service);
$controller->Delete = 'YA';

$results = [];

try {
    $index = $controller->index();
    $index->render();
    $results[] = 'index:ok';
} catch (Throwable $e) {
    $results[] = 'index:fail ' . $e->getMessage();
}

try {
    $searchRequest = Illuminate\Http\Request::create('/c_list_pendaftaran_pkl/search', 'POST', [
        'ProgramID' => '',
        'ProdiID' => '',
        'TahunMasuk' => '',
        'keyword' => '',
        'TahunID' => '',
        'PeriodePKLID' => '',
    ]);
    $search = $controller->search($searchRequest, 0);
    $search->render();
    $results[] = 'search:ok';
} catch (Throwable $e) {
    $results[] = 'search:fail ' . $e->getMessage();
}

try {
    $periodeRequest = Illuminate\Http\Request::create('/c_list_pendaftaran_pkl/getPeriode', 'POST', ['TahunID' => '']);
    $periode = $controller->getPeriode($periodeRequest);
    $results[] = $periode->getStatusCode() === 200 ? 'periode:ok' : 'periode:fail';
} catch (Throwable $e) {
    $results[] = 'periode:fail ' . $e->getMessage();
}

try {
    $detailRequest = Illuminate\Http\Request::create('/c_list_pendaftaran_pkl/detailPklMhsw', 'POST', [
        'user_id' => 0,
        'PeriodePKLID' => 0,
    ]);
    $detail = $controller->detailPklMhsw($detailRequest);
    $detail->render();
    $results[] = 'detail:ok';
} catch (Throwable $e) {
    $results[] = 'detail:fail ' . $e->getMessage();
}

try {
    $excelRequest = Illuminate\Http\Request::create('/c_list_pendaftaran_pkl/excel', 'GET');
    $excel = $controller->excel($excelRequest);
    $results[] = $excel->headers->get('content-type') === 'application/vnd.ms-excel' ? 'excel:ok' : 'excel:fail';
} catch (Throwable $e) {
    $results[] = 'excel:fail ' . $e->getMessage();
}

echo implode(PHP_EOL, $results) . PHP_EOL;