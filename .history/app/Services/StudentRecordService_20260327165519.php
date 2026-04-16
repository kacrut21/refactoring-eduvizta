<?php

namespace App\Services;

use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class StudentRecordService
{
	public function getIndexData(): array
	{
		$programList = DB::table('program')->orderBy('ProgramID')->orderBy('Nama')->get();
		$prodiList = DB::table('programstudi')->orderBy('JenjangID')->orderBy('ProdiID')->orderBy('Nama')->get();
		$statusList = DB::table('statusmahasiswa')->orderBy('Nama')->get();

		return [
			'programList' => $programList,
			'prodiList' => $prodiList,
			'statusList' => $statusList,
			'tahunList' => DB::select('SELECT TahunMasuk FROM mahasiswa GROUP BY TahunMasuk ORDER BY TahunMasuk DESC'),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function search(array $filters, int $offset = 0): array
	{
		$limit = 10;
		$programID = $filters['ProgramID'] ?? '';
		$prodiID = $filters['ProdiID'] ?? '';
		$kelasID = $filters['KelasID'] ?? '';
		$statusMhswID = $filters['StatusMhswID'] ?? '';
		$tahunMasuk = $filters['TahunMasuk'] ?? '';
		$jenjangID = $filters['JenjangID'] ?? '';
		$keyword = $filters['keyword'] ?? '';
		$statusPindahan = $filters['statusPindahan'] ?? '';
		$secondGeneration = $filters['SecondGeneration'] ?? '';
		$beasiswa = $filters['Beasiswa'] ?? '';
		$semesterMasuk = $filters['semesterMasuk'] ?? '';

		$total = $this->countAll($programID, $prodiID, $kelasID, $statusMhswID, $tahunMasuk, $jenjangID, $keyword, $statusPindahan, $secondGeneration, $beasiswa, $semesterMasuk);
		$query = $this->getData($limit, $offset, $programID, $prodiID, $kelasID, $statusMhswID, $tahunMasuk, $jenjangID, $keyword, '', $statusPindahan, $secondGeneration, $beasiswa, $semesterMasuk);
		$tahunAktif = DB::table('tahun')->where('ProsesBuka', '1')->value('ID');
		$approvalRows = $this->getApprovalRencanastudi($programID, $prodiID, $tahunMasuk, $tahunAktif);
		$approval = [];

		foreach ($approvalRows as $row) {
			$approval[$row->MhswID][$row->approval] = $row->totalData;
		}

		$rencanaIds = [];
		$mhswIds = collect($query)->pluck('ID')->filter()->all();
		if ($mhswIds) {
			$rencanaIds = DB::table('rencanastudi')
				->select('MhswID', DB::raw('MIN(ID) as ID'))
				->whereIn('MhswID', $mhswIds)
				->groupBy('MhswID')
				->pluck('ID', 'MhswID')
				->toArray();
		}

		foreach ($query as $row) {
			$row->rencanastudiID = $rencanaIds[$row->ID] ?? null;
			$ipk = $this->resolveIpk($row->ID, $tahunAktif);
			$row->current_ipk = $ipk->IPK ?? '-';
			$row->frs_summary = $this->buildFrsSummary($approval[$row->ID] ?? [], $row->ID, $tahunAktif);
		}

		return [
			'offset' => $offset,
			'uri' => $filters['Uri'] ?? '',
			'query' => $query,
			'link' => load_pagination($total, $limit, $offset, 'search', 'filter'),
			'total_row' => total_row($total, $limit, $offset),
			'approval' => $approval,
			'TahunAktif' => $tahunAktif,
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getDisetujuiViewData($mhswID, $approval): array
	{
		return [
			'mhswID' => $mhswID,
			'approval' => $approval,
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getSDisetujuiData($mhswID, $tahunID, $approval): array
	{
		return [
			'mhsw' => get_id($mhswID, 'mahasiswa'),
			'TahunAktif' => $tahunID,
			'TahunID' => $tahunID,
			'MhswID' => $mhswID,
			'jadwalAll' => $this->getKRSMhsw($tahunID, $mhswID, $approval),
			'no' => 0,
		];
	}

	public function getPelanggaranViewData($mhswID): array
	{
		return [
			'mhswID' => $mhswID,
			'mhsw' => get_id($mhswID, 'mahasiswa'),
			'TahunAktif' => DB::table('tahun')->where('ProsesBuka', '1')->value('ID'),
			'listPelanggaran' => DB::table('pelanggaran_mhsw')->where('MhswID', $mhswID)->get(),
		];
	}

	public function getSPelanggaranData($mhswID, $tahunID): array
	{
		$mhsw = get_id($mhswID, 'mahasiswa');

		return [
			'penalti' => [],
			'jml' => 0,
			'TahunAktif' => 'Tahun Semester : ' . get_field($tahunID, 'tahun'),
			'program' => 'Program : ' . get_field($mhsw->ProgramID ?? '', 'program'),
			'prodi' => 'Program Studi : ' . get_field($mhsw->ProdiID ?? '', 'programstudi'),
		];
	}

	public function getHasilStudiViewData($mhswID): array
	{
		$mhsw = get_id($mhswID, 'mahasiswa');
		$dMhs = DB::table('mahasiswa as a')
			->select('a.ID', 'a.Nama', 'a.NPM', 'b.Nama as NamaProgram', 'c.Nama as NamaProdi', 'a.BobotMasterID')
			->join('program as b', 'a.ProgramID', '=', 'b.ID')
			->join('programstudi as c', 'a.ProdiID', '=', 'c.ID')
			->where('a.ID', $mhswID)
			->first();

		return [
			'MhswID' => $mhswID,
			'data_user' => $mhsw,
			'd_mhs' => $dMhs,
			'nilai_bobot' => DB::table('bobot')->select('ID', 'Nilai', 'Bobot')->where('BobotMasterID', $dMhs->BobotMasterID ?? null)->orderBy('Bobot', 'DESC')->get(),
			'TahunAktif' => DB::table('tahun')->where('ProsesBuka', 1)->value('Nama'),
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'count' => 0,
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getTranskripViewData($mhswID): array
	{
		$mhs = get_id($mhswID, 'mahasiswa');
		$dMhs = DB::table('mahasiswa as a')
			->select('a.ID', 'a.Nama', 'a.NPM', 'b.Nama as NamaProgram', 'c.Nama as NamaProdi')
			->join('program as b', 'a.ProgramID', '=', 'b.ID')
			->join('programstudi as c', 'a.ProdiID', '=', 'c.ID')
			->where('a.ID', $mhswID)
			->first();

		return [
			'MhswID' => $mhswID,
			'd_mhs' => $dMhs,
			'TahunAktif' => DB::table('tahun')->where('ProsesBuka', 1)->value('Nama'),
			'query' => DB::select('SELECT * FROM nilai WHERE MhswID = ? ORDER BY Semester, MKKode ASC', [$mhs->ID ?? 0]),
			'offset' => 0,
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getSHasilStudiData($mhswID, $tahunID): array
	{
		return [
			'MhswID' => $mhswID,
			'mhsw' => get_id($mhswID, 'mahasiswa'),
			'TahunAktif' => $tahunID,
			'query' => view_khs($mhswID, $tahunID),
			'ipk' => view_ipk($mhswID, $tahunID),
		];
	}

	public function getKehadiranViewData($mhswID): array
	{
		return [
			'MhswID' => $mhswID,
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getSKehadiranData($mhswID, $tahunID): array
	{
		$jadwalAll = $this->getJadwalPresensiMhsw($tahunID, $mhswID);

		foreach ($jadwalAll as $row) {
			$row->kehadiran = $this->getPersentaseKehadiran($mhswID, $row->JadwalID);
		}

		return [
			'jadwalAll' => $jadwalAll,
			'MhswID' => $mhswID,
			'TahunID' => $tahunID,
			'no' => 0,
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getDetailKehadiranData($mhswID, $jadwalID): array
	{
		$mhsw = get_id($mhswID, 'mahasiswa');
		$jadwal = get_id($jadwalID, 'jadwal');
		$matkul = get_id($jadwal->DetailKurikulumID ?? '', 'detailkurikulum');
		$presensi = [];

		foreach ($this->getPresensiMhsw($mhswID, $jadwalID) as $value) {
			$presensi[$value->JadwalID][$value->JadwalwaktuID] = $value->JenisPresensiID;
		}

		return [
			'matkul' => $matkul,
			'presensi' => $presensi,
			'jadwalID' => $jadwalID,
			'jadwal' => $jadwal,
			'query' => $this->getJadwalPresensiDetail($jadwalID),
			'mhsw' => $mhsw,
			'TahunID' => $jadwal->TahunID ?? '',
		];
	}

	public function getIpkChartData($mhswID): array
	{
		$mhsw = get_id($mhswID, 'mahasiswa');
		$semester = 1;
		$kategori = [];
		$series = ['data' => []];
		$tmpIpk = [];

		foreach ($this->getAkmMhsw($mhsw->ID ?? '') as $row) {
			$series['data'][] = $row->IPK;
			$kategori[] = 'Semester ' . $semester;
			$tmpIpk[] = $row->IPK;
			$semester++;
		}

		return [
			'Judul' => ($mhsw->NPM ?? '') . ' - ' . ($mhsw->Nama ?? ''),
			'arraydata' => [$series],
			'imp_ipk' => implode(',', $tmpIpk),
			'arraykategori' => $kategori,
		];
	}

	public function getPembayaranViewData($mhswID): array
	{
		$tahunAktif = DB::table('tahun')->where('ProsesBuka', '1')->first();

		return [
			't' => $tahunAktif,
			'qq' => DB::table('mahasiswa')->where('ID', $mhswID)->first(),
			'tahun' => DB::select("SELECT tagihan_mahasiswa.* FROM tagihan_mahasiswa INNER JOIN tahun ON tahun.ID = tagihan_mahasiswa.Periode WHERE JenisMahasiswa='mhsw' AND MhswID=? GROUP BY Periode ORDER BY tahun.TahunID ASC", [$mhswID]),
			'Jtahun' => DB::table('tagihan_mahasiswa')->where('JenisMahasiswa', 'mhsw')->where('MhswID', $mhswID)->groupBy('Periode')->get()->count(),
			'all' => DB::table('tagihan_mahasiswa')->where('JenisMahasiswa', 'mhsw')->where('MhswID', $mhswID)->where('Periode', $tahunAktif->ID ?? '')->first(),
			'q' => DB::table('tagihan_mahasiswa')->where('JenisMahasiswa', 'mhsw')->where('MhswID', $mhswID)->where('Periode', $tahunAktif->ID ?? '')->orderBy('Tanggal')->get(),
			'jml' => DB::table('tagihan_mahasiswa')->where('JenisMahasiswa', 'mhsw')->where('MhswID', $mhswID)->where('Periode', $tahunAktif->ID ?? '')->selectRaw('SUM(Jumlah) as jml')->first(),
			'jum' => DB::table('tagihan_mahasiswa')->where('JenisMahasiswa', 'mhsw')->where('MhswID', $mhswID)->where('Periode', $tahunAktif->ID ?? '')->count(),
			'TahunID' => $tahunAktif->ID ?? '',
			'ID' => $mhswID,
		];
	}

	public function getAssesmentViewData($mhswID): array
	{
		return [
			'MhswID' => $mhswID,
			'mhsw' => get_id($mhswID, 'mahasiswa'),
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getSAssesmentData($mhswID, $tahunID): array
	{
		$jenisbobot = [DB::table('jenisbobot')->orderBy('Urut', 'ASC')->get()];
		$cekKRS = DB::table('rencanastudi')->where(['MhswID' => $mhswID, 'TahunID' => $tahunID, 'approval' => 2])->get();
		$nilai = [];
		$arrBobotMahasiswaAll = [];

		foreach ($cekKRS as $rowKRS) {
			$nilai[$rowKRS->ID] = DB::table('nilai')->where('rencanastudiID', $rowKRS->ID)->first();

			foreach ($jenisbobot as $jenisbobotRes) {
				foreach ($jenisbobotRes as $rowJb) {
					$bobotMahasiswa = DB::table('bobot_mahasiswa')
						->where('MhswID', $rowKRS->MhswID)
						->where('DetailKurikulumID', $rowKRS->DetailKurikulumID)
						->where('TahunID', $rowKRS->TahunID)
						->where('JenisBobotID', $rowJb->ID)
						->first();

					if (($bobotMahasiswa->Nilai ?? 0) > 0) {
						$arrBobotMahasiswaAll[$rowKRS->ID][$bobotMahasiswa->JenisBobotID] = $bobotMahasiswa;
					}
				}
			}
		}

		return [
			'TahunAktif' => $tahunID,
			'mhsw' => get_id($mhswID, 'mahasiswa'),
			'cekKRS' => $cekKRS,
			'kategori_jenisbobot' => [],
			'jenisbobot' => $jenisbobot,
			'nilai' => $nilai,
			'arr_bobot_mahasiswa_all' => $arrBobotMahasiswaAll,
			'count_all_jenisbobot' => count($jenisbobot[0]),
		];
	}

	public function getRekapKehadiranViewData($mhswID): array
	{
		return [
			'MhswID' => $mhswID,
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getDataJadwalKehadiranMhsw($mhswID, $tahunID, $jadwalID = '')
	{
		$query = DB::table('rencanastudi')
			->selectRaw('jadwal.ID, jadwal.DosenAnggota, detailkurikulum.MKKode, detailkurikulum.Nama as NamaMatakuliah, detailkurikulum.TotalSKS, detailkurikulum.SKSTatapMuka, detailkurikulum.SKSPraktikum, detailkurikulum.SKSPraktekLap, kelas.Nama as KelasNama, jadwal.DosenID, rombel.JmlPeserta, jadwal.FileSap, jadwal.FileSilabus, rencanastudi.approval, jadwal.gabungan')
			->join('jadwal', 'rencanastudi.JadwalID', '=', 'jadwal.ID')
			->join('jadwalwaktu', 'jadwalwaktu.JadwalID', '=', 'jadwal.ID')
			->join('rombel', function ($join) {
				$join->on('rombel.JadwalID', '=', 'jadwal.ID')->on('jadwalwaktu.IDRombel', '=', 'rombel.ID');
			})
			->join('peserta_rombel', 'peserta_rombel.GroupPesertaID', '=', 'rombel.ID')
			->join('detailkurikulum', 'jadwal.DetailKurikulumID', '=', 'detailkurikulum.ID')
			->join('kelas', 'kelas.ID', '=', 'jadwal.KelasID')
			->where('rencanastudi.approval', '2')
			->where('jadwal.Aktif', 'Ya');

		if (!empty($mhswID)) {
			$query->where('peserta_rombel.MhswID', $mhswID);
		}
		if (!empty($tahunID)) {
			$query->where('jadwal.TahunID', $tahunID);
		}
		if (!empty($jadwalID)) {
			$query->where('jadwal.ID', $jadwalID);
		}

		$query->groupBy('jadwal.ID')->orderBy('detailkurikulum.MKKode');

		return !empty($jadwalID) ? $query->first() : $query->get();
	}

	public function getSRekapKehadiranData($mhswID, $tahunID): array
	{
		$query = $this->getDataJadwalKehadiranMhsw($mhswID, $tahunID);
		$jadwalwaktu = [];
		$presensi = [];
		$whereJadwal = [];
		$max = 1;
		$maxSesi = 1;

		foreach ($query as $row) {
			$row->kehadiran = $this->getPersentaseKehadiran($mhswID, $row->ID);
			$whereJadwal[] = $row->ID;
		}

		if ($whereJadwal) {
			$jadwalwaktuAll = DB::table('jadwalwaktu')->whereIn('JadwalID', $whereJadwal)->orderBy('Pertemuan')->orderBy('Sesi')->get();

			foreach ($jadwalwaktuAll as $jdw) {
				if ($jdw->Sesi > $maxSesi) {
					$maxSesi = $jdw->Sesi;
				}
				$jadwalwaktu[$jdw->JadwalID][$jdw->Pertemuan][$jdw->Sesi] = $jdw;
			}

			foreach ($whereJadwal as $jadwalId) {
				if (isset($jadwalwaktu[$jadwalId]) && count($jadwalwaktu[$jadwalId]) > $max) {
					$max = count($jadwalwaktu[$jadwalId]);
				}
			}

			$getPresensiMahasiswa = DB::table('presensimahasiswa')
				->select('presensimahasiswa.*', 'jadwalwaktu.Sesi', 'jenispresensi.Nama as NamaPresensi', 'jenispresensi.Kode')
				->join('jadwalwaktu', 'jadwalwaktu.ID', '=', 'presensimahasiswa.JadwalwaktuID')
				->join('jenispresensi', 'presensimahasiswa.JenisPresensiID', '=', 'jenispresensi.ID')
				->whereIn('presensimahasiswa.JadwalID', $whereJadwal)
				->where('presensimahasiswa.MhswID', $mhswID)
				->groupBy('presensimahasiswa.ID')
				->get();

			foreach ($getPresensiMahasiswa as $presensiMahasiswa) {
				$presensi[$presensiMahasiswa->JadwalwaktuID] = $presensiMahasiswa->JenisPresensiID . '_' . $presensiMahasiswa->Kode;
			}
		}

		$krsDate = optional(DB::table('rencanastudi')->where('TahunID', $tahunID)->where('MhswID', $mhswID)->orderBy('createAt')->selectRaw('DATE(createAt) as tgl')->first())->tgl;
		$approvalStatus = DB::table('rencanastudi')->where('TahunID', $tahunID)->where('MhswID', $mhswID)->groupBy('approval')->pluck('approval');
		$krsStatus = 'Sudah Disetujui Semua';

		foreach ($approvalStatus as $status) {
			if ($status != 2) {
				$krsStatus = 'Belum Disetujui Semua';
			}
		}

		$opsi = DB::table('opsi_mahasiswa')->where(['MhswID' => $mhswID, 'TahunID' => $tahunID])->first();
		$tahun = get_id($tahunID, 'tahun');
		$semester = ($tahun->Semester ?? 0) == 3 ? 'SP' : str_pad(optional(get_semester($mhswID, $tahunID))->Semester ?? 0, 2, '0', STR_PAD_LEFT);

		return [
			'krs_date' => $krsDate ?: '',
			'krs_approve' => $krsStatus,
			'opsi_krs' => (($opsi->KRS ?? 0) == 1) ? 'Sudah' : 'Belum',
			'opsi_uas' => (($opsi->UAS ?? 0) == 1) ? 'Bisa Mengikuti Ujian' : 'Belum Bisa Mengikuti Ujian',
			'semester' => $semester,
			'query' => $query,
			'max' => $max,
			'max_sesi' => $maxSesi,
			'jadwalwaktu' => $jadwalwaktu,
			'presensi' => $presensi,
			'tahun' => $tahun,
			'mahasiswa' => get_id($mhswID, 'mahasiswa'),
		];
	}

	public function getTagihanViewData($mhswID): array
	{
		return [
			'MhswID' => $mhswID,
			'mahasiswa' => get_id($mhswID, 'mahasiswa'),
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getSTagihanData($mhswID, $tahunID): array
	{
		$tahun = get_id($tahunID, 'tahun');

		return [
			'tahun' => $tahun,
			'tahunAktif' => $tahun,
			'mahasiswa' => get_id($mhswID, 'mahasiswa'),
			'listTagihan' => $this->getDataTagihan($mhswID, $tahunID),
			'tunggakanSmtLalu' => $this->getTunggakanSmtLalu($mhswID, $tahunID),
			'dataCicilan' => $this->getDataCicilan($mhswID, $tahunID),
			'offset' => 0,
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getKwitansiData(array $checkID, $npm): array
	{
		$mhs = DB::table('mahasiswa as a')
			->select('a.ID', 'a.Nama', 'a.NPM', 'a.TahunMasuk', 'a.TempatLahir', 'a.TanggalLahir', 'a.TahunLulus', 'a.ProdiID', 'b.JenjangID', 'b.Nama as NamaProdi', 'c.Nama as NamaJenjang', 'b.KAProdiID')
			->join('programstudi as b', 'a.ProdiID', '=', 'b.ID')
			->join('jenjang as c', 'c.ID', '=', 'b.JenjangID')
			->where('a.NPM', $npm)
			->first();

		$komponen = DB::table('cicilan_tagihan_mahasiswa')
			->select('cicilan_tagihan_mahasiswa.ID', 'cicilan_tagihan_mahasiswa.JenisBiayaID', 'cicilan_tagihan_mahasiswa.NoKwitansi', 'cicilan_tagihan_mahasiswa.Jumlah', 'cicilan_tagihan_mahasiswa.TanggalBayar', 'cicilan_tagihan_mahasiswa.JenisBayar', 'jenisbiaya.Nama')
			->join('jenisbiaya', 'jenisbiaya.ID', '=', 'cicilan_tagihan_mahasiswa.JenisBiayaID')
			->whereIn('cicilan_tagihan_mahasiswa.NoKwitansi', $checkID)
			->get();

		$subkomponen = [];
		foreach ($komponen as $row) {
			$subkomponen[$row->ID] = DB::table('cicilan_tagihan_mahasiswa_detail')
				->select('cicilan_tagihan_mahasiswa_detail.ID', 'cicilan_tagihan_mahasiswa_detail.JenisBiayaID', 'cicilan_tagihan_mahasiswa_detail.JenisBiayaID_detail', 'cicilan_tagihan_mahasiswa_detail.NoKwitansi', 'cicilan_tagihan_mahasiswa_detail.Jumlah', 'cicilan_tagihan_mahasiswa_detail.TanggalBayar', 'cicilan_tagihan_mahasiswa_detail.JenisBayar', 'jenisbiaya_detail.Nama')
				->join('jenisbiaya_detail', 'jenisbiaya_detail.ID', '=', 'cicilan_tagihan_mahasiswa_detail.JenisBiayaID_detail')
				->whereIn('cicilan_tagihan_mahasiswa_detail.NoKwitansi', $checkID)
				->where('cicilan_tagihan_mahasiswa_detail.CicilanID', $row->ID)
				->get();
		}

		return [
			'mhs' => $mhs,
			'komponen' => $komponen,
			'subkomponen' => $subkomponen,
			'barcode' => date('Ymd') . ($mhs->NPM ?? '') . 'EDUEDU',
			'list_mk' => [],
			'harga_sks' => 0,
		];
	}

	public function kirimSp(array $data): int
	{
		$tahun = DB::table('tahun')->where('ProsesBuka', '1')->first();
		$payload = [
			'Tanggal' => $data['Tanggal'] ?? null,
			'Nomor' => $data['Nomor'] ?? null,
			'UserID' => Session::get('UserID'),
		];

		$existing = DB::table('surat_peringatan')
			->where('MhswID', $data['MhswID'] ?? '')
			->where('SP', $data['SP'] ?? '')
			->where('TahunID', $tahun->ID ?? '')
			->first();

		if ($existing) {
			$payload['updated_at'] = date('Y-m-d H:i:s');
			return DB::table('surat_peringatan')->where('ID', $existing->ID)->update($payload) ? 1 : 0;
		}

		$payload['SP'] = $data['SP'] ?? null;
		$payload['MhswID'] = $data['MhswID'] ?? null;
		$payload['TahunID'] = $tahun->ID ?? null;
		$payload['created_at'] = date('Y-m-d H:i:s');

		return DB::table('surat_peringatan')->insert($payload) ? 1 : 0;
	}

	public function getRiwayatSpViewData($mhswID): array
	{
		return [
			'MhswID' => $mhswID,
			'tahunList' => $this->getTahunOptionsByMhsw($mhswID),
			'currentPrefix' => request()->segment(1),
		];
	}

	public function getRiwayatSpData($mhswID, $tahunID): array
	{
		$mhsw = get_id($mhswID, 'mahasiswa');
		$items = [];
		$rows = DB::table('surat_peringatan')->where('MhswID', $mhswID)->where('TahunID', $tahunID)->get();

		foreach ($rows as $row) {
			$item = (array) $row;
			$item['NamaTahun'] = get_field($row->TahunID, 'tahun');
			$item['strTanggal'] = tgl($row->Tanggal);
			$item['strStatus'] = ($row->Status == '1') ? 'Sudah Dilihat' : 'Belum Dilihat';
			$items[] = $item;
		}

		return [
			'status' => count($items) > 0 ? 1 : 0,
			'labtahun' => 'Tahun Akademik : ' . get_field($tahunID, 'tahun'),
			'labprogram' => 'Program : ' . get_field($mhsw->ProgramID ?? '', 'program'),
			'labprodi' => 'Program Studi : ' . get_field($mhsw->ProdiID ?? '', 'programstudi'),
			'data' => $items,
		];
	}

	public function getCetakSpData($mhswID, $id): array
	{
		return [
			'SP' => get_id($id, 'surat_peringatan'),
			'Mahasiswa' => get_id($mhswID, 'mahasiswa'),
		];
	}

	public function getListDiskonOptions($prodiID): string
	{
		$query = DB::table('master_diskon')->select('ID', 'Nama');

		if (!empty($prodiID)) {
			$query->where(function ($builder) use ($prodiID) {
				$builder->where('ProdiID', $prodiID)->orWhere('ProdiID', '0');
			});
		} else {
			$query->where('ProdiID', '0');
		}

		$option = "<option value=''>-- Lihat Semua --</option>";
		foreach ($query->get() as $row) {
			$option .= "<option value='" . $row->ID . "'>" . $row->Nama . "</option>";
		}

		return $option;
	}

	public function getPdfData(array $filters): array
	{
		$programID = $filters['ProgramID'] ?? '';
		$prodiID = $filters['ProdiID'] ?? '';
		$kelasID = $filters['KelasID'] ?? '';
		$statusMhswID = $filters['StatusMhswID'] ?? '';
		$tahunMasuk = $filters['TahunMasuk'] ?? '';
		$jenjangID = $filters['JenjangID'] ?? '';
		$keyword = $filters['keyword'] ?? '';
		$statusPindahan = $filters['statusPindahan'] ?? '';
		$beasiswa = $filters['Beasiswa'] ?? '';
		$semesterMasuk = $filters['semesterMasuk'] ?? '';
		$tahunAktif = DB::table('tahun')->where('ProsesBuka', '1')->value('ID');
		$query = $this->getData(100000000, 0, $programID, $prodiID, $kelasID, $statusMhswID, $tahunMasuk, $jenjangID, $keyword, '', $statusPindahan, null, $beasiswa, $semesterMasuk);
		$approvalRows = $this->getApprovalRencanastudi($programID, $prodiID, $tahunMasuk, $tahunAktif);
		$approval = [];

		foreach ($approvalRows as $row) {
			$approval[$row->MhswID][$row->approval] = $row->totalData;
		}

		foreach ($query as $row) {
			$ipk = $this->resolveIpk($row->ID, $tahunAktif);
			$row->current_ipk = $ipk->IPK ?? '-';
			$row->frs_summary = $this->buildFrsSummary($approval[$row->ID] ?? [], $row->ID, $tahunAktif);
		}

		return [
			'query' => $query,
			'approval' => $approval,
			'TahunAktif' => $tahunAktif,
		];
	}

	public function getExcelData(array $filters): array
	{
		return $this->getPdfData($filters);
	}

	public function getData($limit, $offset, $programID = '', $prodiID = '', $kelasID = '', $statusMhswID = '', $tahunMasuk = '', $jenjangID = '', $keyword = '', $id = '', $statusPindahan = '', $secondGeneration = '', $beasiswa = '', $semesterMasuk = '')
	{
		$query = $this->buildStudentQuery($programID, $prodiID, $statusMhswID, $tahunMasuk, $jenjangID, $keyword, $id, $statusPindahan, $beasiswa, $semesterMasuk);

		if ($limit !== null && $limit !== '') {
			$query->limit($limit);
			if ($offset !== null && $offset !== '') {
				$query->offset($offset);
			}
		}

		return $query->get();
	}

	public function countAll($programID = '', $prodiID = '', $kelasID = '', $statusMhswID = '', $tahunMasuk = '', $jenjangID = '', $keyword = '', $statusPindahan = '', $secondGeneration = '', $beasiswa = '', $semesterMasuk = '')
	{
		return $this->buildStudentQuery($programID, $prodiID, $statusMhswID, $tahunMasuk, $jenjangID, $keyword, '', $statusPindahan, $beasiswa, $semesterMasuk)->get()->count();
	}

	public function getJadwalPresensiMhsw($tahunID, $mhswID)
	{
		return DB::table('rencanastudi')
			->selectRaw('detailkurikulum.ID AS DetailKurikulumID, detailkurikulum.MKKode, detailkurikulum.Nama, jadwal.DosenID, jadwal.DosenAnggota, jadwal.KelasID, jadwal.ID as JadwalID, jadwal.gabungan')
			->join('jadwal', 'jadwal.ID', '=', 'rencanastudi.JadwalID')
			->join('detailkurikulum', 'jadwal.DetailKurikulumID', '=', 'detailkurikulum.ID')
			->where('jadwal.Aktif', 'Ya')
			->where('rencanastudi.approval', '2')
			->when(!empty($tahunID), fn ($builder) => $builder->where('jadwal.TahunID', $tahunID))
			->when(!empty($mhswID), fn ($builder) => $builder->where('rencanastudi.MhswID', $mhswID))
			->groupBy('jadwal.DetailKurikulumID')
			->groupBy('jadwal.ID')
			->orderBy('detailkurikulum.MKKode', 'ASC')
			->get();
	}

	public function getJadwalPresensiDetail($jadwalID)
	{
		return DB::table('detailkurikulum')
			->selectRaw('detailkurikulum.ID AS DetailKurikulumID, detailkurikulum.MKKode, detailkurikulum.Nama, jadwal.DosenID, jadwal.DosenAnggota, jadwal.KelasID, jadwal.gabungan, jadwalwaktu.ID AS JadwalWaktuID, jadwalwaktu.JadwalID, jadwalwaktu.TipeJadwal, jadwalwaktu.RuangID, jadwalwaktu.WaktuID, jadwal.JumlahPeserta, jadwalwaktu.Tanggal, jadwalwaktu.Pertemuan, jadwalwaktu.Sesi, jadwalwaktu.PokokBahasan')
			->join('jadwal', 'jadwal.DetailKurikulumID', '=', 'detailkurikulum.ID')
			->join('jadwalwaktu', 'jadwal.ID', '=', 'jadwalwaktu.JadwalID')
			->where('jadwal.Aktif', 'Ya')
			->when(!empty($jadwalID), fn ($builder) => $builder->where('jadwal.ID', $jadwalID))
			->orderBy('detailkurikulum.MKKode', 'ASC')
			->orderBy('jadwalwaktu.Pertemuan', 'ASC')
			->orderBy('jadwalwaktu.Sesi', 'ASC')
			->get();
	}

	public function getPresensiMhsw($mhswID, $jadwalID = '')
	{
		return DB::table('jadwalwaktu')
			->selectRaw('presensimahasiswa.*, jenispresensi.Kode')
			->join('presensimahasiswa', 'presensimahasiswa.JadwalwaktuID', '=', 'jadwalwaktu.ID')
			->join('jenispresensi', 'presensimahasiswa.JenisPresensiID', '=', 'jenispresensi.ID')
			->when(!empty($mhswID), fn ($builder) => $builder->where('presensimahasiswa.MhswID', $mhswID))
			->when(!empty($jadwalID), fn ($builder) => $builder->where('jadwalwaktu.JadwalID', $jadwalID))
			->get();
	}

	public function getAkmMhsw($mhswID)
	{
		$mhsw = get_id($mhswID, 'mahasiswa');
		$tahunList = DB::select('SELECT TahunID FROM nilai WHERE MhswID = ? GROUP BY TahunID ORDER BY TahunID ASC', [$mhsw->ID ?? 0]);
		$result = [];

		foreach ($tahunList as $tahun) {
			$ipk = $this->resolveIpk($mhswID, $tahun->TahunID);
			$obj = new \stdClass();
			$obj->TahunID = $tahun->TahunID;
			$obj->IPK = $ipk->IPK ?? 0;
			$obj->SumTotalSKS = $ipk->JmlSKS ?? 0;
			$obj->SumBobot = $ipk->JmlBobot ?? 0;
			$result[] = $obj;
		}

		return $result;
	}

	public function getApprovalRencanastudi($programID, $prodiID, $tahunMasuk, $tahunID)
	{
		return DB::table('rencanastudi')
			->selectRaw('count(rencanastudi.ID) AS totalData, rencanastudi.MhswID, rencanastudi.approval')
			->join('mahasiswa', 'mahasiswa.ID', '=', 'rencanastudi.MhswID')
			->where('rencanastudi.TahunID', $tahunID)
			->when(!empty($programID), fn ($builder) => $builder->where('mahasiswa.ProgramID', $programID))
			->when(!empty($prodiID), fn ($builder) => $builder->where('mahasiswa.ProdiID', $prodiID))
			->when(!empty($tahunMasuk), fn ($builder) => $builder->where('mahasiswa.TahunMasuk', $tahunMasuk))
			->groupBy('rencanastudi.MhswID')
			->groupBy('rencanastudi.approval')
			->orderBy('mahasiswa.TahunMasuk', 'DESC')
			->orderBy('mahasiswa.NPM', 'ASC')
			->get();
	}

	public function getKRSMhsw($tahunID, $mhswID, $approval)
	{
		return DB::table('rencanastudi')
			->selectRaw('detailkurikulum.ID AS DetailKurikulumID, detailkurikulum.MKKode, detailkurikulum.Nama, jadwal.DosenID, jadwal.DosenAnggota, jadwal.KelasID, jadwal.ID as JadwalID, jadwal.gabungan')
			->join('jadwal', 'jadwal.ID', '=', 'rencanastudi.JadwalID')
			->join('detailkurikulum', 'jadwal.DetailKurikulumID', '=', 'detailkurikulum.ID')
			->where('jadwal.Aktif', 'Ya')
			->where('rencanastudi.approval', $approval)
			->when(!empty($tahunID), fn ($builder) => $builder->where('jadwal.TahunID', $tahunID))
			->when(!empty($mhswID), fn ($builder) => $builder->where('rencanastudi.MhswID', $mhswID))
			->groupBy('jadwal.DetailKurikulumID')
			->groupBy('jadwal.ID')
			->orderBy('detailkurikulum.MKKode', 'ASC')
			->get();
	}

	public function getTunggakanSmtLalu($mhswID, $tahunID)
	{
		$tahun = get_id($tahunID, 'tahun');

		return DB::selectOne("SELECT c.TahunMasuk, c.ProdiID, c.ID as MhswID, c.NPM, c.Nama, SUM(IFNULL(a.TotalTagihan, 0)) - SUM(IFNULL(a.JumlahDiskon,0)) AS TagihanTotal, SUM(IFNULL(d.TotalJumlah, 0)) AS BayarTotal, SUM(a.TotalTagihan) - SUM(IFNULL(d.TotalJumlah, 0)) - SUM(IFNULL(a.JumlahDiskon, 0)) AS Sisa FROM tagihan_mahasiswa a INNER JOIN mahasiswa c ON a.MhswID = c.ID INNER JOIN programstudi b ON b.ID = c.ProdiID INNER JOIN fakultas e ON b.fakultasID = e.ID INNER JOIN tahun t ON t.ID = a.Periode LEFT JOIN (SELECT TanggalBayarBank, TagihanMahasiswaID, SUM(JUmlah) AS TotalJumlah FROM cicilan_tagihan_mahasiswa GROUP BY TagihanMahasiswaID) AS d ON a.ID = d.TagihanMahasiswaID INNER JOIN jenisbiaya g ON g.ID = a.JenisBiayaID WHERE a.Periode IS NOT NULL AND c.ProdiID IS NOT NULL AND t.TahunID < ? AND c.ID = ?", [$tahun->TahunID ?? '', $mhswID]);
	}

	public function getDataTagihan($userID, $tahunID)
	{
		return DB::table('tagihan_mahasiswa')
			->selectRaw('tagihan_mahasiswa.JenisBiayaID, tagihan_mahasiswa.TotalTagihan as Jumlah, jenisbiaya.Nama as namaBiaya, SUM(cicilan_tagihan_mahasiswa.Jumlah) AS TotalCicilan, IF(cicilan_tagihan_mahasiswa.Jumlah IS NULL, tagihan_mahasiswa.TotalTagihan, (tagihan_mahasiswa.Jumlah - SUM(cicilan_tagihan_mahasiswa.Jumlah))) AS Sisa, SUM(tagihan_mahasiswa.JumlahDiskon) as Diskon, tagihan_mahasiswa.Lunas, tagihan_mahasiswa.Status, tagihan_mahasiswa.Update')
			->leftJoin('cicilan_tagihan_mahasiswa', 'tagihan_mahasiswa.ID', '=', 'cicilan_tagihan_mahasiswa.TagihanMahasiswaID')
			->leftJoin('jenisbiaya', 'tagihan_mahasiswa.JenisBiayaID', '=', 'jenisbiaya.ID')
			->where('tagihan_mahasiswa.MhswID', $userID)
			->where('tagihan_mahasiswa.Periode', $tahunID)
			->where('tagihan_mahasiswa.JenisMahasiswa', 'mhsw')
			->groupBy('tagihan_mahasiswa.ID')
			->orderBy('tagihan_mahasiswa.Tanggal', 'ASC')
			->get();
	}

	public function getDataCicilan($mhswID, $tahunID)
	{
		return DB::table('tagihan_mahasiswa')
			->selectRaw('cicilan_tagihan_mahasiswa.ID, cicilan_tagihan_mahasiswa.TagihanMahasiswaID, cicilan_tagihan_mahasiswa.NoKwitansi, cicilan_tagihan_mahasiswa.TanggalBayarBank, cicilan_tagihan_mahasiswa.JenisBayar, cicilan_tagihan_mahasiswa.NamaBank, cicilan_tagihan_mahasiswa.JenisBiayaID, jenisbiaya.Nama as ItemTagihan, cicilan_tagihan_mahasiswa.Jumlah, tagihan_mahasiswa.Periode as TahunID, tahun.Nama as TahunBayar')
			->join('cicilan_tagihan_mahasiswa', 'tagihan_mahasiswa.ID', '=', 'cicilan_tagihan_mahasiswa.TagihanMahasiswaID')
			->join('jenisbiaya', 'cicilan_tagihan_mahasiswa.JenisBiayaID', '=', 'jenisbiaya.ID')
			->join('tahun', 'tagihan_mahasiswa.Periode', '=', 'tahun.ID')
			->where('tagihan_mahasiswa.MhswID', $mhswID)
			->where('tagihan_mahasiswa.Periode', $tahunID)
			->orderBy('tagihan_mahasiswa.Periode', 'DESC')
			->get();
	}

	protected function getTahunOptionsByMhsw($mhswID)
	{
		return DB::table('tahun')
			->select('tahun.ID', 'tahun.Nama', 'tahun.TahunID', 'tahun.ProsesBuka')
			->join('rencanastudi', 'tahun.ID', '=', 'rencanastudi.TahunID')
			->where(function ($builder) use ($mhswID) {
				$builder->where('rencanastudi.MhswID', $mhswID)->orWhere('tahun.ProsesBuka', 1);
			})
			->groupBy('tahun.ID', 'tahun.Nama', 'tahun.TahunID', 'tahun.ProsesBuka')
			->orderBy('tahun.TahunID', 'DESC')
			->get();
	}

	protected function buildStudentQuery($programID, $prodiID, $statusMhswID, $tahunMasuk, $jenjangID, $keyword, $id, $statusPindahan, $beasiswa, $semesterMasuk)
	{
		$kar = get_id(Session::get('EntityID'), 'karyawan');
		$arrProdi = !empty($kar?->ProdiID) ? explode(',', $kar->ProdiID) : [];
		$levelKode = explode(',', (string) Session::get('LevelKode'));
		$query = DB::table('mahasiswa')->select('mahasiswa.*');

		if ($programID) {
			$query->where('mahasiswa.ProgramID', $programID);
		}
		if ($prodiID) {
			$query->whereIn('mahasiswa.ProdiID', explode(',', $prodiID));
		} elseif (!in_array('SPR', $levelKode, true) && !empty($arrProdi)) {
			$query->whereIn('mahasiswa.ProdiID', $arrProdi);
		}
		if ($semesterMasuk) {
			$query->where('mahasiswa.SemesterMasuk', $semesterMasuk);
		}
		if ($statusMhswID) {
			$query->where('mahasiswa.StatusMhswID', $statusMhswID);
		}
		if ($tahunMasuk) {
			$query->where('mahasiswa.TahunMasuk', $tahunMasuk);
		}
		if ($jenjangID) {
			$query->where('mahasiswa.JenjangID', $jenjangID);
		}
		if ($id) {
			$query->where('mahasiswa.ID', $id);
		}
		if ($keyword) {
			$query->where(function ($builder) use ($keyword) {
				$builder->where('mahasiswa.NPM', 'LIKE', '%' . $keyword . '%')
					->orWhere('mahasiswa.Nama', 'LIKE', '%' . $keyword . '%');
			});
		}
		if (!empty($statusPindahan)) {
			$query->where('mahasiswa.StatusPindahan', $statusPindahan);
		}
		if ($beasiswa) {
			$query->join('setup_mahasiswa_diskon_sampai_lulus', 'setup_mahasiswa_diskon_sampai_lulus.MhswID', '=', 'mahasiswa.ID');
			$query->join(DB::raw("JSON_TABLE (setup_mahasiswa_diskon_sampai_lulus.ListDiskon, '$[*]' COLUMNS (jb_json VARCHAR(50) path '$.JenisBiayaID', NESTED PATH '$.ListMasterDiskonID[*]' COLUMNS (diskon_json VARCHAR(200) path '$'))) as json_diskon"), function ($join) {
				$join->whereRaw('1=1');
			});
			$query->where('json_diskon.diskon_json', $beasiswa);
		}

		return $query
			->where('mahasiswa.jenis_mhsw', 'mhsw')
			->groupBy('mahasiswa.ID')
			->orderBy('mahasiswa.TahunMasuk', 'DESC')
			->orderBy('mahasiswa.NPM', 'ASC');
	}

	protected function getPersentaseKehadiran($mhswID, $jadwalID): int
	{
		$total = DB::table('presensimahasiswa')->where('MhswID', $mhswID)->where('JadwalID', $jadwalID)->count();
		$num = DB::table('presensimahasiswa as a')
			->join('jenispresensi as b', 'a.JenisPresensiID', '=', 'b.ID')
			->where('a.MhswID', $mhswID)
			->where('a.JadwalID', $jadwalID)
			->selectRaw('SUM(b.Nilai) as s')
			->first();

		return ($num && $num->s && $total > 0) ? (int) round(($num->s / $total) * 100) : 0;
	}

	protected function buildFrsSummary(array $approval, $mhswID, $tahunAktif): string
	{
		$sks = hasilstudi($mhswID, $tahunAktif, 2);
		$ambil = hasilstudi($mhswID, $tahunAktif, 3);
		$ambil = ($ambil != null) ? $ambil : 0;
		$sisa = $sks - $ambil;

		return '<label class="badge badge-info">Sisa Ambil KRS : ' . $sisa . ' SKS</label>';
	}

	protected function resolveIpk($mhswID, $tahunAktif): ?object
	{
		try {
			return view_ipk($mhswID, $tahunAktif);
		} catch (Throwable $exception) {
			return null;
		}
	}
}
