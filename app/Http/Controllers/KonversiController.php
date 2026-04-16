<?php

namespace App\Http\Controllers;

use App\Services\KonversiService;
use Illuminate\Http\Request;

class KonversiController extends Controller
{
    protected KonversiService $service;

    public function __construct(KonversiService $service)
    {
        $this->service = $service;
    }

    public function add_internal(string $type = '')
    {
        $data = $this->service->getFormData();
        $data['save'] = 1;
        $data['type'] = $type;

        return view('konversi.f_konversi_internal', $data);
    }

    public function view(int $id)
    {
        $data = $this->service->getFormData($id);
        $data['save'] = 2;
        $data['type'] = request()->query('type', '');

        return view('konversi.f_konversi_internal', $data);
    }

    public function save_internal(Request $request, int $save = 1)
    {
        return response()->json($this->service->saveInternal($request->all(), $save));
    }

    public function json_nilai(Request $request)
    {
        return response()->json($this->service->jsonNilai($request->input('MhswID')));
    }

    public function change_bobot(Request $request)
    {
        return response()->json($this->service->changeBobot(
            $request->input('mhswID'),
            $request->input('ProdiID')
        ));
    }

    public function cek_npm(Request $request)
    {
        return response((string) $this->service->cekNpm((string) $request->input('npm', '')), 200)
            ->header('Content-Type', 'text/plain');
    }

    public function get_last_npm(Request $request)
    {
        return response(
            $this->service->getLastNpm($request->input('ProdiID'), $request->input('ProgramID')),
            200
        )->header('Content-Type', 'text/plain');
    }

    public function get_param_mahasiswa(Request $request)
    {
        return response()->json($this->service->getParamMahasiswa((string) $request->input('NPM', '')));
    }

    public function delete_detail(Request $request)
    {
        $checkIds = array_filter((array) $request->input('checkID', []));
        if ($checkIds !== []) {
            \Illuminate\Support\Facades\DB::table('konversi_detail')->whereIn('ID', $checkIds)->delete();
        }

        return response()->json(['status' => 1]);
    }
}
