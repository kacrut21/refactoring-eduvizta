<?php

namespace App\Http\Controllers;

use App\Services\EditNpmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class C_editnpm extends Controller
{
    protected EditNpmService $service;

    public function __construct(EditNpmService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language', $request->cookie('language'));

            if (!$lang) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        // CI3: echo create_breadcrumb(); — dihapus sesuai pola controller Laravel pada project ini.
        return view('editnpm.v_editnpm');
    }

    public function lihat_mahasiswa(Request $request)
    {
        $data['tahunid'] = $request->input('TahunID');
        $MhswID = $request->input('MhswID');

        if ($MhswID) {
            $data['row'] = $this->service->getMahasiswaById($MhswID);

            return view('editnpm.s_mahasiswa2', $data);
        }

        return response('');
    }

    public function save(Request $request)
    {
        $response = $this->service->save($request->all());

        return response()->json($response);
    }
}
