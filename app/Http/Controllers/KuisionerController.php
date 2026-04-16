<?php

namespace App\Http\Controllers;

use App\Services\KuisionerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class KuisionerController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    protected $jenis = [
        0 => 'Pilih',
        1 => 'Essay'
    ];

    public function __construct(KuisionerService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_kuisioner', 'Create');
            $this->Update = cek_level($levelUser, 'c_kuisioner', 'Update');
            $this->Delete = cek_level($levelUser, 'c_kuisioner', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Daftar Data m_kuisioner');

        $data['Create'] = $this->Create;
        $data['tipe'] = $this->service->getTipeKategori();
        $data['jenis'] = $this->jenis;

        // Mendapatkan kategori default (dosen) seperti di CI3 __construct
        $kategoriDosen = $this->service->getKategoriByType('dosen');
        $getKategori = [];
        foreach ($kategoriDosen as $rew) {
            $getKategori[$rew['ID']] = $rew['Nama'];
        }
        $data['kategori'] = $getKategori;

        return view('kuisioner.v_kuisioner_master', $data);
    }

    public function searchDataMaster(Request $request)
    {
        $post = $request->all();
        $kategori = $post['kategori'] ?? '';
        $jenisIdx = $post['jenis'] ?? '';
        $jenis = $this->jenis[$jenisIdx] ?? '';
        $tipe = $post['groupKategori'] ?? '';
        $keyword = $post['keyword'] ?? '';
        $newLimit = $post['limit'] ?? '';

        $offset = 0;
        $jumlah = $this->service->countDataMaster($kategori, $jenis, $tipe, $keyword);
        $limit = (!empty($newLimit) ? (20 + (int)$newLimit) : 20);
        
        $data['limit'] = ($limit < $jumlah ? $limit : $jumlah);
        $data['jumlah'] = $jumlah;
        $data['keyword'] = $keyword;
        $data['query'] = $this->service->getDataMaster($kategori, $jenis, $tipe, $keyword, $limit, $offset);
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('kuisioner.s_kuisioner_master', $data);
    }

    public function changeKategori(Request $request)
    {
        $tipe = $request->input('grupKategori');
        $dataKategori = $this->service->getKategoriByType($tipe);

        $results = [];
        foreach ($dataKategori as $row) {
            $results[] = [
                'id' => $row['ID'],
                'nama' => $row['Nama']
            ];
        }

        return response()->json($results);
    }

    public function addDataMaster()
    {
        $data['save'] = 1;
        $data['judul'] = 'Tambah';
        
        $kategoriDosen = $this->service->getKategoriByType('dosen');
        $getKategori = [];
        foreach ($kategoriDosen as $rew) {
            $getKategori[$rew['ID']] = $rew['Nama'];
        }
        
        $data['kategori'] = $getKategori;
        $data['jenis'] = $this->jenis;
        $data['tipe'] = $this->service->getTipeKategori();

        return view('kuisioner.f_kuisioner_master', $data);
    }

    public function viewDataMaster($id, $groupKategori)
    {
        $where = ['ID' => $id];
        $data['row'] = $this->service->getBy($where, 'm_kuisioner', 1);
        $data['save'] = 2;
        $data['slog'] = 'Lihat Data Modul Master Kuisioner';
        $data['judul'] = 'Edit';
        $data['groupKategori'] = urldecode($groupKategori);
        $data['jenis'] = $this->jenis;
        $data['tipe'] = $this->service->getTipeKategori();

        return view('kuisioner.f_kuisioner_master', $data);
    }

    public function saveDataMaster(Request $request, $jenis)
    {
        $idData = $request->input('id');
        $pernyataan = $request->input('pernyataan');
        
        $data = [
            'Pernyataan' => $pernyataan,
            'Statement' => $request->input('statement'),
            'KategoriKuisionerID' => $request->input('kategori'),
            'ProdiID' => $request->input('ProdiID'),
            'TipeQuis' => $this->jenis[$request->input('jenis')] ?? 'Pilih',
        ];

        if ((string)$jenis === '1') {
            $maxUrut = $this->service->getDataMax(null, 'Urut', 'm_kuisioner');
            $data['Urut'] = ($maxUrut->Data ? $maxUrut->Data : 0) + 1;

            $totalInsert = $this->service->add('m_kuisioner', $data);
            if (!empty($totalInsert) && $totalInsert > 0) {
                log_akses('Tambah', 'Menambah Data m_kuisioner Dengan Pernyataan ' . $pernyataan);
                $notif['status'] = true;
                $notif['message'] = 'Data dengan id : ' . $totalInsert . ' Berhasil Ditambah !';
            } else {
                $notif['status'] = false;
                $notif['message'] = 'Data Gagal Ditambah !';
            }
        } else if ((string)$jenis === '2') {
            $where = ['ID' => $idData];
            $cekData = $this->service->getBy($where, 'm_kuisioner', 1);

            if (!empty($cekData->ID)) {
                log_akses('Ubah', 'Mengubah Data m_kuisioner Dengan Pernyataan ' . $pernyataan);
                $this->service->edit($where, 'm_kuisioner', $data);

                $notif['status'] = true;
                $notif['message'] = 'Data dengan id : ' . $idData . ' Berhasil Diupdate !';
            } else {
                $notif['status'] = false;
                $notif['message'] = 'Data dengan id : ' . $idData . ' Gagal Diupdate !';
            }
        }

        return response()->json($notif);
    }

    public function deleteDataMaster(Request $request)
    {
        $idData = $request->input('checkID', []);
        $notif = [];

        foreach ($idData as $id) {
            log_akses('Hapus', 'Menghapus Data m_kuisioner Dengan id : ' . $id);
            $where = ['ID' => $id];
            $this->service->delete($where, 'm_kuisioner');
            $notif[] = $id;
        }

        return response()->json($notif);
    }

    // --- KATEGORI KUISIONER ---

    public function kategori()
    {
        log_akses('View', 'Melihat Daftar Data Kategori Kuisioner');

        $data['Create'] = $this->Create;
        $data['tipe'] = $this->service->getTipeKategori();

        return view('kuisioner.v_kategori_kuisioner', $data);
    }

    public function searchDataKategori(Request $request)
    {
        $post = $request->all();
        $tipe = $post['tipe'] ?? '';
        $keyword = $post['keyword'] ?? '';
        $newLimit = $post['limit'] ?? '';

        $offset = 0;
        $jumlah = $this->service->countDataKategori($tipe, $keyword);
        $limit = (!empty($newLimit) ? (20 + (int)$newLimit) : 20);
        
        $data['limit'] = ($limit < $jumlah ? $limit : $jumlah);
        $data['jumlah'] = $jumlah;
        $data['keyword'] = $keyword;
        $data['query'] = $this->service->getDataKategori($tipe, $keyword, $limit, $offset);
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('kuisioner.s_kategori_kuisioner', $data);
    }

    public function addDataKategori()
    {
        $data['save'] = 1;
        $data['judul'] = 'Tambah';
        $data['tipe'] = $this->service->getTipeKategori();

        return view('kuisioner.f_kategori_kuisioner', $data);
    }

    public function viewDataKategori($id)
    {
        $where = ['ID' => $id];
        $data['row'] = $this->service->getBy($where, 'kategori_kuisioner', 1);
        $data['save'] = 2;
        $data['judul'] = 'Edit';
        $data['tipe'] = $this->service->getTipeKategori();

        return view('kuisioner.f_kategori_kuisioner', $data);
    }

    public function saveDataKategori(Request $request, $jenis)
    {
        $idData = $request->input('id');
        $nama = $request->input('nama');
        
        $data = [
            'Nama' => $nama,
            'Tipe' => $request->input('tipe'),
        ];

        if ((string)$jenis === '1') {
            $maxUrut = $this->service->getDataMax(['Tipe' => $data['Tipe']], 'Urut', 'kategori_kuisioner');
            $data['Urut'] = ($maxUrut->Data ? $maxUrut->Data : 0) + 1;

            $totalInsert = $this->service->add('kategori_kuisioner', $data);
            if (!empty($totalInsert) && $totalInsert > 0) {
                log_akses('Tambah', 'Menambah Data kategori_kuisioner Dengan Nama ' . $nama);
                $notif['status'] = true;
                $notif['message'] = 'Data dengan id : ' . $totalInsert . ' Berhasil Ditambah !';
            } else {
                $notif['status'] = false;
                $notif['message'] = 'Data Gagal Ditambah !';
            }
        } else if ((string)$jenis === '2') {
            $where = ['ID' => $idData];
            $cekData = $this->service->getBy($where, 'kategori_kuisioner', 1);

            if (!empty($cekData->ID)) {
                log_akses('Ubah', 'Mengubah Data kategori_kuisioner Dengan Nama ' . $nama);
                $this->service->edit($where, 'kategori_kuisioner', $data);

                $notif['status'] = true;
                $notif['message'] = 'Data dengan id : ' . $idData . ' Berhasil Diupdate !';
            } else {
                $notif['status'] = false;
                $notif['message'] = 'Data dengan id : ' . $idData . ' Gagal Diupdate !';
            }
        }

        return response()->json($notif);
    }

    public function deleteDataKategori(Request $request)
    {
        $idData = $request->input('checkID', []);
        $notif = [];

        foreach ($idData as $id) {
            log_akses('Hapus', 'Menghapus Data kategori_kuisioner Dengan id : ' . $id);
            $where = ['ID' => $id];
            $this->service->delete($where, 'kategori_kuisioner');
            $notif[] = $id;
        }

        return response()->json($notif);
    }

    // --- TIPE KATEGORI KUISIONER ---

    public function tipe_kategori()
    {
        log_akses('View', 'Melihat Daftar Data Tipe Kategori Kuisioner');

        $data['Create'] = $this->Create;

        return view('kuisioner.v_tipe_kategori_kuisioner', $data);
    }

    public function searchDataTipeKategori(Request $request)
    {
        $post = $request->all();
        $keyword = $post['keyword'] ?? '';
        $newLimit = $post['limit'] ?? '';

        $offset = 0;
        $jumlah = $this->service->countDataTipeKategori($keyword);
        $limit = (!empty($newLimit) ? (20 + (int)$newLimit) : 20);
        
        $data['limit'] = ($limit < $jumlah ? $limit : $jumlah);
        $data['jumlah'] = $jumlah;
        $data['keyword'] = $keyword;
        $data['query'] = $this->service->getDataTipeKategori($keyword, $limit, $offset);
        $data['total_row'] = total_row($jumlah, $limit, $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('kuisioner.s_tipe_kategori_kuisioner', $data);
    }

    public function addDataTipeKategori()
    {
        $data['save'] = 1;
        $data['judul'] = 'Tambah';
        $data['row'] = null;
        $data['checkbox_on'] = 0;

        return view('kuisioner.f_tipe_kategori_kuisioner', $data);
    }

    public function viewDataTipeKategori($id)
    {
        $where = ['ID' => $id];
        $row = $this->service->getBy($where, 'tipe_kategori_kuisioner', 1);
        
        if ($row) {
            $row->kategori = $this->service->cekRelasiTipeKategori($row->Kode);
        }

        $data['row'] = $row;
        $data['save'] = 2;
        $data['judul'] = 'Edit';
        $data['checkbox_on'] = (!empty($row->Keterangan) && $row->Keterangan !== '[]') ? 1 : 0;

        return view('kuisioner.f_tipe_kategori_kuisioner', $data);
    }

    public function saveDataTipeKategori(Request $request, $jenis)
    {
        $idData = $request->input('id');
        $nama = $request->input('Nama');
        $kode = $request->input('Kode');
        
        $keteranganSkala = $request->input('KeteranganSkala', []);
        $keteranganJson = '[]';
        if (!empty($keteranganSkala)) {
            $tempKeterangan = [];
            $i = 1;
            foreach ($keteranganSkala as $val) {
                $tempKeterangan[$i] = $val;
                $i++;
            }
            $keteranganJson = json_encode($tempKeterangan);
        }

        $data = [
            'Kode' => $kode,
            'Nama' => $nama,
            'Skala' => $request->input('Skala'),
            'Keterangan' => $keteranganJson,
        ];

        if ((string)$jenis === '1') {
            $totalInsert = $this->service->add('tipe_kategori_kuisioner', $data);
            if (!empty($totalInsert) && $totalInsert > 0) {
                log_akses('Tambah', 'Menambah Data tipe_kategori_kuisioner Dengan Nama ' . $nama);
                $notif['status'] = true;
                $notif['message'] = 'Data dengan id : ' . $totalInsert . ' Berhasil Ditambah !';
            } else {
                $notif['status'] = false;
                $notif['message'] = 'Data Gagal Ditambah !';
            }
        } else if ((string)$jenis === '2') {
            $where = ['ID' => $idData];
            $cekData = $this->service->getBy($where, 'tipe_kategori_kuisioner', 1);

            if (!empty($cekData->ID)) {
                log_akses('Ubah', 'Mengubah Data tipe_kategori_kuisioner Dengan Nama ' . $nama);
                $this->service->edit($where, 'tipe_kategori_kuisioner', $data);

                $notif['status'] = true;
                $notif['message'] = 'Data dengan id : ' . $idData . ' Berhasil Diupdate !';
            } else {
                $notif['status'] = false;
                $notif['message'] = 'Data dengan id : ' . $idData . ' Gagal Diupdate !';
            }
        }

        return response()->json($notif);
    }

    public function deleteDataTipeKategori(Request $request)
    {
        $idData = $request->input('checkID', []);
        $notif = [];

        foreach ($idData as $id) {
            log_akses('Hapus', 'Menghapus Data tipe_kategori_kuisioner Dengan id : ' . $id);
            $where = ['ID' => $id];
            $this->service->delete($where, 'tipe_kategori_kuisioner');
            $notif[] = $id;
        }

        return response()->json($notif);
    }

    public function cetakDataTipeKategoriPdf(Request $request)
    {
        $keyword = $request->query('keyword');

        $data['query'] = $this->service->getDataTipeKategori($keyword, null, null);

        $pdf = Pdf::loadView('kuisioner.p_tipe_kategori_kuisioner', $data);
        return $pdf->stream('data_tipe_kategori_kuisioner.pdf');
    }

    public function cetakDataTipeKategoriExcel(Request $request)
    {
        $filename = "data_tipe_kategori_kuisioner_" . date('d-m-Y') . ".xls";
        
        $keyword = $request->query('keyword');

        $data['query'] = $this->service->getDataTipeKategori($keyword, null, null);

        $content = view('kuisioner.ex_tipe_kategori_kuisioner', $data)->render();

        return response($content)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0');
    }

    public function cetakDataKategoriPdf(Request $request)
    {
        $tipe = $request->query('tipe');
        $keyword = $request->query('keyword');

        $data['query'] = $this->service->getDataKategori($tipe, $keyword, null, null);

        $pdf = Pdf::loadView('kuisioner.p_kategori_kuisioner', $data);
        return $pdf->stream('data_kategori_kuisioner.pdf');
    }

    public function cetakDataKategoriExcel(Request $request)
    {
        $filename = "data_kategori_kuisioner_" . date('d-m-Y') . ".xls";
        
        $tipe = $request->query('tipe');
        $keyword = $request->query('keyword');

        $data['query'] = $this->service->getDataKategori($tipe, $keyword, null, null);

        $content = view('kuisioner.ex_kategori_kuisioner', $data)->render();

        return response($content)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0');
    }

    public function cetakDataMasterPdf(Request $request)
    {
        $kategori = $request->query('kategori');
        $jenisIdx = $request->query('jenis');
        $jenis = $this->jenis[$jenisIdx] ?? '';
        $keyword = $request->query('keyword');
        $groupKategori = $request->query('groupKategori');

        $data['query'] = $this->service->getDataMaster($kategori, $jenis, $groupKategori, $keyword, null, null);

        $pdf = Pdf::loadView('kuisioner.p_kuisioner_master', $data);
        return $pdf->stream('data_master_kuisioner.pdf');
    }

    public function cetakDataMasterExcel(Request $request)
    {
        $filename = "data_master_kuisioner_" . date('d-m-Y') . ".xls";
        
        $kategori = $request->query('kategori');
        $jenisIdx = $request->query('jenis');
        $jenis = $this->jenis[$jenisIdx] ?? '';
        $keyword = $request->query('keyword');
        $groupKategori = $request->query('groupKategori');

        $data['query'] = $this->service->getDataMaster($kategori, $jenis, $groupKategori, $keyword, null, null);

        $content = view('kuisioner.ex_kuisioner_master', $data)->render();

        return response($content)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0');
    }
}
