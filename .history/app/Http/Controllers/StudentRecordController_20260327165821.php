<?php

namespace App\Http\Controllers;

use App\Services\StudentRecordService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class StudentRecordController extends Controller
{
    protected StudentRecordService $service;
    public $Create;
    public $Update;
    public $Delete;

    public function __construct(StudentRecordService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language', $request->cookie('language'));

            if (!$lang) {
                $lang = 'indonesia';
                Session::put('language', $lang);
            }

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_student_record', 'Create');
            $this->Update = cek_level($levelUser, 'c_student_record', 'Update');
            $this->Delete = cek_level($levelUser, 'c_student_record', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        $data = $this->service->getIndexData();
        $data['Create'] = $this->Create;

        log_akses('View', 'Melihat Daftar Data Student Record', 'Student Record');

        return view('student_record.v_mahasiswa', $data);
    }

    public function search(Request $request, $offset = 0)
    {
        $data = $this->service->search($request->all(), (int) $offset);
        $data['Update'] = $this->Update;
        $data['Delete'] = $this->Delete;

        return view('student_record.s_mahasiswa', $data);
    }

    public function disetujui($mhswID, $approval)
    {
        $data = $this->service->getDisetujuiViewData($mhswID, $approval);

        return view('student_record.enrollment.v_enrollment', $data);
    }

    public function s_disetujui(Request $request)
    {
        $data = $this->service->getSDisetujuiData(
            $request->input('MhswID'),
            $request->input('TahunID'),
            $request->input('Approval')
        );

        return view('student_record.enrollment.s_enrollment', $data);
    }

    public function pelanggaran($MhswID)
    {
        $data = $this->service->getPelanggaranViewData($MhswID);

        return view('student_record.pelanggaran.v_pelanggaran', $data);
    }

    public function s_pelanggaran(Request $request)
    {
        return response()->json($this->service->getSPelanggaranData(
            $request->input('MhswID'),
            $request->input('TahunID')
        ));
    }

    public function hasilstudi($IDMhsw = '')
    {
        $data = $this->service->getHasilStudiViewData($IDMhsw);

        return view('student_record.hasilstudi.v_khs', $data);
    }

    public function transkrip($MhswID)
    {
        $data = $this->service->getTranskripViewData($MhswID);

        return view('student_record.transkrip.v_transkrip', $data);
    }

    public function s_hasilstudi(Request $request)
    {
        $data = $this->service->getSHasilStudiData(
            $request->input('MhswID'),
            $request->input('TahunID')
        );

        return view('student_record.hasilstudi.s_khs', $data);
    }

    public function kehadiran($MhswID)
    {
        $data = $this->service->getKehadiranViewData($MhswID);

        return view('student_record.kehadiran.v_kehadiran', $data);
    }

    public function s_kehadiran(Request $request)
    {
        $data = $this->service->getSKehadiranData(
            $request->input('MhswID'),
            $request->input('TahunID')
        );

        return view('student_record.kehadiran.s_kehadiran', $data);
    }

    public function detail_kehadiran($MhswID, $JadwalID)
    {
        $data = $this->service->getDetailKehadiranData($MhswID, $JadwalID);

        return view('student_record.kehadiran.detail_kehadiran', $data);
    }

    public function ipk($mhswID)
    {
        $data = $this->service->getIpkChartData($mhswID);

        return view('student_record.ipk-chart', $data);
    }

    public function pembayaran($MhswID)
    {
        $data = $this->service->getPembayaranViewData($MhswID);

        return view('student_record.pembayaran.v_pembayaran', $data);
    }

    public function assesment($MhswID)
    {
        $data = $this->service->getAssesmentViewData($MhswID);

        return view('student_record.assesment.v_assesment', $data);
    }

    public function s_assesment(Request $request)
    {
        $data = $this->service->getSAssesmentData(
            $request->input('MhswID'),
            $request->input('TahunID')
        );

        return view('student_record.assesment.s_assesment', $data);
    }

    public function rekap_kehadiran($MhswID)
    {
        $data = $this->service->getRekapKehadiranViewData($MhswID);

        return view('student_record.rekap_kehadiran.v_rekap_kehadiran', $data);
    }

    public function get_data_jadwal_kehadiran_mhsw($mhswID, $tahunID, $jadwalID = '')
    {
        return $this->service->getDataJadwalKehadiranMhsw($mhswID, $tahunID, $jadwalID);
    }

    public function s_rekap_kehadiran(Request $request)
    {
        $data = $this->service->getSRekapKehadiranData(
            $request->input('MhswID'),
            $request->input('TahunID')
        );

        return view('student_record.rekap_kehadiran.s_rekap_kehadiran', $data);
    }

    public function tagihan($MhswID)
    {
        $data = $this->service->getTagihanViewData($MhswID);

        return view('student_record.tagihan.v_tagihan', $data);
    }

    public function s_tagihan(Request $request)
    {
        $data = $this->service->getSTagihanData(
            $request->input('MhswID'),
            $request->input('TahunID')
        );

        return view('student_record.tagihan.s_tagihan', $data);
    }

    public function kwitansi(Request $request)
    {
        $data = $this->service->getKwitansiData(
            (array) $request->input('checkID', []),
            $request->input('npm')
        );

        return Pdf::loadView('student_record.tagihan.p_kwitansi', $data)
            ->setPaper('a4', 'portrait')
            ->stream('kwitansi_' . ($request->input('npm') ?: 'student') . '.pdf');
    }

    public function kirim_sp(Request $request)
    {
        return response((string) $this->service->kirimSp($request->all()));
    }

    public function RiwayatSP($MhswID)
    {
        $data = $this->service->getRiwayatSpViewData($MhswID);

        return view('student_record.riwayat_sp', $data);
    }

    public function riwayat_sp(Request $request)
    {
        return response()->json($this->service->getRiwayatSpData(
            $request->input('MhswID'),
            $request->input('TahunID')
        ));
    }

    public function cetakSP($MhswID, $ID)
    {
        $data = $this->service->getCetakSpData($MhswID, $ID);

        return Pdf::loadView('student_record.SP_Mahasiswa', $data)
            ->setPaper('a4', 'portrait')
            ->stream('Surat_Peringatan_' . ($data['SP']->SP ?? '') . '_' . ($data['Mahasiswa']->NPM ?? 'student') . '.pdf');
    }

    public function list_diskon(Request $request)
    {
        return response($this->service->getListDiskonOptions($request->input('ProdiID', '')));
    }

    public function pdf(Request $request)
    {
        $data = $this->service->getPdfData($request->all());

        return Pdf::loadView('student_record.p_mahasiswa', $data)
            ->setPaper('a4', 'portrait')
            ->stream('student_record.pdf');
    }

    public function excel_()
    {
        return $this->excel(request());
    }

    public function excel(Request $request)
    {
        $data = $this->service->getExcelData($request->all());
        $spreadsheet = new Spreadsheet();
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Student Record');
        $rowNum = 1;

        if (function_exists('cetak_kop_phpspreadsheet')) {
            $rowNum = cetak_kop_phpspreadsheet($sheet, 'F');
        }

        $sheet->setCellValue('A' . $rowNum, strtoupper(__('mahasiswa.slog')));
        $sheet->mergeCells('A' . $rowNum . ':F' . $rowNum);
        $sheet->getStyle('A' . $rowNum)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $rowNum += 2;
        $startTableRow = $rowNum;

        $sheet->fromArray(['No.', __('mahasiswa.NPM'), __('mahasiswa.Nama'), __('mahasiswa.StatusMhswID'), 'IPK', 'FRS'], null, 'A' . $rowNum);
        $sheet->getStyle('A' . $rowNum . ':F' . $rowNum)->getFont()->setBold(true);
        $sheet->getStyle('A' . $rowNum . ':F' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $rowNum . ':F' . $rowNum)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFC000');
        $rowNum++;

        $no = 1;
        foreach ($data['query'] as $row) {
            $sheet->setCellValue('A' . $rowNum, $no++);
            $sheet->setCellValueExplicit('B' . $rowNum, $row->NPM ?? '', DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $rowNum, $row->Nama ?? '');
            $sheet->setCellValue('D' . $rowNum, get_field($row->StatusMhswID ?? '', 'statusmahasiswa'));
            $sheet->setCellValue('E' . $rowNum, $row->current_ipk ?? '-');
            $sheet->setCellValue('F' . $rowNum, $row->frs_summary ?? '');
            $sheet->getStyle('F' . $rowNum)->getAlignment()->setWrapText(true);
            $rowNum++;
        }

        if (count($data['query']) === 0) {
            $sheet->setCellValue('A' . $rowNum, 'Tidak ada data');
            $sheet->mergeCells('A' . $rowNum . ':F' . $rowNum);
            $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $rowNum++;
        }

        $sheet->getStyle('A' . $startTableRow . ':F' . ($rowNum - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        foreach (range('A', 'F') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
        }, 'data_student_record_' . date('d-m-Y') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
