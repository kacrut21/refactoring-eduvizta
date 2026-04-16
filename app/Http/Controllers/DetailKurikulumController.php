<?php

namespace App\Http\Controllers;

use App\Services\KonversiService;
use Illuminate\Http\Request;

class DetailKurikulumController extends Controller
{
    protected KonversiService $service;

    public function __construct(KonversiService $service)
    {
        $this->service = $service;
    }

    public function json_mk(Request $request)
    {
        return response()->json($this->service->jsonMk($request->all()));
    }
}
