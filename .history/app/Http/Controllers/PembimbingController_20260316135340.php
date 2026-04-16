<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PembimbingService;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PembimbingController extends Controller
{
    protected $service;

    public function __construct(PembimbingService $service)
    {
        $this->service = $service;
    }

    /**
     * Migrasi dari: c_pembimbing::__construct() — middleware
     * CI3: cek session, language, cek_level
     */
    public static function middleware(): array
    {
        return [
            'CheckUserSession',
        ];
    }

    /**
     * Migrasi dari: c_pembimbing::index()
     */
    public function index($offset = 0)
    {
        $data['Create'] = cek_level(session('LevelUser'), 'c_pembimbing', 'Create');
        log_akses('View', 'Melihat Daftar Data Pembimbing');
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)

        return view('pembimbingakademik.v_pembimbing', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::search()
     */
    public function search(Request $request, $offset = 0)
    {
        @extract($request->all());

        $ProdiID = $ProdiID ?? '';
        $keyword = $keyword ?? '';

        $limit = 100;
        /*$jml= $this->model->count_all($TahunID,$keyword);*/
        $jml = $this->service->count_all($ProdiID, $keyword, 1);
        $data['offset'] = $offset;

        /*$data['query']=$this->model->get_data($limit,$offset,$TahunID,$keyword);*/
        $data['query'] = $this->service->get_data($limit, $offset, $ProdiID, $keyword, 1);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);
        $data['Update'] = cek_level(session('LevelUser'), 'c_pembimbing', 'Update');
        $data['Delete'] = cek_level(session('LevelUser'), 'c_pembimbing', 'Delete');

        return view('pembimbingakademik.s_pembimbing', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::add()
     */
    public function add()
    {
        $data['save'] = 1;
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)

        return view('pembimbingakademik.f_pembimbing', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::add_student($pemid)
     */
    public function add_student($pemid)
    {
        $data['save'] = 1;
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)
        $data['pembimbing'] = DB::table('pembimbing')->where('approval', 1)->get();
        $data['PembimbingIDactive'] = $pemid;

        return view('pembimbingakademik.f_set_mahasiswa', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::statusbimbingan($pemid)
     */
    public function statusbimbingan($pemid)
    {
        $dos = get_field($pemid, 'pembimbing', "PembimbingID");
        $data['save'] = 1;
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)
        $data['PembimbingIDactive'] = $pemid;
        $data['dsn'] = DB::table('dosen')->where('ID', $dos)->first();
        $data['pemid'] = $pemid;

        return view('pembimbingakademik.f_statusbimbingan', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::search_statusbimbingan()
     */
    public function search_statusbimbingan(Request $request)
    {
        $pemid = $request->input('pemid', '');
        $ProdiID = $request->input('ProdiID', '');
        $KelasID = $request->input('KelasID', '');
        $TahunMasuk = $request->input('TahunMasuk', '');

        $dos = get_field($pemid, 'pembimbing', "PembimbingID");

        $data['query'] = $this->service->get_statusbimbingan($dos, $ProdiID, $KelasID, $TahunMasuk);

        $t = DB::table('tahun')->where('ProsesBuka', '1')->first();
        $data['TahunID'] = $t->ID ?? '';

        return view('pembimbingakademik.s_f_statusbimbingan', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::pdf22()
     */
    public function pdf22(Request $request)
    {
        $pemid = $request->input('pemid', '');
        $ProdiID = $request->input('ProdiID', '');
        $KelasID = $request->input('KelasID', '');
        $TahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');

        $dos = get_field($pemid, 'pembimbing', "PembimbingID");

        $data['query'] = $this->service->get_bimbingan_data($dos, $ProdiID, $KelasID, $TahunMasuk);

        $namadosen = DB::table('dosen')->where('ID', $dos)->get();
        $t = DB::table('tahun')->where('ProsesBuka', '1')->first();

        $data['TahunAktif'] = $t->ID ?? '';
        $data['namadosen'] = $namadosen;
        $data['tahun'] = $t;

        if ($keyword == "listmhskrs") {
            $pdf = Pdf::loadView('pembimbingakademik.p_bimbingankrs', $data);
        } else {
            $pdf = Pdf::loadView('pembimbingakademik.p_bimbingan', $data);
        }

        return $pdf->stream('bimbingan.pdf');
    }

    /**
     * Migrasi dari: c_pembimbing::excel22()
     */
    public function excel22(Request $request)
    {
        $pemid = $request->input('pemid', '');
        $ProdiID = $request->input('ProdiID', '');
        $KelasID = $request->input('KelasID', '');
        $TahunMasuk = $request->input('TahunMasuk', '');
        $keyword = $request->input('keyword', '');

        $dos = get_field($pemid, 'pembimbing', "PembimbingID");

        $data['query'] = $this->service->get_bimbingan_data($dos, $ProdiID, $KelasID, $TahunMasuk, true);
        $data['head'] = "no";

        $namadosen = DB::table('dosen')->where('ID', $dos)->get();
        $t = DB::table('tahun')->where('ProsesBuka', '1')->first();

        $data['TahunAktif'] = $t->ID ?? '';
        $data['namadosen'] = $namadosen;

        if ($keyword == "listmhskrs") {
            $content = view('pembimbingakademik.p_bimbingankrs', $data)->render();
        } else {
            $content = view('pembimbingakademik.p_bimbingan', $data)->render();
        }

        $filename = "data_pembimbing_" . date('d-m-Y') . ".xls";

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Migrasi dari: c_pembimbing::paging()
     */
    public function paging(Request $request, $offset = 0)
    {
        @extract($request->all());

        $keyword = $keyword ?? '';
        $ProdiID = $ProdiID ?? '';
        $ProgramID = $ProgramID ?? '';
        $TahunMasuk = $TahunMasuk ?? '';

        $result = $this->service->get_mahasiswa_belum_set($keyword, $ProdiID, $ProgramID, $TahunMasuk, $offset);

        $jml = $result['jml'];
        $limit = $jml;

        $data['tipe'] = '1';
        $data['offset'] = $offset;
        $data['query'] = $result['query'];
        $data['link'] = load_pagination($jml, $limit, $offset, 'paging', 'filter_mahasiswa');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('pembimbingakademik.s_mahasiswa_pembimbing1', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::paging2()
     */
    public function paging2(Request $request, $offset = 0)
    {
        @extract($request->all());

        $keyword = $keyword ?? '';
        $PembimbingID = $PembimbingID ?? '';

        $limit = 10;
        $result = $this->service->get_mahasiswa_sudah_set($PembimbingID, $keyword, $offset, $limit);

        $jml = $result['jml'];

        $data['tipe'] = '2';
        $data['offset'] = $offset;
        $data['query'] = $result['query'];
        $data['link'] = load_pagination($jml, $limit, $offset, 'paging2', 'filter_mahasiswa2');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('pembimbingakademik.s_mahasiswa_pembimbing1', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::view($id)
     */
    public function view($id)
    {
        $data['row'] = $this->service->get_id($id);
        $data['save'] = 2;
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)

        return view('pembimbingakademik.f_pembimbing', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::save($save)
     */
    public function save(Request $request, $save)
    {
        $this->service->save($save, $request->all());

        return response()->json(['status' => 'success']);
    }

    /**
     * Migrasi dari: c_pembimbing::delete()
     */
    public function delete(Request $request)
    {
        $checkid = $request->input('checkID');

        $this->service->delete_multiple($checkid);

        return response()->json(['status' => 'success']);
    }

    /**
     * Migrasi dari: c_pembimbing::pdf()
     */
    public function pdf(Request $request)
    {
        $keyword = $request->input('keyword', '');

        $data['query'] = $this->service->get_data('', '', $keyword, 1);

        $pdf = Pdf::loadView('pembimbingakademik.p_pembimbing', $data);

        return $pdf->stream('pembimbing.pdf');
    }

    /**
     * Migrasi dari: c_pembimbing::excel()
     */
    public function excel(Request $request)
    {
        $keyword = $request->input('keyword', '');

        $query = $this->service->get_data('', '', '', $keyword, 1);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pembimbing');

        $row_num = 1;

        if (function_exists('cetak_kop_excel')) {
            $row_num = cetak_kop_excel($sheet, 'D', 1);
        }

        $slog_text = __('pembimbing.slog') ? strtoupper(__('pembimbing.slog')) : 'DATA PEMBIMBING';
        $sheet->setCellValue('A' . $row_num, $slog_text);
        $sheet->mergeCells('A' . $row_num . ':D' . $row_num);
        $sheet->getStyle('A' . $row_num)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row_num += 2;

        $start_table_row = $row_num;

        $sheet->setCellValue('A' . $row_num, 'No.');
        $sheet->setCellValue('B' . $row_num, __('pembimbing.NIP') ?: 'NIP');
        $sheet->setCellValue('C' . $row_num, __('pembimbing.Nama') ?: 'Nama');
        $sheet->setCellValue('D' . $row_num, __('pembimbing.Jml') ?: 'Jml');

        $sheet->getStyle('A' . $row_num . ':D' . $row_num)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row_num . ':D' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $row_num . ':D' . $row_num)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFC000');
        $row_num++;

        $no = 1;
        if (!empty($query) && count($query) > 0) {
            foreach ($query as $row) {
                $sheet->setCellValue('A' . $row_num, $no++);

                $dosen = DB::table('dosen')->where('ID', $row->PembimbingID)->first();
                $nip = ($dosen && $dosen->ID == $row->PembimbingID) ? $dosen->NIP : '';

                $sheet->setCellValueExplicit('B' . $row_num, $nip, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

                $sheet->setCellValue('C' . $row_num, $row->Nama ?? '');

                $sql = "SELECT a.ID FROM setpembimbing a, mahasiswa b WHERE a.MhswID=b.ID AND b.StatusMhswID NOT IN ('1','2','4','6','7') AND a.DosenID=? group by a.MhswID order by a.NPM";
                $jml = count(DB::select($sql, [$row->PembimbingID]));

                $sheet->setCellValue('D' . $row_num, $jml);

                $sheet->getStyle('A' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $row_num++;
            }
        } else {
            $sheet->setCellValue('A' . $row_num, 'Tidak ada data');
            $sheet->mergeCells('A' . $row_num . ':D' . $row_num);
            $sheet->getStyle('A' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $row_num++;
        }

        $styleBorder = [
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A' . $start_table_row . ':D' . ($row_num - 1))->applyFromArray($styleBorder);

        foreach (range('A', 'D') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $filename = "data_pembimbing_" . date('d-m-Y') . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $objWriter->save('php://output');
        exit;
    }

    /**
     * Migrasi dari: c_pembimbing::excel_()
     */
    public function excel_(Request $request)
    {
        $keyword = $request->input('keyword', '');

        $data['query'] = $this->service->get_data('', '', $keyword, 1);

        //echo cetak_header_excel();
        $content = view('pembimbingakademik.ex_pembimbing', $data)->render();

        $filename = "data_pembimbing_" . date('d-m-Y') . ".xls";

        return response($content)
            ->header('Pragma', 'public')
            ->header('Expires', '0')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('Content-Transfer-Encoding', 'binary');
    }

    /**
     * Migrasi dari: c_pembimbing::changedosenpembimbing()
     */
    public function changedosenpembimbing(Request $request)
    {
        $PembimbingType = $request->input('PembimbingType', '');

        $dosen = $this->service->get_dosen_by_type($PembimbingType);

        $hasil = '';
        foreach ($dosen as $row) {
            $hasil .= '<option value="' . $row->ID . '">' . $row->Nama . '</option>';
        }

        return $hasil;
    }

    /**
     * Migrasi dari: c_pembimbing::approvalPA()
     */
    public function approvalPA()
    {
        log_akses('View', 'Melihat Daftar Data Draft Pembimbing');
        // CI3: echo create_breadcrumb(); — dihapus sesuai rules (REMOVE CODE)
        $data['Create'] = cek_level(session('LevelUser'), 'c_pembimbing', 'Create');

        return view('draftpembimbing.v_draftpembimbing', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::searchDraftPA()
     */
    public function searchDraftPA(Request $request)
    {
        @extract($request->all());

        $ProdiID = $ProdiID ?? '';
        $keyword = $keyword ?? '';
        $StatusApprove = $StatusApprove ?? '';
        $offset = $offset ?? 0;

        $limit = 100;
        /*$jml= $this->model->count_all($TahunID,$keyword);*/
        $jml = $this->service->count_all($ProdiID, $keyword, $StatusApprove);
        $data['offset'] = $offset;

        /*$data['query']=$this->model->get_data($limit,$offset,$TahunID,$keyword);*/
        $data['query'] = $this->service->get_data($limit, $offset, $ProdiID, $keyword, $StatusApprove);
        $data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
        $data['total_row'] = total_row($jml, $limit, $offset);

        return view('draftpembimbing.s_draftpembimbing', $data);
    }

    /**
     * Migrasi dari: c_pembimbing::changeApproval()
     */
    public function changeApproval(Request $request)
    {
        $ID = $request->input('ID', '');
        $Status = $request->input('Status', '');

        $this->service->changeApproval($ID, $Status);

        return response()->json(['status' => 'success']);
    }

    /**
     * Migrasi dari: c_pembimbing::tools_update_tahun_berlaku()
     */
    public function tools_update_tahun_berlaku()
    {
        // CI3: die('no access');
        return response('no access');

        // Kode berikut dikomentari karena di CI3 juga di-block dengan die('no access')
        // $result = $this->service->tools_update_tahun_berlaku();
        // return response($result);
    }
}
