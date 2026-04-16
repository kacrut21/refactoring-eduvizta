<?php

namespace App\Http\Controllers;

use App\Services\SetupBimbinganProposalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetupBimbinganProposalController extends Controller
{
    public $Create;
    public $Update;
    public $Delete;
    protected string $jenisSetup = 'Tugas Akhir';
    protected SetupBimbinganProposalService $service;

    public function __construct(SetupBimbinganProposalService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_setup_bimbingan_proposal', 'Create');
            $this->Update = cek_level($levelUser, 'c_setup_bimbingan_proposal', 'Update');
            $this->Delete = cek_level($levelUser, 'c_setup_bimbingan_proposal', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data['Create'] = $this->Create;
        $data['fakultasOptions'] = $this->service->getFakultasOptions();

        return view('setup_bimbingan_proposal.v_setup_bimbingan_proposal', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $fakultasID = $request->input('FakultasID', '');
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $jml = $this->service->count_all($this->jenisSetup, $fakultasID, $keyword);

        $data['offset'] = $offset;
        $data['query'] = $this->service->get_data($limit, $offset, $this->jenisSetup, $fakultasID, $keyword);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = $this->Update;

        return view('setup_bimbingan_proposal.s_setup_bimbingan_proposal', $data);
    }

    public function view($prodiID)
    {
        $data['row'] = $this->service->getProdiSetup($prodiID);
        $data['ProdiID'] = $prodiID;
        $data['save'] = 2;

        return view('setup_bimbingan_proposal.f_setup_bimbingan_proposal', $data);
    }

    public function save(Request $request, $save)
    {
        $post = $request->all();
        $prodiID = $post['ID'] ?? '';
        $jumlahPembimbing = $post['JumlahPembimbing'] ?? '';
        $minBimbingan = $post['MinBimbingan'] ?? '';

        $arrInput = [
            'ProdiID' => $prodiID,
            'JumlahPembimbing' => $jumlahPembimbing,
            'MinBimbingan' => $minBimbingan,
            'LastUpdateBy' => Session::get('UserID'),
        ];

        $prodi = get_id($prodiID, 'programstudi');
        $status = false;

        if (!empty($prodi?->ID)) {
            if (!$this->service->setupExists($prodiID)) {
                $status = true;
                $arrInput['CreatedAt'] = date('Y-m-d H:i:s');
                $this->service->insertSetup($arrInput);
                log_akses(
                    'Tambah',
                    'Menambahkan Data Minimal Bimbingan ' . $minBimbingan .
                    ' jumlah pembimbing ' . $jumlahPembimbing .
                    ' untuk prodi ' . $prodiID .
                    ' oleh UserID ' . $arrInput['LastUpdateBy'],
                    1,
                    'rencanastudi'
                );
            } else {
                $status = true;
                $this->service->updateSetup($prodiID, $arrInput);
                log_akses(
                    'Ubah',
                    'Mengubah Data Minimal Bimbingan ' . $minBimbingan .
                    ' jumlah pembimbing ' . $jumlahPembimbing .
                    ' untuk prodi ' . $prodiID .
                    ' oleh UserID ' . $arrInput['LastUpdateBy'],
                    1,
                    'rencanastudi'
                );
            }
        }

        return response()->json(['status' => $status]);
    }
}
