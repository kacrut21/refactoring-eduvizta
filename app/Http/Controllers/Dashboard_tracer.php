<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class dashboard_tracer extends MY_Controller {
    var $Create;
    var $Update;
    var $Delete;
    var $array_colour;

	function __construct()
	{
		parent::__construct();
		$this->load->model('m_alumni_tbl_formulir','model');
			  
		if(!$this->session->userdata('username'))
		{
			redirect();
		}
		
		if(!get_cookie('language'))
		{
		$data['language'] = 'indonesia';
		$this->session->set_userdata($data); 
		}
		
        $this->load->language('header',get_cookie('language'));
        
		$this->Create=cek_level($this->session->userdata('LevelUser'),'dashboard_tracer','Create');
		$this->Update=cek_level($this->session->userdata('LevelUser'),'dashboard_tracer','Update');
		$this->Delete=cek_level($this->session->userdata('LevelUser'),'dashboard_tracer','Delete');

		$this->array_colour[1] 	= "#018fd9";
		$this->array_colour[2] 	= "#9c1e1f";
		$this->array_colour[3] 	= "#feee03";
		$this->array_colour[4] 	= "#273b92";
		$this->array_colour[5] 	= "#028041";
		$this->array_colour[6] 	= "#70bc38";
		$this->array_colour[7] 	= "#4d2c7d";
		$this->array_colour[8] 	= "#f08618";
		$this->array_colour[9] 	= "#724588";
		$this->array_colour[10] = "#f6f5bc";

	}
		
	function index($offset=0)
	{
        echo create_breadcrumb();
        $data['Create']=$this->Create;
        $data['Delete']=$this->Delete;
		$data['identitas'] = get_id("1", "identitas");
		if($data['row']){
			$data['save']=2;
		}else{
			$data['save']=1;
		}
		
		$this->load->view('alumni/dashboard_tracer',$data);
	}

	function countALL(){

		$post = $this->input->post(null, true);

		$TahunLulus = $post['TahunLulus'];
		$FakultasID = $post['FakultasID'];
		
		
		#Get Jawaban
		$this->db->select('alumni_tbl_tracer_default.id, alumni_tbl_tracer_default.FakultasID, alumni_tbl_tracer_default.nim');
		$this->db->join("mahasiswa","mahasiswa.NPM=alumni_tbl_tracer_default.nim","inner");

		if($TahunLulus)
			$this->db->where("alumni_tbl_tracer_default.TahunLulus", $TahunLulus);

		if($FakultasID)
			$this->db->where("alumni_tbl_tracer_default.FakultasID", $FakultasID);

		
			

		$tracer = $this->db->get('alumni_tbl_tracer_default')->result(); 

		$data_count_jawab = array();
		$allTracer 			= 0;
		foreach($tracer as $valtracer){
			$data_count_jawab[$valtracer->FakultasID] += 1;
			$allTracer += 1;
		}

		#Get All Fakultas
		$this->db->select('ID, Nama');
		$fakultas = $this->db->get('fakultas')->result(); 
		
		$data_fakultas = array();
		foreach($fakultas as $valfakultas){
			$data_fakultas[$valfakultas->ID] = array(	"Nama"=>"Fakultas ".$valfakultas->Nama,
														"count"=> ($data_count_jawab[$valfakultas->ID]) ? $data_count_jawab[$valfakultas->ID] : 0,
														"color"=>$this->array_colour[$valfakultas->ID]);
		}

		$result['total_tracer'] 	= $allTracer;
		$result['tracer_fakultas'] 	= $data_fakultas;


		echo json_encode($result);
	}

	function mencariPekerjaan(){
	
		$post = $this->input->post(null, true);

		$TahunLulus = $post['TahunLulus'];
		$FakultasID = $post['FakultasID'];
		
		
		#Get Jawaban
		$this->db->select('alumni_tbl_tracer_default.*');
		$this->db->join("mahasiswa","mahasiswa.NPM=alumni_tbl_tracer_default.nim","inner");

		if($TahunLulus)
			$this->db->where("alumni_tbl_tracer_default.tahunlulus", $TahunLulus);

		if($FakultasID)
			$this->db->where("alumni_tbl_tracer_default.FakultasID", $FakultasID);

		
			

		$tracer_alumni 	= $this->db->get('alumni_tbl_tracer_default')->result(); 
		$data_kusioner 	= array();
		$data_kusioner2 	= array();

		$bulan_sebelum_lulus_1_3 	= array();
		$bulan_sebelum_lulus_4_6 	= array();

		$bulan_sesudah_lulus_1_3 	= array();
		$bulan_sesudah_lulus_4_6 	= array();

		$bulan_sesudah_lulus_lebih_6 	= array();

		foreach($tracer_alumni as $valtracer){
			$data_kusioner[$valtracer->nim] = json_decode($valtracer->kuisioner, true);
			#Kondisi Mencari Pekerjaan Sebelum Lulus
			if ($data_kusioner[$valtracer->nim]['f301'] != 3) {
				if ($data_kusioner[$valtracer->nim]['f301'] == 1) {
					if(!empty($data_kusioner[$valtracer->nim]['f302']) || $data_kusioner[$valtracer->nim]['f302'] != 0){
						if((int)$data_kusioner[$valtracer->nim]['f302'] >= 1 || (int)$data_kusioner[$valtracer->nim]['f302'] <= 3){
							$bulan_sebelum_lulus_1_3[$valtracer->FakultasID] += 1;
						}elseif((int)$data_kusioner[$valtracer->nim]['f302'] > 3 || (int)$data_kusioner[$valtracer->nim]['f302'] <= 6){
							$bulan_sebelum_lulus_4_6[$valtracer->FakultasID] += 1;
						}
					}
				}
					
				if ($data_kusioner[$valtracer->nim]['f301'] == 2) {
					#Kondisi Mencari Pekerjaan Setelah Lulus
					if(!empty($data_kusioner[$valtracer->nim]['f303']) || $data_kusioner[$valtracer->nim]['f303'] != 0){
						if((int)$data_kusioner[$valtracer->nim]['f303'] >= 1 || (int)$data_kusioner[$valtracer->nim]['f303'] <= 3){
							$bulan_sesudah_lulus_1_3[$valtracer->FakultasID] += 1;
						}elseif((int)$data_kusioner[$valtracer->nim]['f303'] > 3 || (int)$data_kusioner[$valtracer->nim]['f303'] <= 6){
							$bulan_sesudah_lulus_4_6[$valtracer->FakultasID] += 1;
						}elseif((int)$data_kusioner[$valtracer->nim]['f303'] > 6){
							$bulan_sesudah_lulus_lebih_6 += 1;
						}
					}
				}
			}
		}
	
		#Get All Fakultas
		$this->db->select('ID, Nama');
		$fakultas = $this->db->get('fakultas')->result(); 
		
		$data_fakultas = array();
		foreach($fakultas as $valfakultas){
			$data_fakultas[$valfakultas->ID] = array(	"Nama"=>$valfakultas->Nama,
														"color"=>$this->array_colour[$valfakultas->ID],
														"bulan_sebelum_lulus_1_3"=> ($bulan_sebelum_lulus_1_3[$valfakultas->ID]) ? $bulan_sebelum_lulus_1_3[$valfakultas->ID] : 0,
														"bulan_sebelum_lulus_4_6"=> ($bulan_sebelum_lulus_4_6[$valfakultas->ID]) ? $bulan_sebelum_lulus_4_6[$valfakultas->ID] : 0,
														"bulan_sesudah_lulus_1_3"=> ($bulan_sesudah_lulus_1_3[$valfakultas->ID]) ? $bulan_sesudah_lulus_1_3[$valfakultas->ID] : 0,
														"bulan_sesudah_lulus_4_6"=> ($bulan_sesudah_lulus_4_6[$valfakultas->ID]) ? $bulan_sesudah_lulus_4_6[$valfakultas->ID] : 0,
														"bulan_sesudah_lulus_lebih_6"=> ($bulan_sesudah_lulus_lebih_6[$valfakultas->ID]) ? $bulan_sesudah_lulus_lebih_6[$valfakultas->ID] : 0,
													);
		}

		$result['tracer_fakultas'] 	= $data_fakultas;
	

		echo json_encode($result);
	}

	function mendapatPekerjaan(){

		$post = $this->input->post(null, true);

		$TahunLulus = $post['TahunLulus'];
		$FakultasID = $post['FakultasID'];
		

		#Get Jawaban
		$this->db->select('alumni_tbl_tracer_default.*');
		$this->db->join("mahasiswa","mahasiswa.NPM=alumni_tbl_tracer_default.nim","inner");

		if($TahunLulus)
			$this->db->where("alumni_tbl_tracer_default.tahunlulus", $TahunLulus);

		if($FakultasID)
			$this->db->where("alumni_tbl_tracer_default.FakultasID", $FakultasID);

		
			 

		$tracer_alumni 	= $this->db->get('alumni_tbl_tracer_default')->result(); 
		$data_kusioner 	= array();

		$bulan_1 			= array();
		$bulan_2 			= array();
		$bulan_3 			= array();
		$bulan_4_6 			= array();
		$bulan_7_1 			= array();
		$bulan_12_lebih 	= array();

		foreach($tracer_alumni as $valtracer){
			$data_kusioner[$valtracer->nim] = json_decode($valtracer->kuisioner, true);

			if(!empty($data_kusioner[$valtracer->nim]['f502'])){
				$lama_bulan_mendapatkan = $data_kusioner[$valtracer->nim]['f502'];
			}else{
				$lama_bulan_mendapatkan = $data_kusioner[$valtracer->nim]['f506'];
			}
			
			#Kondisi Mendapat Pekerjaan
			if(!empty($lama_bulan_mendapatkan)){
				if($lama_bulan_mendapatkan == 1)
				{
					$bulan_1[$valtracer->FakultasID] += 1;
				}
				elseif($lama_bulan_mendapatkan == 2)
				{
					$bulan_2[$valtracer->FakultasID] += 1;
				}
				elseif($lama_bulan_mendapatkan == 3)
				{
					$bulan_3[$valtracer->FakultasID] += 1;
				}
				elseif($lama_bulan_mendapatkan >= 4 || $lama_bulan_mendapatkan <= 6)
				{
					$bulan_4_6[$valtracer->FakultasID] += 1;
				}
				elseif($lama_bulan_mendapatkan >= 7 || $lama_bulan_mendapatkan <= 12)
				{
					$bulan_7_1[$valtracer->FakultasID] += 1;
				}
				elseif($lama_bulan_mendapatkan > 12)
				{
					$bulan_12_lebih[$valtracer->FakultasID] += 1;
				}
			}
		}

		#Get All Fakultas
		$this->db->select('ID, Nama');
		$fakultas = $this->db->get('fakultas')->result(); 
		
		$data_fakultas = array();
		foreach($fakultas as $valfakultas){
			$data_fakultas[$valfakultas->ID] = array(	"Nama"=>$valfakultas->Nama,
														"color"=>$this->array_colour[$valfakultas->ID],
														"1_bulan"=> ($bulan_1[$valfakultas->ID]) ? $bulan_1[$valfakultas->ID] : 0,
														"2_bulan"=> ($bulan_2[$valfakultas->ID]) ? $bulan_2[$valfakultas->ID] : 0,
														"3_bulan"=> ($bulan_3[$valfakultas->ID]) ? $bulan_3[$valfakultas->ID] : 0,
														"4_sampai_6_bulan"=> ($bulan_4_6[$valfakultas->ID]) ? $bulan_4_6[$valfakultas->ID] : 0,
														"7_sampai_1_tahun"=> ($bulan_7_1[$valfakultas->ID]) ? $bulan_7_1[$valfakultas->ID] : 0,
														"lebih_1_tahun"=> ($bulan_12_lebih[$valfakultas->ID]) ? $bulan_12_lebih[$valfakultas->ID] : 0,
													);
		}

		$result['tracer_fakultas'] 	= $data_fakultas;
	
		echo json_encode($result);
	}

	function jenisPerusahaan(){

		$post = $this->input->post(null, true);

		$TahunLulus = $post['TahunLulus'];
		$FakultasID = $post['FakultasID'];
		

		#Get Jawaban f1101
		$this->db->select('alumni_tbl_tracer_default.*');
		$this->db->join("mahasiswa","mahasiswa.NPM=alumni_tbl_tracer_default.nim","inner");

		if($TahunLulus)
			$this->db->where("alumni_tbl_tracer_default.tahunlulus", $TahunLulus);

		if($FakultasID)
			$this->db->where("alumni_tbl_tracer_default.FakultasID", $FakultasID);

		
			

		$tracer_alumni 	= $this->db->get('alumni_tbl_tracer_default')->result(); 
		$data_kusioner 	= array();

		$instansi_pemerintah 	= array();
		$bumn 					= array();
		$multilateral 			= array();
		$swadaya 				= array();
		$swasta 				= array();
		$wiraswasta 			= array();
		$lainnya 				= array();

		foreach($tracer_alumni as $valtracer){
			$data_kusioner[$valtracer->nim] = json_decode($valtracer->kuisioner, true);

			#Kondisi Jenis Pekerjaan
			if(!empty($data_kusioner[$valtracer->nim]['f1101'])){
				if($data_kusioner[$valtracer->nim]['f1101'] == 1)
				{
					$instansi_pemerintah[$valtracer->FakultasID] += 1;
				}
				elseif($data_kusioner[$valtracer->nim]['f1101'] == 6)
				{
					$bumn[$valtracer->FakultasID] += 1;
				}
				elseif($data_kusioner[$valtracer->nim]['f1101'] == 7)
				{
					$multilateral[$valtracer->FakultasID] += 1;
				}
				elseif($data_kusioner[$valtracer->nim]['f1101'] == 2)
				{
					$swadaya[$valtracer->FakultasID] += 1;
				}
				elseif($data_kusioner[$valtracer->nim]['f1101'] == 3)
				{
					$swasta[$valtracer->FakultasID] += 1;
				}
				elseif($data_kusioner[$valtracer->nim]['f1101'] == 4)
				{
					$wiraswasta[$valtracer->FakultasID] += 1;
				}
				else
				{
					$lainnya[$valtracer->FakultasID] += 1;
				}
			}
		}

		#Get All Fakultas
		$this->db->select('ID, Nama');
		$fakultas = $this->db->get('fakultas')->result(); 
		
		$data_fakultas = array();
		foreach($fakultas as $valfakultas){
			$data_fakultas[$valfakultas->ID] = array(	"Nama"=>$valfakultas->Nama,
														"color"=>$this->array_colour[$valfakultas->ID],
														"instansi_pemerintah"=> ($instansi_pemerintah[$valfakultas->ID]) ? $instansi_pemerintah[$valfakultas->ID] : 0,
														"bumn"=> ($bumn[$valfakultas->ID]) ? $bumn[$valfakultas->ID] : 0,
														"multilateral"=> ($multilateral[$valfakultas->ID]) ? $multilateral[$valfakultas->ID] : 0,
														"swadaya"=> ($swadaya[$valfakultas->ID]) ? $swadaya[$valfakultas->ID] : 0,
														"swasta"=> ($swasta[$valfakultas->ID]) ? $swasta[$valfakultas->ID] : 0,
														"wiraswasta"=> ($wiraswasta[$valfakultas->ID]) ? $wiraswasta[$valfakultas->ID] : 0,
														"lainnya"=> ($lainnya[$valfakultas->ID]) ? $lainnya[$valfakultas->ID] : 0,
													);
		}

		$result['tracer_fakultas'] 	= $data_fakultas;


		echo json_encode($result);
	}

	function perbandinganTracer(){

		$post = $this->input->post(null, true);

		$TahunLulus = $post['TahunLulus'];
		$FakultasID = $post['FakultasID'];
		
		#Get Jawaban 
		$this->db->select('alumni_tbl_tracer_default.*,programstudi.ID as prodiIDMhsw ');
		$this->db->join("mahasiswa","mahasiswa.NPM=alumni_tbl_tracer_default.nim","inner");
		$this->db->join("programstudi","mahasiswa.ProdiID=programstudi.ID","inner");

		if($TahunLulus)
			$this->db->where("alumni_tbl_tracer_default.tahunlulus", $TahunLulus);

		if($FakultasID)
			$this->db->where("alumni_tbl_tracer_default.FakultasID", $FakultasID);


		$tracer_alumni 	= $this->db->get('alumni_tbl_tracer_default')->result(); 
	
		$data_kusioner_isi 	= array();

		foreach($tracer_alumni as $valtracer){
			$data_kusioner_isi[$valtracer->prodiIDMhsw] += 1;
		}


		#Get Prodi
		$this->db->select('ID, FakultasID, Nama, JenjangID');
		$this->db->order_by('FakultasID', 'ASC');
		$prodi = $this->db->get('programstudi')->result();

		$data_prodi = array();
		foreach($prodi as $valprodi){
			#Count All Alumni
			$this->db->where("mahasiswa.StatusMhswID", '1');
			$this->db->where("mahasiswa.ProdiID", $valprodi->ID);
			$this->db->join('keteranganstatusmahasiswa', 'keteranganstatusmahasiswa.MhswID = mahasiswa.ID', 'left');

			if($TahunLulus)
				$this->db->where("YEAR(keteranganstatusmahasiswa.Tgl)", $TahunLulus);

			$totalalumni = $this->db->count_all_results('mahasiswa');

			$terisi_per_prodi = $data_kusioner_isi[$valprodi->ID];

			$data_prodi[$valprodi->FakultasID][] = array(	"ID"=>$valprodi->ID,
															"Nama"=> get_field($valprodi->JenjangID,'jenjang')." - ".$valprodi->Nama,
															"Sudah"=> ($terisi_per_prodi) ? $terisi_per_prodi : 0,
															"Belum"=> $totalalumni-$terisi_per_prodi,
															"Total"=> ($totalalumni) ? $totalalumni : 0);
		}

		#Get All Fakultas
		$this->db->select('ID, Nama');
		if($FakultasID)
		$this->db->where("fakultas.ID", $FakultasID);
		$fakultas = $this->db->get('fakultas')->result(); 
		
		$data_fakultas = array();
		foreach($fakultas as $valfakultas){
			$data_fakultas[$valfakultas->ID] = array(	"Nama"=>$valfakultas->Nama,
														"Data"=> $data_prodi[$valfakultas->ID]
													);
		}
	
		$result['tracer_fakultas'] 	= $data_fakultas;
		
		echo json_encode($result);
	}

	function perPertanyaan(){

		#Array Pertanyaan
		$pertanyaan['f8'] 					= "Jelaskan status Anda saat ini?";
		$pertanyaan['f504']['p'] 			= "Apakah anda telah mendapatkan pekerjaan <= 6 bulan / termasuk bekerja sebelum lulus ?";
		$pertanyaan['f504']['f502'] 		= "Dalam berapa bulan anda mendapatkan pekerjaan ?";
		$pertanyaan['f504']['f505'] 		= "Berapa rata-rata pendapatan anda per bulan ? (take home pay)?";
		$pertanyaan['f510']['p'] 			= "Dimana lokasi tempat Anda bekerja?";
		$pertanyaan['f510']['f5a1'] 		= "Propinsi:";
		$pertanyaan['f510']['f5a2'] 		= "Kab/Kota:";
		$pertanyaan['f1101'] 				= "Apa jenis perusahaan/instansi/institusi tempat anda bekerja sekarang?";
		$pertanyaan['f5b'] 					= "Apa nama perusahaan/kantor tempat Anda bekerja?";
		$pertanyaan['f5c'] 					= "Bila berwiraswasta, apa posisi/jabatan Anda saat ini ? (Apabila F8 menjawab [3] Wiraswasta)";
		$pertanyaan['f5d'] 					= "Apa tingkat tempat kerja Anda?";
		$pertanyaan['f18']['p']				= "Pertanyaan studi lanjut (Apabila F8 menjawab [4] Melanjutkan Pendidikan)";
		$pertanyaan['f18']['f18a'] 			= "Sumber Biaya :";
		$pertanyaan['f18']['f18b'] 			= "Perguruan Tinggi :";
		$pertanyaan['f18']['f18c'] 			= "Program Studi :";
		$pertanyaan['f18']['f18d'] 			= "Tanggal Masuk :";
		$pertanyaan['f12'] 					= "Sebutkan sumberdana dalam pembiayaan kuliah? (bukan ketika Studi Lanjut) ";

		// print_r($pertanyaan);
		// exit;

		$post = $this->input->post(null, true);

		$TahunLulus = $post['TahunLulus'];
		$FakultasID = $post['FakultasID'];
		

		
		#Get Jawaban
		$this->db->select('alumni_tbl_tracer_default.*');
		$this->db->join("mahasiswa","mahasiswa.NPM=alumni_tbl_tracer_default.nim","inner");

		if($TahunLulus)
			$this->db->where("alumni_tbl_tracer_default.tahunlulus", $TahunLulus);

		if($FakultasID)
			$this->db->where("alumni_tbl_tracer_default.FakultasID", $FakultasID);

		
			

		$tracer_alumni 	= $this->db->get('alumni_tbl_tracer_default')->result(); 
		$data_kusioner 	= array();
		
		$responden = array();
		foreach($tracer_alumni as $valtracer){
			$data_kusioner[$valtracer->nim] = json_decode($valtracer->kuisioner, true);

			#Kondisi Jenis Pekerjaan
			if(!empty($data_kusioner[$valtracer->nim]['f8'])){
				$responden['f8'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f502'])){
				$responden['f502'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f505'])){
				$responden['f505'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f5a1'])){
				$responden['f5a1'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f5a2'])){
				$responden['f5a2'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f1101'])){
				$responden['f1101'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f5b'])){
				$responden['f5b'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f5c'])){
				$responden['f5c'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f5d'])){
				$responden['f5d'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f18a'])){
				$responden['f18a'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f18b'])){
				$responden['f18b'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f18c'])){
				$responden['f18c'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f18d'])){
				$responden['f18d'] += 1;
			}

			if(!empty($data_kusioner[$valtracer->nim]['f12'])){
				$responden['f12'] += 1;
			}

		}

		$data_responden = array();
		foreach($pertanyaan as $key => $value){
			if(is_array($value)){
				$responden_sub = array();
				foreach($value as $keysub=> $valsub){
					if($keysub != 'p'){
						$responden_sub[$keysub] = array("PertanyaanSub"=>$valsub,
														"Responden"=>($responden[$keysub]) ? $responden[$keysub] : 0);
					}
				}
				$data_responden[$key] = array("Pertanyaan"=>$value['p'],
												"count"=>count($responden_sub),
												"Sub"=>$responden_sub);
			}else{
				$data_responden[$key] = array(	"Pertanyaan"=>$value,
												"Responden"=>($responden[$key]) ? $responden[$key] : 0);
			}
			
		}

		$result['tracer_fakultas'] 	= $data_responden;


		echo json_encode($result);

	}
}
?>