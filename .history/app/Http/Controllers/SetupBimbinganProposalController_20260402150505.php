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
        $limit = 10;
        $total = $this->service->count_all('', '');

        log_akses('View', 'Melihat Setup Bimbingan Proposal');

        return view('setup_bimbingan_proposal.view', [
            'Create' => $this->Create,
            'fakultasOptions' => $this->service->getFakultasOptions(),
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, '', ''),
            'link' => load_pagination($total, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($total, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $fakultasID = $request->input('FakultasID', '');
        $keyword = $request->input('keyword', '');
        $limit = 10;
        $total = $this->service->count_all($fakultasID, $keyword);

        return view('setup_bimbingan_proposal.search', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $fakultasID, $keyword),
            'link' => load_pagination($total, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($total, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function view($prodiID)
    {
        return view('setup_bimbingan_proposal.form', [
            'row' => $this->service->getProdiSetup($prodiID),
            'ProdiID' => $prodiID,
            'save' => 2,
        ]);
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
