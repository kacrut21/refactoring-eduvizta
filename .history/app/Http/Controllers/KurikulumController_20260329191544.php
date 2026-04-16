<?php

namespace App\Http\Controllers;

use App\Services\KonversiService;
use Illuminate\Http\Request;

class KurikulumController extends Controller
{
    protected KonversiService $service;

    public function __construct(KonversiService $service)
    {
        $this->service = $service;
    }

    public function onchange(Request $request)
    {
        return response(
            $this->service->getKurikulumOptions(
                $request->input('ProgramID'),
                $request->input('ProdiID'),
                $request->input('KurikulumID')
            ),
            200
        )->header('Content-Type', 'text/html');
    }
}
