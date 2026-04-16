<?php

require __DIR__ . '/../../vendor/autoload.php';

$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

function run_request($kernel, $method, $uri, array $data = [])
{
    $request = Request::create($uri, $method, $data);
    $response = $kernel->handle($request);
    $content = $response->getContent();
    $kernel->terminate($request, $response);

    return [$response->getStatusCode(), $content];
}

$session = $app['session.store'];
$session->start();
$session->put('username', 'smoke');
$session->put('LevelUser', $session->get('LevelUser') ?: 1);
$session->put('LevelKode', 'SPR');
$session->put('EntityID', $session->get('EntityID') ?: 1);

$token = csrf_token();

$results = [];

[$status, $content] = run_request($kernel, 'GET', '/c_periode_sidang');
$results[] = ($status === 200 && strpos($content, 'Periode Sidang') !== false) ? 'index:ok' : 'index:fail';

[$status, $content] = run_request($kernel, 'POST', '/c_periode_sidang/search', [
    '_token' => $token,
    'keyword' => '',
    'TahunID' => '',
    'ProgramID' => '',
    'ProdiID' => '',
]);
$results[] = ($status === 200 && strpos($content, 'Nama Periode') !== false) ? 'search:ok' : 'search:fail';

[$status, $content] = run_request($kernel, 'GET', '/c_periode_sidang/add');
$results[] = ($status === 200 && strpos($content, 'Tanggal Mulai Pendaftaran') !== false) ? 'add:ok' : 'add:fail';

$existingRow = DB::table('periode_sidang')->orderByDesc('ID')->first();
if ($existingRow) {
    [$status, $content] = run_request($kernel, 'GET', '/c_periode_sidang/view/' . $existingRow->ID);
    $results[] = ($status === 200 && strpos($content, (string) $existingRow->NamaPeriode) !== false) ? 'view:ok' : 'view:fail';
} else {
    $results[] = 'view:skip';
}

$tahunList = DB::table('tahun')->orderByDesc('ProsesBuka')->orderBy('ID')->get(['ID']);
$programList = DB::table('program')->orderBy('ID')->get(['ID']);
$prodiList = DB::table('programstudi')->orderBy('ID')->get(['ID']);

$candidate = null;
foreach ($tahunList as $tahun) {
    foreach ($programList as $program) {
        foreach ($prodiList as $prodi) {
            $exists = DB::table('periode_sidang')
                ->where('TahunID', $tahun->ID)
                ->where('ProgramID', $program->ID)
                ->where('ProdiID', $prodi->ID)
                ->exists();

            if (! $exists) {
                $candidate = [
                    'TahunID' => $tahun->ID,
                    'ProgramID' => $program->ID,
                    'ProdiID' => $prodi->ID,
                ];
                break 3;
            }
        }
    }
}

$createdId = null;
if ($candidate) {
    $payload = [
        '_token' => $token,
        'TahunID' => $candidate['TahunID'],
        'ProgramID' => $candidate['ProgramID'],
        'ProdiID' => $candidate['ProdiID'],
        'TanggalMulai' => '01-01-2030',
        'TanggalSelesai' => '31-01-2030',
    ];

    [$status, $content] = run_request($kernel, 'POST', '/c_periode_sidang/save/1', $payload);
    $createdRow = DB::table('periode_sidang')
        ->where('TahunID', $candidate['TahunID'])
        ->where('ProgramID', $candidate['ProgramID'])
        ->where('ProdiID', $candidate['ProdiID'])
        ->orderByDesc('ID')
        ->first();

    $createdId = $createdRow->ID ?? null;
    $results[] = ($status === 200 && $content === '' && $createdId) ? 'save:create:ok' : 'save:create:fail';

    if ($createdId) {
        [$status, $content] = run_request($kernel, 'POST', '/c_periode_sidang/bukatutup', [
            '_token' => $token,
            'id' => $createdId,
            'status' => 1,
        ]);
        $statusOpen = DB::table('periode_sidang')->where('ID', $createdId)->value('status');
        $results[] = ($status === 200 && (int) $statusOpen === 1) ? 'bukatutup:open:ok' : 'bukatutup:open:fail';

        [$status, $content] = run_request($kernel, 'POST', '/c_periode_sidang/bukatutup', [
            '_token' => $token,
            'id' => $createdId,
            'status' => 2,
        ]);
        $statusClose = DB::table('periode_sidang')->where('ID', $createdId)->value('status');
        $results[] = ($status === 200 && (int) $statusClose === 2) ? 'bukatutup:close:ok' : 'bukatutup:close:fail';

        [$status, $content] = run_request($kernel, 'POST', '/c_periode_sidang/delete', [
            '_token' => $token,
            'checkID' => [$createdId],
        ]);
        $existsAfterDelete = DB::table('periode_sidang')->where('ID', $createdId)->exists();
        $results[] = ($status === 200 && ! $existsAfterDelete) ? 'delete:ok' : 'delete:fail';
    }
} else {
    $results[] = 'save:create:skip';
    $results[] = 'bukatutup:open:skip';
    $results[] = 'bukatutup:close:skip';
    $results[] = 'delete:skip';
}

echo implode(PHP_EOL, $results) . PHP_EOL;
