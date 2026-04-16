<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KelasService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class KelasController extends Controller
{
	protected $service;
	public $Create;
	public $Update;
	public $Delete;

	public function __construct(KelasService $service)
	{
		$this->service = $service;

		$this->middleware(function ($request, $next) {
			$lang = Session::get('language');
			if (!$lang && !request()->cookie('language')) {
				$lang = 'indonesia';
				Session::put('language', $lang);
			}

			$locale = ($lang === 'indonesia' || $lang === 'id') ? 'id' : 'en';
			app()->setLocale($locale);

			$levelUser = Session::get('LevelUser');

			$this->Create = cek_level($levelUser, 'c_kelas', 'Create');
			$this->Update = cek_level($levelUser, 'c_kelas', 'Update');
			$this->Delete = cek_level($levelUser, 'c_kelas', 'Delete');

			return $next($request);
		});
	}

	public function index($offset = 0)
	{
		$data['Create'] = $this->Create;
		log_akses('View', 'Melihat Daftar Data Kelas');

		return view('kelas.v_kelas', $data);
	}

	public function search(Request $request, $offset = 0)
	{
		$keyword = $request->input('keyword', '');
		$ProdiID = $request->input('ProdiID', '');

		$limit = 10;
		$jml = $this->service->count_all($keyword, $ProdiID);

		$data['offset'] = $offset;
		$data['query'] = $this->service->get_data($limit, $offset, $keyword, $ProdiID);
		$data['link'] = load_pagination($jml, $limit, $offset, 'search', 'filter');
		$data['total_row'] = total_row($jml, $limit, $offset);
		$data['Update'] = $this->Update;
		$data['Delete'] = $this->Delete;

		return view('kelas.s_kelas', $data);
	}

	public function add()
	{
		$data['save'] = 1;

		return view('kelas.f_kelas', $data);
	}

	public function view($id)
	{
		$data['row'] = $this->service->get_id($id);
		$data['save'] = 2;

		return view('kelas.f_kelas', $data);
	}

	public function save(Request $request, $save)
	{
		$post = $request->all();

		$status = false;
		$message = "";

		if ($save == 1) {
			$Nama = $post['Nama'] ?? '';
			$KodeDikti = $post['KodeDikti'] ?? '';
			$ProdiIDArr = $post['ProdiID'] ?? [];
			$ProgramID = $post['ProgramID'] ?? '';

			$success = 0;
			$failed = 0;
			$arr_message_failed = [];

			foreach ($ProdiIDArr as $prod) {
				$input = [];
				$input['Nama'] = $Nama;
				$input['KodeDikti'] = $KodeDikti;
				$input['ProdiID'] = $prod;
				$input['ProgramID'] = $ProgramID;

				$check_data = DB::table('kelas')
					->where('ProdiID', $prod)
					->where('KodeDikti', $KodeDikti)
					->count();

				if ($check_data == 0) {
					logs("Menambah data $Nama pada tabel c_kelas");
					$this->service->add($input);
					$success++;
				} else {
					$failed++;
					$arr_message_failed[] = "Kelas dengan Kode <strong>'$KodeDikti'</strong> sudah ada di Program Studi " . get_field($prod, "programstudi");
				}
			}

			if ($success > 0) $message .= $success . " Data Berhasil Disimpan. ";
			if ($failed > 0) $message .= $failed . " Data Gagal Disimpan. ";
			if ($success == 0 && $failed == 0) $message = "Tidak Ada Data yang Disimpan.";

			if (count($arr_message_failed) > 0) {
				$message .= "<ul><li>" . implode("</li><li>", $arr_message_failed) . "</li></ul>";
			}

			$status = ($success > 0);
		}

		if ($save == 2) {
			$Nama = $post['Nama'] ?? '';
			$KodeDikti = $post['KodeDikti'] ?? '';
			$ProdiID = $post['ProdiID'] ?? '';
			$ProgramID = $post['ProgramID'] ?? '';
			$ID = $post['ID'] ?? '';

			$input = [];
			$input['Nama'] = $Nama;
			$input['KodeDikti'] = $KodeDikti;
			$input['ProdiID'] = $ProdiID;
			$input['ProgramID'] = $ProgramID;

			$cek = DB::table('kelas')
				->where('KodeDikti', $KodeDikti)
				->where('ProdiID', $ProdiID)
				->where('ID', '!=', $ID)
				->first();

			if ($cek && $cek->ID) {
				$message = "Kelas dengan Kode <strong>'$KodeDikti'</strong> sudah ada di Program Studi " . get_field($ProdiID, "programstudi");
			} else {
				$namaLama = DB::table('kelas')->where('ID', $ID)->value('Nama');
				logs("Mengubah data $namaLama menjadi $Nama pada tabel c_kelas");
				$this->service->edit($ID, $input);

				$status = true;
				$message = "Data Berhasil Disimpan.";
			}
		}

		$return = [];
		$return['status'] = $status;
		$return['message'] = $message;

		return response()->json($return);
	}

	public function delete(Request $request)
	{
		$checkid = $request->input('checkID', []);

		$html = '';
		for ($x = 0; $x <= count($checkid) - 1; $x++) {
			log_akses('Hapus', 'Menghapus Data Kelas Dengan Nama ' . get_field($checkid[$x], 'kelas', 'Nama'));
			$this->service->delete($checkid[$x]);

			$html .= '
			<script>
				$(".kelas_' . $checkid[$x] . '").remove();
			</script>
			';
		}

		return $html;
	}

	public function pdf(Request $request)
	{
		$keyword = $request->input('keyword', '');
		$ProdiID = $request->input('ProdiID', '');

		$data['query'] = $this->service->get_data('', '', $keyword, $ProdiID);

		// CI3: $this->chtml2pdf->cetak("P","A4",$content,"kelas");
		// TODO: Implementasi PDF menggunakan DomPDF
		return view('kelas.p_kelas', $data);
	}

	public function excel(Request $request)
	{
		$keyword = $request->input('keyword', '');
		$ProdiID = $request->input('ProdiID', '');

		$query = $this->service->get_data('', '', $keyword, $ProdiID);

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$spreadsheet->setActiveSheetIndex(0);
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Data Kelas');

		$row_num = 1;

		if (function_exists('cetak_kop_phpspreadsheet')) {
			$row_num = cetak_kop_phpspreadsheet($sheet, 'E');
		}

		$slog_text = __('kelas.slog') ? strtoupper(__('kelas.slog')) : 'DAFTAR DATA KELAS';
		$sheet->setCellValue('A' . $row_num, $slog_text);
		$sheet->mergeCells('A' . $row_num . ':E' . $row_num);
		$sheet->getStyle('A' . $row_num)->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('A' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$row_num += 2;

		$start_table_row = $row_num;

		$sheet->setCellValue('A' . $row_num, 'No.');
		$sheet->setCellValue('B' . $row_num, __('kelas.KodeDikti') ?? 'Kode Dikti');
		$sheet->setCellValue('C' . $row_num, __('kelas.Nama') ?? 'Nama Kelas');
		$sheet->setCellValue('D' . $row_num, 'Program Studi');
		$sheet->setCellValue('E' . $row_num, 'Program Kuliah');
		$sheet->getStyle('A' . $row_num . ':E' . $row_num)->getFont()->setBold(true);
		$sheet->getStyle('A' . $row_num . ':E' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$sheet->getStyle('A' . $row_num . ':E' . $row_num)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFC000');
		$row_num++;

		$no = 1;
		if (!empty($query) && count($query) > 0) {
			foreach ($query as $row) {
				$sheet->setCellValue('A' . $row_num, $no++);
				$sheet->setCellValueExplicit('B' . $row_num, $row->KodeDikti ?? '', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
				$sheet->setCellValue('C' . $row_num, $row->Nama ?? '');
				$sheet->setCellValue('D' . $row_num, get_field($row->ProdiID, 'programstudi') ?? '');
				$sheet->setCellValue('E' . $row_num, get_field($row->ProgramID, 'program') ?? '');

				$sheet->getStyle('A' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle('B' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle('C' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle('D' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$sheet->getStyle('E' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
				$row_num++;
			}
		} else {
			$sheet->setCellValue('A' . $row_num, 'Tidak ada data');
			$sheet->mergeCells('A' . $row_num . ':E' . $row_num);
			$sheet->getStyle('A' . $row_num)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$row_num++;
		}

		$styleBorder = [
			'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
		];
		$sheet->getStyle('A' . $start_table_row . ':E' . ($row_num - 1))->applyFromArray($styleBorder);

		foreach (range('A', 'E') as $columnID) {
			$sheet->getColumnDimension($columnID)->setAutoSize(true);
		}

		while (ob_get_level() > 0) {
			ob_end_clean();
		}

		$filename = "data_kelas_" . date('d-m-Y') . ".xlsx";

		return response()->streamDownload(function () use ($spreadsheet) {
			$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
			$objWriter->save('php://output');
		}, $filename, [
			'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'Cache-Control' => 'max-age=0',
		]);
	}

	public function excel_(Request $request)
	{
		$keyword = $request->input('keyword', '');
		$ProdiID = $request->input('ProdiID', '');

		$data['query'] = $this->service->get_data('', '', $keyword, $ProdiID);

		return response(view('kelas.ex_kelas', $data))
			->header('Content-Type', 'application/vnd.ms-excel')
			->header('Content-Disposition', 'attachment; filename=data_kelas_' . date('d-m-Y') . '.xls')
			->header('Pragma', 'public')
			->header('Expires', '0')
			->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0');
	}

	public function changekelas(Request $request)
	{
		$ProgramID = $request->input('ProgramID', '');
		$ProdiID = $request->input('ProdiID', '');
		$KelasID = $request->input('KelasID', '');
		$KelasID2 = $request->input('KelasID2', '');

		return $this->service->changekelas($ProgramID, $ProdiID, $KelasID, $KelasID2);
	}
}
