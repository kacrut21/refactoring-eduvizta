<?php

namespace App\Http\Controllers;

use App\Services\CekAmbilKrsSkripsiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CekAmbilKrsSkripsiController extends Controller
{
    protected CekAmbilKrsSkripsiService $service;
    public $Create;
    public $Update;
    public $Delete;
    protected string $jenis = 'Skripsi';

    public function __construct(CekAmbilKrsSkripsiService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            $lang = Session::get('language') ?: request()->cookie('language', 'indonesia');
            Session::put('language', $lang);

            $locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
            app()->setLocale($locale);

            $levelUser = Session::get('LevelUser');
            $this->Create = cek_level($levelUser, 'c_cek_ambil_krs_skripsi', 'Create');
            $this->Update = cek_level($levelUser, 'c_cek_ambil_krs_skripsi', 'Update');
            $this->Delete = cek_level($levelUser, 'c_cek_ambil_krs_skripsi', 'Delete');

            return $next($request);
        });
    }

    public function index($offset = 0)
    {
        log_akses('View', 'Melihat Daftar Data Keahlian');

        return view('cek_ambil_krs_skripsi.v_cek_ambil_krs_skripsi', [
            'Create' => $this->Create,
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
        ]);
    }

    public function search(Request $request, $offset = 0)
    {
        $keyword = $request->input('keyword', '');
        $programID = $request->input('ProgramID', '');
        $prodiID = $request->input('ProdiID', '');
        $limit = 10;
        $jml = $this->service->count_all($keyword, $programID, $prodiID);

        return view('cek_ambil_krs_skripsi.s_cek_ambil_krs_skripsi', [
            'offset' => $offset,
            'query' => $this->service->get_data($limit, $offset, $keyword, $programID, $prodiID),
            'link' => load_pagination($jml, $limit, $offset, 'search', 'filter'),
            'total_row' => total_row($jml, $limit, $offset),
            'Update' => $this->Update,
            'Delete' => $this->Delete,
        ]);
    }

    public function add()
    {
        return view('cek_ambil_krs_skripsi.f_cek_ambil_krs_skripsi', [
            'save' => 1,
            'row' => null,
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
            'jenisMatakuliahOptions' => $this->service->getJenisMatakuliahOptions(),
        ]);
    }

    public function view($id)
    {
        return view('cek_ambil_krs_skripsi.f_cek_ambil_krs_skripsi', [
            'row' => $this->service->get_id($id),
            'save' => 2,
            'programOptions' => $this->service->getProgramOptions(),
            'prodiOptions' => $this->service->getProdiOptions(),
            'jenisMatakuliahOptions' => $this->service->getJenisMatakuliahOptions(),
        ]);
    }

    public function save(Request $request, $save)
    {
        $post = $request->all();
        $id = $post['ID'] ?? '';
        $programID = $post['ProgramID'] ?? '';
        $prodiID = $post['ProdiID'] ?? '';
        $minimalSKS = $post['MinimalSKS'] ?? 0;
        $adaBiayaKhusus = $post['AdaBiayaKhusus'] ?? '';
        $syaratMK = implode(',', $post['SyaratMK'] ?? []);

        $arrEx = [];
        foreach (($post['Huruf'] ?? []) as $keyHuruf => $huruf) {
            $arrEx[] = [
                'Huruf' => $huruf,
                'Maks' => $post['Maks'][$keyHuruf] ?? 0,
            ];
        }

        $input = [
            'ProgramID' => $programID,
            'ProdiID' => $prodiID,
            'JenjangID' => get_field($prodiID, 'programstudi', 'JenjangID'),
            'MinimalSKS' => $minimalSKS,
            'SyaratMK' => $syaratMK,
            'AdaBiayaKhusus' => $adaBiayaKhusus,
            'Except' => json_encode($arrEx),
            'Jenis' => $this->jenis,
        ];

        $cek = $this->service->findDuplicate($programID, $prodiID, $id);
        if ($cek && $cek->ID) {
            return response('gagal');
        }

        if ((string) $save === '1') {
            $input['createdAt'] = date('Y-m-d H:i:s');
            logs('Menambah data ' . $programID . ' ' . $prodiID . ' pada tabel ' . $request->segment(1));
            $created = $this->service->add($input);

            return response((string) ($created->ID ?? ''));
        }

        $oldRow = $id ? $this->service->get_id($id) : null;
        logs(
            'Mengubah data ' . ($oldRow->ProgramID ?? '') . ' ' . ($oldRow->ProdiID ?? '') .
            ' menjadi ' . $programID . ' ' . $prodiID . ' pada tabel ' . $request->segment(1)
        );
        $this->service->edit($id, $input);

        return response('');
    }

    public function delete(Request $request)
    {
        $checkid = $request->input('checkID', []);
        $html = '';

        foreach ($checkid as $id) {
            log_akses('Hapus', 'Menghapus Data cek_ambil_krs_skripsi Dengan ID =' . $id);
            $this->service->delete($id);
            $html .= '<script>$(".cek_ambil_krs_skripsi_' . $id . '").remove();</script>';
        }

        return $html;
    }

    public function pdf(Request $request)
    {
        $data['query'] = $this->service->get_data(
            null,
            null,
            $request->query('keyword', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', '')
        );

        return Pdf::loadView('cek_ambil_krs_skripsi.p_cek_ambil_krs_skripsi', $data)
            ->setPaper('a4', 'portrait')
            ->stream('cek_ambil_krs_skripsi.pdf');
    }

    public function excel(Request $request)
    {
        $query = $this->service->get_data(
            null,
            null,
            $request->query('keyword', ''),
            $request->query('ProgramID', ''),
            $request->query('ProdiID', '')
        );

        $spreadsheet = new Spreadsheet();
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Syarat KRS Skripsi');

        $rowNum = 1;
        if (function_exists('cetak_kop_phpspreadsheet')) {
            $rowNum = cetak_kop_phpspreadsheet($sheet, 'G');
        }

        $sheet->setCellValue('A' . $rowNum, 'Data Syarat KRS Skripsi');
        $sheet->mergeCells("A{$rowNum}:G{$rowNum}");
        $sheet->getStyle('A' . $rowNum)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $rowNum += 2;

        $startTableRow = $rowNum;
        $sheet->setCellValue('A' . $rowNum, 'No.');
        $sheet->setCellValue('B' . $rowNum, 'Program Kuliah');
        $sheet->setCellValue('C' . $rowNum, 'Program Studi');
        $sheet->setCellValue('D' . $rowNum, 'Syarat Sudah Melalui Tahap?');
        $sheet->setCellValue('E' . $rowNum, 'Minimal SKS Lulus');
        $sheet->setCellValue('F' . $rowNum, 'Toleransi Nilai Huruf');
        $sheet->setCellValue('G' . $rowNum, 'Ada Biaya Khusus');
        $sheet->getStyle("A{$rowNum}:G{$rowNum}")->getFont()->setBold(true);
        $sheet->getStyle("A{$rowNum}:G{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("A{$rowNum}:G{$rowNum}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A{$rowNum}:G{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFC000');
        $rowNum++;

        $no = 0;
        if (!empty($query)) {
            foreach ($query as $row) {
                $sheet->setCellValue('A' . $rowNum, ++$no);
                $sheet->setCellValue('B' . $rowNum, get_field($row->ProgramID, 'program'));
                $sheet->setCellValue('C' . $rowNum, get_field($row->JenjangID, 'jenjang') . ' ' . get_field($row->ProdiID, 'programstudi'));

                $syaratArr = [];
                foreach (explode(',', (string) ($row->SyaratMK ?? '')) as $jenis) {
                    if ($jenis) {
                        $syaratArr[] = '- ' . get_field($jenis, 'jenismatakuliah');
                    }
                }
                $sheet->setCellValue('D' . $rowNum, implode("\n", $syaratArr));
                $sheet->getStyle('D' . $rowNum)->getAlignment()->setWrapText(true);

                $sheet->setCellValue('E' . $rowNum, ($row->MinimalSKS ?? 0) . ' SKS');

                $tolArr = [];
                foreach (json_decode($row->Except ?? '[]', true) ?: [] as $ex) {
                    $tolArr[] = '- Nilai Huruf ' . ($ex['Huruf'] ?? '') . ' Maksimal ' . ($ex['Maks'] ?? 0) . ' Matakuliah';
                }
                $sheet->setCellValue('F' . $rowNum, implode("\n", $tolArr));
                $sheet->getStyle('F' . $rowNum)->getAlignment()->setWrapText(true);

                $sheet->setCellValue('G' . $rowNum, $row->AdaBiayaKhusus ?? '');
                $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$rowNum}:G{$rowNum}")->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $rowNum++;
            }
        } else {
            $sheet->setCellValue('A' . $rowNum, 'Tidak ada data');
            $sheet->mergeCells("A{$rowNum}:G{$rowNum}");
            $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $rowNum++;
        }

        $sheet->getStyle('A' . $startTableRow . ':G' . ($rowNum - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getColumnDimension('F')->setWidth(40);
        $sheet->getColumnDimension('G')->setAutoSize(true);

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $filename = 'data_cek_ambil_krs_skripsi_' . date('d-m-Y') . '.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', 'attachment;filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }
}
