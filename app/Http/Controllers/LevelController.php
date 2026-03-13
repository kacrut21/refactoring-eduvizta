<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LevelService;

class LevelController extends Controller
{
    protected $service;

    public function __construct(LevelService $service)
    {
        $this->service = $service;
    }

    public function index($offset = 0)
    {
        return view('level.v_level');
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword');
        $limit = 10;

        $jml = $this->service->count_all($keyword);
        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $keyword);

        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('level.s_level', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        $data['row'] = null;
        return view('level.f_level', $data);
    }

    public function view($id)
    {
        $data['row'] = $this->service->get_id($id);
        $data['save'] = 2;
        return view('level.f_level', $data);
    }

    public function save(Request $request, $save)
    {
        try {
            $result = $this->service->save($save, $request->all());

            session()->flash('success', 'Data berhasil disimpan!');

            return response()->json(['status' => 'success', 'data' => $result]);

        }
        catch (\Exception $e) {

            session()->flash('error', 'Gagal menyimpan data!');

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID');

        $this->service->delete($checkid);

        return response()->json(['status' => 'success']);
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        // Mengubah library bawaan CI3 "chtml2pdf" yang sudah tidak relevan
        // Memakai standard Laravel "barryvdh/laravel-dompdf"
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('level.p_level', $data);

        // Langsung tampilkan atau force-download (gunakan ->download('filename.pdf') jika ingin lgsg download)
        return $pdf->stream('data_level.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        // Render tampilan excel dari view
        $content = cetak_header_excel() . view('level.ex_level', $data)->render();

        $filename = "data_level_" . date('d-m-Y') . ".xls";

        // Menggunakan standard Response Object Laravel khusus untuk Force Download
        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }
}