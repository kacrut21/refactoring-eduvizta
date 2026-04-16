<?php

namespace App\Http\Controllers;

use App\Services\AlumniInfoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniInfoController extends Controller
{
    protected $service;
    public $Update;

    public function __construct(AlumniInfoService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                // Key level sesuai CI3: c_alumni_info
                $this->Update = cek_level($levelUser, 'c_alumni_info', 'Update');
            } else {
                $this->Update = 'Tidak';
            }

            return $next($request);
        });
    }

    public function index()
    {
        $data['Update'] = $this->Update;
        $data['row'] = $this->service->get_info(1);

        return view('alumni.setting_content.info.f_info', $data);
    }

    public function save(Request $request)
    {
        $input = $request->all();
        $file = $request->file('logo');

        $result = $this->service->save($input, $file);

        if ($result['status'] !== 'success') {
            return response()->json($result, 422);
        }

        logs("Mengubah info alumni pada tabel alumni_info");

        return response()->json($result);
    }
}
