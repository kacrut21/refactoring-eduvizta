<?php

namespace App\Http\Controllers;

use App\Services\PengumumanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PengumumanController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;
    protected $apiKey;
    protected $packageApp;

    public function __construct(PengumumanService $service)
    {
        $this->service = $service;
        $this->apiKey = 'AAAA7DSP02o:APA91bFB4i2hb2nhjBWo2GRZcvveJCCLR8LbxW0B8WPMZfdSDaygISyvRyriUO3-awryU7509f3nS7pXJ-WIm5MPnO6aXtJ1pcm8RumT4m496IT91f7Ibhx4BJ4iTmN8xnb7NZay2yOB';
        $this->packageApp = 'com.edufecta.mobile';

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_pengumuman', 'Create');
            $this->Update = cek_level($levelUser, 'c_pengumuman', 'Update');
            $this->Delete = cek_level($levelUser, 'c_pengumuman', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Pengumuman');

        return view('pengumuman.v_pengumuman', [
            'Create' => $this->Create,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword);
        $query = $this->service->get_data($limit, $offset, $keyword);

        return view('pengumuman.s_pengumuman', [
            'offset' => $offset,
            'query' => $query,
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('pengumuman.f_pengumuman', [
            'save' => 1,
            'row' => null,
            'tipeuserOptions' => $this->service->get_tipeuser_options(),
        ]);
    }

    public function view($id)
    {
        return view('pengumuman.f_pengumuman', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'tipeuserOptions' => $this->service->get_tipeuser_options(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $id = $request->input('ID');
        $fileLama = $request->input('fileLama');
        $nama = $request->input('Nama');
        $perihal = $request->input('perihal');
        $tanggal = $request->input('Tanggal');
        $fileName = $fileLama;

        $directory = public_path('pengumuman');
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        if ($request->hasFile('File') && $request->file('File')->isValid()) {
            $extension = $request->file('File')->getClientOriginalExtension();
            $slug = strtolower(str_replace(',', '', str_replace(' ', '-', $nama . '-' . $perihal . '-' . $tanggal)));
            $fileName = $extension ? $slug . '.' . $extension : $slug;
            $request->file('File')->move($directory, $fileName);
        }

        $input = [
            'File' => $fileName,
            'perihal' => $perihal,
            'keterangan' => $request->input('keterangan'),
            'Tanggal' => gantitanggal($tanggal),
            'TanggalInput' => gantitanggal(date('d-m-Y')) . ' ' . date('H:i:s'),
            'TanggalExpire' => gantitanggal($request->input('TanggalExpire')),
            'TabelUserID' => $request->input('TabelUserID'),
            'EntityID' => $request->input('EntityID'),
            'Nama' => $nama,
        ];

        $this->sendAnnouncementNotification($input['TabelUserID'], $input['keterangan']);

        if ((string) $save === '1') {
            $this->service->add($input);

            return response('');
        }

        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            $this->service->delete($id);
            $html .= '<script>$(".pengumuman_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);

        $pdf = Pdf::loadView('pengumuman.p_pengumuman', $data);

        return $pdf->stream('pengumuman.pdf');
    }

    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $data['query'] = $this->service->get_data(null, null, $keyword);
        $content = cetak_header_excel() . view('pengumuman.ex_pengumuman', $data)->render();
        $filename = 'data_pengumuman_' . date('d-m-Y') . '.xls';

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    public function sendMessage($userID, $tipe, $pesan)
    {
        if (empty($userID) || empty($tipe)) {
            return response()->json([
                'responseData' => [
                    'results' => [[
                        'status' => 0,
                        'message' => 'Maaf, ID Mahasiswa Atau Tipe User Tidak Boleh Kosong !',
                    ]],
                ],
            ]);
        }

        $getDataUser = $this->service->get_user_by_entity($userID, $tipe);
        if (!$getDataUser || empty($getDataUser->ID)) {
            return response()->json([
                'responseData' => [
                    'results' => [[
                        'status' => 0,
                        'message' => 'Maaf, Pesan Gagal Dikirim !',
                    ]],
                ],
            ]);
        }

        $getDataGCM = $this->service->get_gcm_by_user($getDataUser->ID);
        if (!$getDataGCM || empty($getDataGCM->kode_gcm)) {
            return response()->json([
                'responseData' => [
                    'results' => [[
                        'status' => 0,
                        'message' => 'Maaf, Pesan Gagal Dikirim !',
                    ]],
                ],
            ]);
        }

        sendNotification($getDataGCM->kode_gcm, $this->apiKey, [
            'message' => $pesan,
        ]);

        return response()->json([
            'responseData' => [
                'results' => [[
                    'status' => 1,
                    'message' => 'Pesan, Berhasil Dikirim !',
                ]],
            ],
        ]);
    }

    protected function sendAnnouncementNotification($tabelUserId, $message)
    {
        $title = 'Pengumuman Baru';
        $goto = 'pengumuman';
        $listUser = $this->service->get_data_gcm($tabelUserId);

        if (count($listUser) <= 0) {
            return;
        }

        foreach ($listUser as $row) {
            if (($row->TipeDevice ?? null) == 1) {
                sendNotification($row->KodeGCM, $this->apiKey, [
                    'title' => $title,
                    'message' => $message,
                    'goto' => $goto,
                ]);
            } else {
                $payload = '{"aps":{"alert":{"title":"' . $title . '","body":"' . $message . '","goto":"' . $goto . '"},"badge":0,"sound":"default"}}';
                sendNotificationIos([$row->KodeGCM], $this->packageApp, $payload);
            }
        }
    }
}
