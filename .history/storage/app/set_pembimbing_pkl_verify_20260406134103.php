<?php

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$service = $app->make(App\Services\SetPembimbingPklService::class);
$controller = new App\Http\Controllers\SetPembimbingPklController($service);

$request = Illuminate\Http\Request::create('/set_pembimbing_pkl/getPeriode', 'POST', ['TahunID' => '']);
$response = $controller->getPeriode($request);
echo 'periode:' . trim($response->getContent()) . PHP_EOL;

$requestPaging = Illuminate\Http\Request::create('/set_pembimbing_pkl/paging', 'POST', [
    'ProgramID' => '',
    'ProdiID' => '',
    'TahunMasuk' => '',
    'keyword' => '',
    'PeriodePKLID' => '',
]);
$viewPaging = $controller->paging($requestPaging, 0);
$htmlPaging = $viewPaging->render();
echo 'paging_render:' . (strlen($htmlPaging) > 0 ? 'ok' : 'fail') . PHP_EOL;

$requestPaging2 = Illuminate\Http\Request::create('/set_pembimbing_pkl/paging2', 'POST', [
    'PembimbingID' => '',
    'keyword' => '',
    'PeriodePKLID' => '',
]);
$viewPaging2 = $controller->paging2($requestPaging2, 0);
$htmlPaging2 = $viewPaging2->render();
echo 'paging2_render:' . (strlen($htmlPaging2) > 0 ? 'ok' : 'fail') . PHP_EOL;