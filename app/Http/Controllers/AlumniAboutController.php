<?php

namespace App\Http\Controllers;

use App\Services\AlumniAboutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlumniAboutController extends Controller
{
    protected $service;
    public $Update;

    public function __construct(AlumniAboutService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: 'id';
            if ($lang === 'indonesia') $lang = 'id';
            
            Session::put('language', $lang);
            app()->setLocale($lang);

            if (Session::get('username')) {
                $levelUser = Session::get('LevelUser');
                // Key level sesuai CI3: c_alumni_about
                $this->Update = cek_level($levelUser, 'c_alumni_about', 'Update');
            } else {
                $this->Update = 'Tidak';
            }

            return $next($request);
        });
    }

    public function index()
    {
        $row = $this->service->get_data();
        $data['row'] = $row;
        $data['save'] = $row ? 2 : 1;
        $data['Update'] = $this->Update;

        return view('alumni.setting_content.about.about', $data);
    }

    public function save(Request $request, $save)
    {
        $input = $request->all();

        $result = $this->service->save($save, $input);

        if ($result['status'] !== 'success') {
            return response()->json($result, 422);
        }

        logs("Mengubah info alumni about pada tabel alumni_tbl_home");

        return response()->json($result);
    }

    public function upload_file(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $result = $this->service->upload_file($file);
            return response()->json($result);
        }
        
        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
