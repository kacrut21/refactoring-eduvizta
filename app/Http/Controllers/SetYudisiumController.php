<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Services\SetYudisiumService;

class SetYudisiumController extends Controller
{
    protected $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(SetYudisiumService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);
            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser', '');
            $this->Create = cek_level($levelUser, 'c_set_yudisium', 'Create');
            $this->Update = cek_level($levelUser, 'c_set_yudisium', 'Update');
            $this->Delete = cek_level($levelUser, 'c_set_yudisium', 'Delete');

            return $next($request);
        });
    }

    public function index()
    {
        log_akses('View', 'Melihat Data Set Yudisium');

        $data = [
            'Create'    => $this->Create,
            'dataTahun' => $this->service->getDataTahunSemester(),
            'angkatan'  => $this->service->getDataTahunAngkatan(),
        ];

        return view('set_yudisium.v_set_yudisium', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $TahunMasuk      = $request->input('TahunMasuk', '');
        $TahunID         = $request->input('TahunID', '');
        $ProgramID       = $request->input('ProgramID', '');
        $ProdiID         = $request->input('ProdiID', '');
        $keyword         = $request->input('keyword', '');
        $TanggalYudisium = $request->input('TanggalYudisium', '');
        $NilaiHuruf      = $request->input('NilaiHuruf', '');
        $limit           = $request->input('limit', 10);

        $jml = $this->service->countData($TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $TanggalYudisium, $NilaiHuruf);

        $data = [
            'offset'    => $offset,
            'query'     => $this->service->getData($limit, $offset, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $TanggalYudisium, $NilaiHuruf),
            'link'      => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'TahunID'   => $TahunID,
            'Update'    => $this->Update,
        ];

        return view('set_yudisium.s_set_yudisium', $data);
    }

    public function set_lulus(Request $request)
    {
        $selected         = $request->input('selected', []);
        $status_lulus     = $request->input('status_lulus', 0);
        $tanggal_yudisium = $request->input('tanggal_yudisium', '');
        $userID           = Session::get('UserID');

        $success = $this->service->setLulus($selected, $status_lulus, $tanggal_yudisium, $userID);

        if ($success > 0) {
            return response()->json(['status' => 1, 'message' => 'Data berhasil diproses !.']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Data gagal diproses !.']);
        }
    }

    public function excel(Request $request)
    {
        $TahunMasuk      = $request->input('TahunMasuk', '');
        $TahunID         = $request->input('TahunID', '');
        $ProgramID       = $request->input('ProgramID', '');
        $ProdiID         = $request->input('ProdiID', '');
        $keyword         = $request->input('keyword', '');
        $TanggalYudisium = $request->input('TanggalYudisium', '');
        $NilaiHuruf      = $request->input('NilaiHuruf', '');

        $query = $this->service->getData(10000000, 0, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $TanggalYudisium, $NilaiHuruf);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('List Yudisium');

        $row_num = 1;
        if (function_exists('cetak_kop_phpspreadsheet')) {
            $row_num = cetak_kop_phpspreadsheet($sheet, 'F');
        }

        $sheet->setCellValue('A'.$row_num, 'List Mahasiswa Kelulusan Sidang');
        $sheet->mergeCells('A'.$row_num.':F'.$row_num);
        $sheet->getStyle('A'.$row_num)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A'.$row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row_num += 2;

        $start_table_row = $row_num;
        $headers = ['No', 'NIM', 'Nama Lengkap', 'Prodi', 'Tanggal Yudisium', 'Status Lulus'];
        foreach ($headers as $col => $h) {
            $sheet->setCellValue(chr(65 + $col).$row_num, $h);
        }
        $sheet->getStyle('A'.$row_num.':F'.$row_num)->getFont()->setBold(true);
        $sheet->getStyle('A'.$row_num.':F'.$row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A'.$row_num.':F'.$row_num)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
        $row_num++;

        $no = 0;
        if (!empty($query)) {
            foreach ($query as $row) {
                $sheet->setCellValue('A'.$row_num, ++$no);
                $sheet->setCellValueExplicit('B'.$row_num, $row->NPM ?? '', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue('C'.$row_num, $row->Nama ?? '');
                $sheet->setCellValue('D'.$row_num, $row->NamaProdi ?? '');
                $tgl_yudisium = (function_exists('tgl') && !empty($row->TanggalYudisium)) ? tgl($row->TanggalYudisium, '02') : ($row->TanggalYudisium ?? '');
                $sheet->setCellValue('E'.$row_num, $tgl_yudisium);

                $status_lulus = 'Belum Diset';
                if (isset($row->LulusSidang)) {
                    if ($row->LulusSidang == 1) $status_lulus = 'Lulus';
                    elseif ($row->LulusSidang == 2) $status_lulus = 'Tidak Lulus';
                }
                $sheet->setCellValue('F'.$row_num, $status_lulus);
                $row_num++;
            }
        } else {
            $sheet->setCellValue('A'.$row_num, 'Tidak ada data');
            $sheet->mergeCells('A'.$row_num.':F'.$row_num);
            $row_num++;
        }

        $sheet->getStyle('A'.$start_table_row.':F'.($row_num-1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ]);
        foreach (range('A', 'F') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        while (ob_get_level() > 0) { ob_end_clean(); }
        $filename = "data_mahasiswa_kelulusan_sidang_" . date('d-m-Y') . ".xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $objWriter->save('php://output');
        exit;
    }

    public function excel_format2(Request $request)
    {
        $TahunMasuk      = $request->input('TahunMasuk', '');
        $TahunID         = $request->input('TahunID', '');
        $ProgramID       = $request->input('ProgramID', '');
        $ProdiID         = $request->input('ProdiID', '');
        $keyword         = $request->input('keyword', '');
        $TanggalYudisium = $request->input('TanggalYudisium', '');
        $NilaiHuruf      = $request->input('NilaiHuruf', '');

        $query = $this->service->getData(10000000, 0, $TahunMasuk, $TahunID, $ProgramID, $ProdiID, $keyword, $TanggalYudisium, $NilaiHuruf);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Yudisium Format 2');

        $row_num = 1;
        if (function_exists('cetak_kop_phpspreadsheet')) {
            $row_num = cetak_kop_phpspreadsheet($sheet, 'K');
        }

        $sheet->setCellValue('A'.$row_num, 'List Mahasiswa Kelulusan Sidang');
        $sheet->mergeCells('A'.$row_num.':K'.$row_num);
        $sheet->getStyle('A'.$row_num)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A'.$row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row_num += 2;

        $start_table_row = $row_num;
        $headers = ['No', 'NIM', 'Nama Lengkap', 'Tempat, Tanggal Lahir', 'Prodi', 'HP', 'Judul', 'Nilai Akhir', 'Nilai Huruf', 'Tanggal Yudisium', 'Status Lulus'];
        foreach ($headers as $col => $h) {
            $sheet->setCellValue(chr(65 + $col).$row_num, $h);
        }
        $sheet->getStyle('A'.$row_num.':K'.$row_num)->getFont()->setBold(true);
        $sheet->getStyle('A'.$row_num.':K'.$row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A'.$row_num.':K'.$row_num)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
        $row_num++;

        $no = 0;
        if (!empty($query)) {
            foreach ($query as $row) {
                $sheet->setCellValue('A'.$row_num, ++$no);
                $sheet->setCellValueExplicit('B'.$row_num, $row->NPM ?? '', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue('C'.$row_num, $row->Nama ?? '');
                $ttl = (function_exists('tgl') && !empty($row->TanggalLahir))
                    ? ($row->TempatLahir ?? '') . ', ' . tgl($row->TanggalLahir, '02')
                    : ($row->TempatLahir ?? '') . ', ' . ($row->TanggalLahir ?? '');
                $sheet->setCellValue('D'.$row_num, $ttl);
                $sheet->setCellValue('E'.$row_num, $row->NamaProdi ?? '');
                $sheet->setCellValueExplicit('F'.$row_num, $row->HP ?? '', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue('G'.$row_num, $row->Judul ?? '');
                $sheet->setCellValue('H'.$row_num, $row->NilaiAkhir ?? '');
                $sheet->setCellValue('I'.$row_num, $row->NilaiHuruf ?? '');
                $tgl_yudisium = (function_exists('tgl') && !empty($row->TanggalYudisium)) ? tgl($row->TanggalYudisium, '02') : ($row->TanggalYudisium ?? '');
                $sheet->setCellValue('J'.$row_num, $tgl_yudisium);

                $status_lulus = 'Belum Diset';
                if (isset($row->LulusSidang)) {
                    if ($row->LulusSidang == 1) $status_lulus = 'Lulus';
                    elseif ($row->LulusSidang == 2) $status_lulus = 'Tidak Lulus';
                }
                $sheet->setCellValue('K'.$row_num, $status_lulus);
                $row_num++;
            }
        } else {
            $sheet->setCellValue('A'.$row_num, 'Tidak ada data');
            $sheet->mergeCells('A'.$row_num.':K'.$row_num);
            $row_num++;
        }

        $sheet->getStyle('A'.$start_table_row.':K'.($row_num-1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ]);
        foreach (range('A', 'K') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        while (ob_get_level() > 0) { ob_end_clean(); }
        $filename = "data_mahasiswa_kelulusan_sidang_" . date('d-m-Y') . ".xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $objWriter->save('php://output');
        exit;
    }

    public function simpan_skl(Request $request)
    {
        $ID = $request->input('ID');
        $NoSurat = $request->input('NoSurat');
        $TanggalSurat = $request->input('TanggalSurat');

        $this->service->simpanSkl($ID, $NoSurat, $TanggalSurat);
        return response('success');
    }

    public function cetak_skl(Request $request)
    {
        $ID = $request->input('ID');
        $TanggalSurat = $request->input('TanggalSurat');
        $NoSurat = $request->input('NoSurat');

        $this->service->simpanSkl($ID, $NoSurat, $TanggalSurat);

        $skripsi = DB::table('skripsi')->where('ID', $ID)->first();
        $mahasiswa = DB::table('mahasiswa')->where('ID', $skripsi->MhswID ?? 0)->first();
        $mahasiswa_wilayah = function_exists('get_wilayah') ? get_wilayah($mahasiswa->KecamatanID ?? 0) : null;

        $data = [
            'skripsi' => $skripsi,
            'mahasiswa' => $mahasiswa,
            'mahasiswa_wilayah' => $mahasiswa_wilayah,
        ];

        $content = view('set_yudisium.p_skl', $data)->render();
        $pdf = new \Chtml2pdf();
        $pdf->cetak('P', 'A4', $content, 'SKL_Mahasiswa_' . ($skripsi->NIM ?? ''));
    }
}
