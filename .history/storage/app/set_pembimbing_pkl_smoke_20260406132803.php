<?php

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$service = $app->make(App\Services\SetPembimbingPklService::class);
$controller = new App\Http\Controllers\SetPembimbingPklController($service);

$results = [];

try {
    $view = $controller->index();
    $view->render();
    $results[] = 'index:ok';
} catch (Throwable $e) {
    $results[] = 'index:fail ' . $e->getMessage();
}

try {
    $request = Illuminate\Http\Request::create('/c_set_pembimbing_pkl/getPeriode', 'POST', ['TahunID' => '']);
    $response = $controller->getPeriode($request);
    $results[] = $response->getStatusCode() === 200 ? 'periode:ok' : 'periode:fail';
} catch (Throwable $e) {
    $results[] = 'periode:fail ' . $e->getMessage();
}

try {
    $request = Illuminate\Http\Request::create('/c_set_pembimbing_pkl/search', 'POST', [
        'ProdiID' => '',
        'keyword' => '',
        'TahunID' => '',
        'PeriodePKLID' => '',
    ]);
    $response = $controller->search($request, 0);
    (string) $response->getContent();
    $results[] = 'search:ok';
} catch (Throwable $e) {
    $results[] = 'search:fail ' . $e->getMessage();
}

try {
    $view = $controller->add_student('', '');
    $view->render();
    $results[] = 'add_student:ok';
} catch (Throwable $e) {
    $results[] = 'add_student:fail ' . $e->getMessage();
}

try {
    $view = $controller->statusbimbingan('', '');
    $view->render();
    $results[] = 'statusbimbingan:ok';
} catch (Throwable $e) {
    $results[] = 'statusbimbingan:fail ' . $e->getMessage();
}

try {
    $request = Illuminate\Http\Request::create('/c_set_pembimbing_pkl/paging', 'POST', [
        'ProgramID' => '',
        'ProdiID' => '',
        'TahunMasuk' => '',
        'keyword' => '',
        'PeriodePKLID' => '',
    ]);
    $view = $controller->paging($request, 0);
    $view->render();
    $results[] = 'paging:ok';
} catch (Throwable $e) {
    $results[] = 'paging:fail ' . $e->getMessage();
}

try {
    $request = Illuminate\Http\Request::create('/c_set_pembimbing_pkl/paging2', 'POST', [
        'PembimbingID' => '',
        'keyword' => '',
        'PeriodePKLID' => '',
    ]);
    $view = $controller->paging2($request, 0);
    $view->render();
    $results[] = 'paging2:ok';
} catch (Throwable $e) {
    $results[] = 'paging2:fail ' . $e->getMessage();
}

try {
    $request = Illuminate\Http\Request::create('/c_set_pembimbing_pkl/search_statusbimbingan', 'POST', [
        'pemid' => '',
        'PeriodePKLID' => '',
        'ProdiID' => '',
        'TahunMasuk' => '',
    ]);
    $view = $controller->search_statusbimbingan($request);
    $view->render();
    $results[] = 'search_statusbimbingan:ok';
} catch (Throwable $e) {
    $results[] = 'search_statusbimbingan:fail ' . $e->getMessage();
}

echo implode(PHP_EOL, $results) . PHP_EOL;