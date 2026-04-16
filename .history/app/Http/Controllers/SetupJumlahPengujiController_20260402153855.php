<?php

namespace App\Http\Controllers;

use App\Services\SetupJumlahPengujiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetupJumlahPengujiController extends Controller
{
    protected SetupJumlahPengujiService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SetupJumlahPengujiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_setup_jumlah_penguji', 'Create');
            $this->Update = cek_level($levelUser, 'c_setup_jumlah_penguji', 'Update');
            $this->Delete = cek_level($levelUser, 'c_setup_jumlah_penguji', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['jenjangOptions'] = $this->service->getJenjangOptions();

        log_akses('View', 'Melihat Daftar Data setup_jumlah_penguji');

        return view('setup_jumlah_penguji.v_setup_jumlah_penguji', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $JenjangID = $request->input('JenjangID', '');
        $limit = 10;
        $jml = $this->service->count_all($JenjangID);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $JenjangID);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('setup_jumlah_penguji.s_setup_jumlah_penguji', $data);
    }

    public function add()
    {
        $data['save'] = 1;
        $data['row'] = null;
        $data['jenjangOptions'] = $this->service->getJenjangOptions();

        return view('setup_jumlah_penguji.f_setup_jumlah_penguji', $data);
    }

    public function view($id)
    {
        $data['row'] = $this->service->get_id($id);
        $data['save'] = 2;
        $data['jenjangOptions'] = $this->service->getJenjangOptions();

        return view('setup_jumlah_penguji.f_setup_jumlah_penguji', $data);
    }

    public function save(Request $request, $save)
    {
        $post = $request->all();

        $ID = $post['ID'] ?? '';
        $JenjangID = $post['JenjangID'] ?? '';
        $JumlahPenguji = $post['JumlahPenguji'] ?? '';

        $input['JenjangID'] = $JenjangID;
        $input['JumlahPenguji'] = $JumlahPenguji;

        $cek = $this->service->findDuplicate($JenjangID, $ID);
        if (!empty($cek)) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            $input['createdAt'] = date('Y-m-d H:i:s');
            $row = $this->service->add($input);

            return response((string) ($row->ID ?? ''));
        }

        if ((string) $save === '2') {
            $this->service->edit($ID, $input);
        }

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        for ($x = 0; $x <= count($checkid) - 1; $x++) {
            log_akses('Hapus', 'Menghapus Data setup_jumlah_penguji Dengan ID ' . $checkid[$x]);
            $this->service->delete($checkid[$x]);

            $html .= '<script>$(".setup_jumlah_penguji_' . $checkid[$x] . '").remove();</script>';
        }

        return $html;
    }
}