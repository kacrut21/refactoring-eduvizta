<?php
/* Author : Amir Mufid */

class StudentRecord extends CI_Model
{
	#variable private (poperpti)
	private $table= 'mahasiswa';
	private $pk = 'ID';
	
	function __construct()
	{
		parent:: __construct();
	}
	
	#Function for get data dan pagination 
	function get_data($limit,$offset,$ProgramID='',$ProdiID='',$KelasID='',$StatusMhswID='',$TahunMasuk='',$JenjangID='',$keyword='',$ID='', $statusPindahan='',$SecondGeneration='',$Beasiswa='',$semesterMasuk='')
	{
		$kar = get_id($this->session->userdata('EntityID'),'karyawan');
		if($kar->ProdiID){
			$arrProdi = explode(",", $kar->ProdiID);
		}else{
			$arrProdi = array();
		}

		$this->db->select('mahasiswa.*');

		//$this->db->join('rencanastudi', 'rencanastudi.MhswID=mahasiswa.ID','left');

		if($ProgramID)
		$this->db->where('mahasiswa.ProgramID',$ProgramID);
		
		//if($ProdiID)
		//$this->db->where('ProdiID',$ProdiID); 
		
		if($ProdiID)
		{
			$ProdiID=explode(',',$ProdiID);
			$this->db->where_in('mahasiswa.ProdiID',$ProdiID);
		}else{
			if(!in_array('SPR',explode(',',$this->session->userdata('LevelKode')) )){
				$this->db->where_in('mahasiswa.ProdiID',$arrProdi);	
			}
		} 
		
		// if($KelasID)
		// 	$this->db->where('mahasiswa.KelasID',$KelasID);
		if($semesterMasuk)
			$this->db->where('mahasiswa.SemesterMasuk',$semesterMasuk);
		if($StatusMhswID)
			$this->db->where('mahasiswa.StatusMhswID',$StatusMhswID);
		if($TahunMasuk) 
			$this->db->where('mahasiswa.TahunMasuk',$TahunMasuk);
		if($JenjangID)
			$this->db->where('mahasiswa.JenjangID',$JenjangID);
		if($ID)
			$this->db->where('mahasiswa.ID',$ID);
		if($keyword)
			$this->db->where('(mahasiswa.NPM LIKE "%'.$keyword.'%" OR mahasiswa.Nama LIKE "%'.$keyword.'%")');
		if(!empty($statusPindahan))
			$this->db->where('mahasiswa.StatusPindahan', $statusPindahan);

		// if($SecondGeneration != ""){
		// 	$this->db->where('mahasiswa.SecondGeneration', $SecondGeneration);
		// }
		if($Beasiswa){
			$this->db->where("json_diskon.diskon_json",$Beasiswa);
			$this->db->join('setup_mahasiswa_diskon_sampai_lulus','setup_mahasiswa_diskon_sampai_lulus.MhswID=mahasiswa.ID');
			$this->db->join("JSON_TABLE (
				setup_mahasiswa_diskon_sampai_lulus.ListDiskon,
				'$[*]' COLUMNS (
					jb_json VARCHAR (50) path '$.JenisBiayaID',
					NESTED PATH '$.ListMasterDiskonID[*]' COLUMNS (diskon_json VARCHAR (200) path '$')
				)
			) json_diskon",'1=1');
		}
		//$this->db->order_by('Nama','ASC');
		$this->db->order_by('mahasiswa.TahunMasuk','DESC');
		$this->db->order_by('mahasiswa.NPM','ASC');
		
		$this->db->where('mahasiswa.jenis_mhsw','mhsw');
		$this->db->group_by('mahasiswa.ID');
		$query = $this->db->get($this->table,$limit,$offset)->result();
		//echo $this->db->last_query();die;
		return $query;
	}
	
	function count_all($ProgramID='',$ProdiID='',$KelasID='',$StatusMhswID='',$TahunMasuk='',$JenjangID='',$keyword='', $statusPindahan='',$SecondGeneration='',$Beasiswa='', $semesterMasuk='')
	{
		$kar = get_id($this->session->userdata('EntityID'),'karyawan');
		if($kar->ProdiID){
			$arrProdi = explode(",", $kar->ProdiID);
		}else{
			$arrProdi = array();
		}
			
		$this->db->select('mahasiswa.*');


		if($ProgramID)
		$this->db->where('mahasiswa.ProgramID',$ProgramID);
		
		if($ProdiID)
		{
			$ProdiID=explode(',',$ProdiID);
			$this->db->where_in('mahasiswa.ProdiID',$ProdiID);
		}else{
			if(!in_array('SPR',explode(',',$this->session->userdata('LevelKode')) )){
				$this->db->where_in('mahasiswa.ProdiID',$arrProdi);	
			}
		} 
		
		if($semesterMasuk)
			$this->db->where('mahasiswa.SemesterMasuk',$semesterMasuk);
		// if($KelasID)
		// 	$this->db->where('mahasiswa.KelasID',$KelasID);
		if($StatusMhswID)
			$this->db->where('mahasiswa.StatusMhswID',$StatusMhswID);
		if($TahunMasuk) 
			$this->db->where('mahasiswa.TahunMasuk',$TahunMasuk);
		if($JenjangID)
			$this->db->where('mahasiswa.JenjangID',$JenjangID);
		if($keyword)
			$this->db->where('(mahasiswa.NPM LIKE "%'.$keyword.'%" OR mahasiswa.Nama LIKE "%'.$keyword.'%")');
		if(!empty($statusPindahan))
			$this->db->where('mahasiswa.StatusPindahan', $statusPindahan);

		// if($SecondGeneration != ""){
		// 	$this->db->where('mahasiswa.SecondGeneration', $SecondGeneration);
		// }
		if($Beasiswa){
			$this->db->where("json_diskon.diskon_json",$Beasiswa);
			$this->db->join('setup_mahasiswa_diskon_sampai_lulus','setup_mahasiswa_diskon_sampai_lulus.MhswID=mahasiswa.ID');
			$this->db->join("JSON_TABLE (
				setup_mahasiswa_diskon_sampai_lulus.ListDiskon,
				'$[*]' COLUMNS (
					jb_json VARCHAR (50) path '$.JenisBiayaID',
					NESTED PATH '$.ListMasterDiskonID[*]' COLUMNS (diskon_json VARCHAR (200) path '$')
				)
			) json_diskon",'1=1');
		}
		
		
		//$this->db->order_by('Nama','ASC');
		$this->db->order_by('mahasiswa.NPM','ASC');
		
		$this->db->where('mahasiswa.jenis_mhsw','mhsw');
		
		
		$this->db->where('jenis_mhsw','mhsw');
		$this->db->group_by('mahasiswa.ID');
		return $this->db->count_all_results($this->table);
	}
	
	function getJadwalPresensiMhsw($tahunID, $mhswID)
	{
		$this->db->select('	detailkurikulum.ID AS DetailKurikulumID,
							detailkurikulum.MKKode,
							detailkurikulum.Nama,
							jadwal.DosenID,
							jadwal.DosenAnggota,
							jadwal.KelasID,
							jadwal.ID as JadwalID,
							jadwal.gabungan', false);
							
		$this->db->join('jadwal', 'jadwal.ID = rencanastudi.JadwalID', 'inner');
		$this->db->join('detailkurikulum', 'jadwal.DetailKurikulumID = detailkurikulum.ID', 'inner');
		
		$this->db->where('jadwal.Aktif', 'Ya');
		$this->db->where('rencanastudi.approval', '2');
		if (!empty($tahunID)) {
			$this->db->where('jadwal.TahunID', $tahunID);
		} if (!empty($mhswID)) {
			$this->db->where('rencanastudi.MhswID', $mhswID);
		}
		
		$this->db->group_by('jadwal.DetailKurikulumID');
		$this->db->group_by('jadwal.ID');
		
		$this->db->order_by('detailkurikulum.MKKode', 'ASC');
		$query			= $this->db->get('rencanastudi')->result();
		
		return $query;
	}
	
	function getJadwalPresensiDetail($jadwalID)
	{
		$this->db->select('	detailkurikulum.ID AS DetailKurikulumID,
							detailkurikulum.MKKode,
							detailkurikulum.Nama,
							jadwal.DosenID,
							jadwal.DosenAnggota,
							jadwal.KelasID,
							jadwal.gabungan,
							jadwalwaktu.ID AS JadwalWaktuID,
							jadwalwaktu.JadwalID,
							jadwalwaktu.TipeJadwal,
							jadwalwaktu.RuangID,
							jadwalwaktu.WaktuID,
							jadwal.JumlahPeserta,
							jadwalwaktu.Tanggal,
							jadwalwaktu.Pertemuan,
							jadwalwaktu.Sesi,
							jadwalwaktu.PokokBahasan', false);
		$this->db->join('jadwal', 'jadwal.DetailKurikulumID = detailkurikulum.ID', 'inner');
		$this->db->join('jadwalwaktu', 'jadwal.ID = jadwalwaktu.JadwalID', 'inner');
		
		$this->db->where('jadwal.Aktif', 'Ya');
		if (!empty($jadwalID)) {
			$this->db->where('jadwal.ID', $jadwalID);
		}
		
		$this->db->order_by('detailkurikulum.MKKode', 'ASC');
		$this->db->order_by('jadwalwaktu.Pertemuan', 'ASC');
		$this->db->order_by('jadwalwaktu.Sesi', 'ASC');
		$query			= $this->db->get('detailkurikulum')->result();
		
		return $query;
	}
	
	function getPresensiMhsw($mhswID,$jadwalID='')
	{
		$this->db->select('	presensimahasiswa.*,
							jenispresensi.Kode', false);
		$this->db->join('presensimahasiswa', 'presensimahasiswa.JadwalwaktuID = jadwalwaktu.ID', 'inner');
		$this->db->join('jenispresensi', 'presensimahasiswa.JenisPresensiID = jenispresensi.ID', 'inner');
		if (!empty($mhswID)) {
			$this->db->where('presensimahasiswa.MhswID', $mhswID);
		}
		if (!empty($jadwalID)){
			$this->db->where('jadwalwaktu.JadwalID',$jadwalID);
		}
		$query			= $this->db->get('jadwalwaktu')->result();
		return $query;
	}
	function get_akm_mhsw($MhswID){
		$mhsw = get_id($MhswID,'mahasiswa');

		$tahun = $this->db->query("SELECT TahunID from nilai where MhswID='$mhsw->ID' group by TahunID order by TahunID ASC ")->result();

		$result = array();
		foreach ($tahun as $key => $value) {
			$obj = new stdClass();
			$TahunID = $value->TahunID;
			$ipk = view_ipk($MhswID,$TahunID);
			$obj->TahunID = $TahunID;
			$obj->IPK = $ipk->IPK;
			$obj->SumTotalSKS = $ipk->JmlSKS;
			$obj->SumBobot = $ipk->JmlBobot;

			$result[] = $obj;
		}
		
		return $result;
	}
	
	function getApprovalRencanastudi($ProgramID,$ProdiID,$TahunMasuk,$TahunID){
		$this->db->select('	count( rencanastudi.ID ) AS totalData,
							rencanastudi.MhswID,
							rencanastudi.approval', false);
		$this->db->join('mahasiswa', 'mahasiswa.ID = rencanastudi.MhswID', 'inner');
		$this->db->where('rencanastudi.TahunID', $TahunID);
		if (!empty($ProgramID)) {
			$this->db->where('mahasiswa.ProgramID', $ProgramID);
		} if (!empty($ProdiID)) {
			$this->db->where('mahasiswa.ProdiID', $ProdiID);
		} if (!empty($TahunMasuk)) {
			$this->db->where('mahasiswa.TahunMasuk', $TahunMasuk);
		}

		$this->db->group_by('rencanastudi.MhswID');
		$this->db->group_by('rencanastudi.approval');
		$this->db->order_by('mahasiswa.TahunMasuk','DESC');
		$this->db->order_by('mahasiswa.NPM','ASC');
		$query = $this->db->get('rencanastudi')->result();
		return $query;
	}
	
	function getKRSMhsw($tahunID, $mhswID, $approval)
	{
		$this->db->select('	detailkurikulum.ID AS DetailKurikulumID,
							detailkurikulum.MKKode,
							detailkurikulum.Nama,
							jadwal.DosenID,
							jadwal.DosenAnggota,
							jadwal.KelasID,
							jadwal.ID as JadwalID,
							jadwal.gabungan', false);
							
		$this->db->join('jadwal', 'jadwal.ID = rencanastudi.JadwalID', 'inner');
		$this->db->join('detailkurikulum', 'jadwal.DetailKurikulumID = detailkurikulum.ID', 'inner');
		
		$this->db->where('jadwal.Aktif', 'Ya');
		$this->db->where('rencanastudi.approval', $approval);
		if (!empty($tahunID)) {
			$this->db->where('jadwal.TahunID', $tahunID);
		} if (!empty($mhswID)) {
			$this->db->where('rencanastudi.MhswID', $mhswID);
		}
		
		$this->db->group_by('jadwal.DetailKurikulumID');
		$this->db->group_by('jadwal.ID');
		
		$this->db->order_by('detailkurikulum.MKKode', 'ASC');
		$query			= $this->db->get('rencanastudi')->result();
		
		return $query;
	}
	
	function getTunggakanSmtLalu($mhswID,$tahunID){
		$tahun = get_id($tahunID,'tahun');

		$query = $this->db->query("SELECT 
								c.TahunMasuk,
								c.ProdiID,
								c.ID as MhswID,
								c.NPM,
								c.Nama,
								SUM(IFNULL(a.TotalTagihan, 0)) - SUM(IFNULL(a.JumlahDiskon,0)) AS TagihanTotal,
								SUM(IFNULL(d.TotalJumlah, 0)) AS BayarTotal,
								SUM(a.TotalTagihan) - SUM(IFNULL(d.TotalJumlah, 0)) - SUM(IFNULL(a.JumlahDiskon, 0)) AS Sisa
								FROM
								tagihan_mahasiswa a 
								INNER JOIN mahasiswa c 
								ON a.MhswID = c.ID 
								INNER JOIN programstudi b 
								ON b.ID = c.ProdiID 
								INNER JOIN fakultas e 
								ON b.fakultasID = e.ID
								inner join tahun t 
								on t.ID=a.Periode
								LEFT JOIN 
							    (SELECT 
							      TanggalBayarBank,
							      TagihanMahasiswaID,
							      SUM(JUmlah) AS TotalJumlah 
							    FROM
							      cicilan_tagihan_mahasiswa
							    GROUP BY TagihanMahasiswaID) AS d 
								ON a.ID = d.TagihanMahasiswaID 
								inner JOIN jenisbiaya g on g.ID=a.JenisBiayaID  
								WHERE a.Periode IS NOT NULL AND c.ProdiID IS NOT NULL 
								AND t.TahunID < '$tahun->TahunID' AND c.ID='$mhswID'   
								")->row();
		//var_dump($this->db->last_query());

		return $query;
	}
	
	function getDataTagihan($userID, $tahunID)
	{
		$this->db->select('	tagihan_mahasiswa.JenisBiayaID,
							tagihan_mahasiswa.TotalTagihan as Jumlah,
							jenisbiaya.Nama as namaBiaya,
							SUM( cicilan_tagihan_mahasiswa.Jumlah ) AS TotalCicilan,
							IF( cicilan_tagihan_mahasiswa.Jumlah IS NULL, tagihan_mahasiswa.TotalTagihan, ( tagihan_mahasiswa.Jumlah - SUM( cicilan_tagihan_mahasiswa.Jumlah ) ) ) AS Sisa,
							SUM(tagihan_mahasiswa.JumlahDiskon) as Diskon,
							tagihan_mahasiswa.Lunas,
							tagihan_mahasiswa.Status,
							tagihan_mahasiswa.Update', false);
		$this->db->join('cicilan_tagihan_mahasiswa', 'tagihan_mahasiswa.ID = cicilan_tagihan_mahasiswa.TagihanMahasiswaID', 'left');
		$this->db->join('jenisbiaya', 'tagihan_mahasiswa.JenisBiayaID = jenisbiaya.ID ', 'left');
		
		$this->db->where('tagihan_mahasiswa.MhswID', $userID);
		$this->db->where('tagihan_mahasiswa.Periode', $tahunID);
		$this->db->where('tagihan_mahasiswa.JenisMahasiswa', 'mhsw');
		$this->db->group_by('tagihan_mahasiswa.ID');
		$this->db->order_by('tagihan_mahasiswa.Tanggal', 'ASC');
		$result			= $this->db->get('tagihan_mahasiswa')->result();
		
		return $result;
	}
	
	function getDataCicilan($mhswID,$tahunID)
	{	
		$this->db->select('
							cicilan_tagihan_mahasiswa.ID,
							cicilan_tagihan_mahasiswa.TagihanMahasiswaID,
							cicilan_tagihan_mahasiswa.NoKwitansi,
							cicilan_tagihan_mahasiswa.TanggalBayarBank,
							cicilan_tagihan_mahasiswa.JenisBayar,
							cicilan_tagihan_mahasiswa.NamaBank,
							cicilan_tagihan_mahasiswa.JenisBiayaID,
							jenisbiaya.Nama as ItemTagihan,
							cicilan_tagihan_mahasiswa.Jumlah,
							tagihan_mahasiswa.Periode as TahunID,
							tahun.Nama as TahunBayar', false);
							
		if (!empty($mhswID)) {
			$this->db->where('tagihan_mahasiswa.MhswID', $mhswID);
		}
		if (!empty($mhswID)) {
			$this->db->where('tagihan_mahasiswa.Periode', $tahunID);
		}
		
		$this->db->join('cicilan_tagihan_mahasiswa', 'tagihan_mahasiswa.ID = cicilan_tagihan_mahasiswa.TagihanMahasiswaID', 'inner');
		$this->db->join('jenisbiaya', 'cicilan_tagihan_mahasiswa.JenisBiayaID = jenisbiaya.ID', 'inner');
		$this->db->join('tahun', 'tagihan_mahasiswa.Periode = tahun.ID', 'inner');
		
		$this->db->order_by('tagihan_mahasiswa.Periode', 'DESC');
		$query			= $this->db->get('tagihan_mahasiswa')->result();
		return $query;
	}
}
?>
