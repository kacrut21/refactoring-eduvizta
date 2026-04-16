<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\UserService;

class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            // Language setup
            $lang = Session::get('language');
            if (!$lang && !request()->cookie('language')) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            // Map legacy language names to Laravel locales
            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            return $next($request);
        });
    }

    // CI3: function index($offset=0)
    public function index($offset = 0)
    {
        return view('user.v_user');
    }

    // CI3: function search($offset=0)
    public function search(Request $request, $offset = 0)
    {
        @extract($request->all());

        $TabelUserID = $TabelUserID ?? '';
        $keyword = $keyword ?? '';

        $limit = 10;
        $jml = $this->service->count_all($TabelUserID, $keyword);
        $data['offset'] = $offset;

        $data['query'] = $this->service->get_data($limit, $offset, $TabelUserID, $keyword);

        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('user.s_user', $data);
    }

    // CI3: function changeid()
    public function changeid(Request $request)
    {
        @extract($request->all());

        $TabelUserID = $TabelUserID ?? '';
        $EntityID = $EntityID ?? '';

        $html = $this->service->changeid($TabelUserID, $EntityID);

        return response($html);
    }

    // CI3: function add()
    public function add()
    {
        $data['save'] = 1;
        $data['row'] = null;
        return view('user.f_user', $data);
    }

    // CI3: function view($id)
    public function view($id)
    {
        $data['row'] = $this->service->get_id($id);
        $data['save'] = 2;
        return view('user.f_user', $data);
    }

    // CI3: function save($save)
    public function save(Request $request, $save)
    {
        try {
            $this->service->save($save, $request->all());

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // CI3: function delete()
    public function delete(Request $request)
    {
        $checkid = $request->input('checkID');

        $html = '';
        if (is_array($checkid)) {
            for ($x = 0; $x < count($checkid); $x++) {
                /*
                // Logika asli CI3 yang di-comment:
                $row=$this->model->get_id($checkid[$x]);
                if($row->Foto)
                unlink(CLIENT_PATH.'/dosen/foto/'.$row->Foto);

                $this->db->where('ID',$checkid[$x]);
                $this->db->delete('dosen');
                $this->db->where('TabelUserID','4');
                $this->db->where('EntityID',$checkid[$x]);
                $this->db->delete('user');

                $this->db->where('LevelID','4');
                $this->db->where('UserID',$checkid[$x]);
                $this->db->delete('leveluser');
                */

                $this->service->delete($checkid[$x]);

                $html .= '
                <script>
                    $(".user_' . $checkid[$x] . '").remove();
                </script>
                ';
            }
        }

        return response($html);
    }

    // CI3: function pdf()
    public function pdf(Request $request)
    {
        @extract($request->all());

        $TabelUserID = $TabelUserID ?? '';
        $keyword = $keyword ?? '';

        $data['query'] = $this->service->get_data(null, null, $TabelUserID, $keyword);

        // View pdf/p_user belum tersedia di project ini
        // Mengubah library bawaan CI3 "chtml2pdf" yang sudah tidak relevan
        // Memakai standard Laravel "barryvdh/laravel-dompdf"
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.p_user', $data);
        return $pdf->stream('data_user.pdf');
    }

    // CI3: function excel()
    public function excel(Request $request)
    {
        @extract($request->all());

        $TabelUserID = $TabelUserID ?? '';
        $keyword = $keyword ?? '';

        $data['query'] = $this->service->get_data(null, null, $TabelUserID, $keyword);

        // View excel/ex_user belum tersedia di project ini
        $content = cetak_header_excel() . view('user.ex_user', $data)->render();
        $filename = "data_user_" . date('d-m-Y') . ".xls";

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    // CI3: function generate_user($tabel)
    public function generate_user($tabel)
    {
        $output = $this->service->generate_user($tabel);
        return response($output);
    }

    // CI3: function generate_all_user()
    public function generate_all_user()
    {
        $output = $this->service->generate_all_user();
        return response($output);
    }
}
