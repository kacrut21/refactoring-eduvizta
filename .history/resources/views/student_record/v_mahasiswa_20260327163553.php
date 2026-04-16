<?php
$trans = static function ($key, $default = '') {
	$value = __('mahasiswa.' . $key);
	return $value === 'mahasiswa.' . $key ? $default : $value;
};

$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<div class="card">
	<div class="card-body">
		<div class="row">
			<div class="col-md-12">
				<div class="button-list">
					<div class="btn-group">
						<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
						<div class="dropdown-menu">
							<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> <?=$trans('pdf', 'PDF');?></a>
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> <?=$trans('excel', 'Excel');?></a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0"><?=$trans('ProgramID', 'Program');?></h5></label>
				<select class="ProgramID form-control">
					<option value=""> -- <?=$trans('view_all', 'Lihat Semua');?> -- </option>
					<?php foreach(get_all('program') as $row) {
						echo '<option value="'.$row->ID.'">'.$row->ProgramID.' || '.$row->Nama.'</option>';
					}
					?>
				</select>
			</div>
			
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0"><?=$trans('ProdiID', 'Program Studi');?></h5></label>
				<select class="ProdiID form-control" onchange="changekelas();changebeasiswa();">
				<?php 
				echo '<option value="">-- '.$trans('view_all', 'Lihat Semua').' --</option>';
				
				foreach(get_all('programstudi') as $row) {
					echo '<option value="'.$row->ID.'">'.$row->ProdiID.' || '.get_field($row->JenjangID,'jenjang').' || '.$row->Nama.'</option>';
				}
				?>
				</select>
			</div>
					
			<!-- <div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Kelas</h5></label>
				<select class="KelasID form-control">
					<option value=""> -- Pilih -- </option>							
				</select>
			</div> -->
					
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0"><?=$trans('StatusMhswID', 'Status Mahasiswa');?></h5></label>
				<select class="StatusMhswID form-control" >
					<option value=""> -- <?=$trans('view_all', 'Lihat Semua');?> -- </option>
					<?php foreach(get_all('statusmahasiswa') as $row) {
						echo '<option value="'.$row->ID.'">'.$row->Nama.'</option>';
					}
					?>
				</select>
			</div>
			
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0"><?=$trans('TahunMasuk', 'Tahun Masuk');?></h5></label>
				<select class="TahunMasuk form-control">
					<option value=""> -- <?=$trans('view_all', 'Lihat Semua');?> -- </option>
					<?php foreach(($tahunList ?? []) as $row) {
						echo '<option value="'.$row->TahunMasuk.'">'.$row->TahunMasuk.'</option>';
					}
					?>
				</select>
			</div>

			<div class="form-group col-md-4">
			<label class="col-form-label"><h5 class="mb-0">Semester Masuk</h5></label>
			<select class="semesterMasuk form-control" >
					<option value=""> -- Lihat Semua -- </option>							
					<option value="1"> Ganjil </option>							
					<option value="2"> Genap </option>							
				</select>
			</div>
			
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Status Pindahan</h5></label>
				<!-- onchange="filter()" -->
				<select class="statusPindahan form-control" >
					<option value=""> -- Lihat Semua -- </option>							
					<option value="B"> Baru </option>							
					<option value="P"> Pindahan </option>							
				</select>
			</div>

			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Beasiswa</h5></label>
				<!-- onchange="filter()"  -->
				<select class="Beasiswa form-control" id="Beasiswa">
					<?php /* $<option value="">-- Lihat Semua --</option>
					<?php 
					this->db->where('hide','0');
					$disk = $this->db->get('daftar_diskon')->result();
					foreach($disk as $row){?>
					<option value="<?=$row->DiscountID?>"><?=$row->KodeDiskon.' | '.$row->NamaDiskon?></option>
					<?php }?> */
					?>
				</select>
			</div>
			
			<div class="form-group col-md-7">
				<label class="col-form-label"><h5 class="mb-0"><?=$trans('keyword_legend', 'Kata Kunci');?></h5></label>
				<input type="text" class="form-control keyword"  placeholder="<?=$trans('keyword', 'Kata Kunci');?> .." />
			</div>
			<div class="form-group col-md-1">
				<label class="col-form-label d-block"><h5 class="mb-0">&nbsp;</h5></label>
				<button class="btn btn-bordered-success waves-effect waves-light" onclick="filter()"><?=$trans('search', 'Cari');?></button>
			</div>
		</div>
	</div>
</div>
<div class="card">
	<div class="card-body">
		<div id="konten"></div>
	</div>
</div>
<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script type="text/javascript">	

autocompletebyclass('ProgramID','','-- Lihat Semua --');
autocompletebyclass('ProdiID','','-- Lihat Semua --');
autocompletebyclass('KelasID','','-- Lihat Semua --');
autocompletebyclass('StatusMhswID','','-- Lihat Semua --');
autocompletebyclass('TahunMasuk','','-- Lihat Semua --');
autocompletebyclass('statusPindahan','','-- Lihat Semua --');
autocompletebyclass('Beasiswa','','-- Lihat Semua --');
autocompletebyclass('semesterMasuk','','-- Lihat Semua --');

var sudahsatu = 0;
function changekelas(){	
	$.ajax({
		url:"<?=$baseUrl?>c_kelas/changekelas",
		type:"POST",
		data: {
			ProdiID : $(".ProdiID").val()
			},
		success: function(data){
			if($(".ProdiID").val() == '') {
				$('.KelasID').attr('disabled',true);
			}
			else {
				$('.KelasID').removeAttr('disabled');
			}
			$(".KelasID").html(data);
			if(sudahsatu == 0){
				filter();	
			}
		}
	});
}
changekelas();

function filter(url) {
	if(url == null)
	url = "<?=$baseUrl?><?=$prefix?>/search";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			ProgramID : $(".ProgramID").val(),
			ProdiID : $(".ProdiID").val(),
			TahunMasuk : $(".TahunMasuk").val(),
			StatusMhswID : $(".StatusMhswID").val(),
			JenjangID : $(".JenjangID").val(),
			KelasID : $(".KelasID").val(),
			keyword : $(".keyword").val(),
			statusPindahan: $(".statusPindahan").val(),
			SecondGeneration: $(".SecondGeneration").val(),
			Beasiswa: $(".Beasiswa").val(),
			semesterMasuk: $(".semesterMasuk").val(),
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}

$('.keyword').on('keypress',function(e) {
    if(e.which == 13) {
        filter();
    }
});

function pdf(){
	var programID 		= $(".ProgramID").val();
	var prodiID 		= $(".ProdiID").val();
	var kelasID 		= $(".KelasID").val();
	var tahunMasuk 		= $(".TahunMasuk").val();
	var semesterMasuk 	= $(".semesterMasuk").val();
	var statusMhswID 	= $(".StatusMhswID").val();
	var statusPindahan 	= $(".statusPindahan").val();
	var SecondGeneration = $(".SecondGeneration").val();
	var Beasiswa 		= $(".Beasiswa").val();
	var keyword 		= $(".keyword").val();
	
	if (prodiID == '') {
		alert("Maaf, anda harus memilih program studi untuk cetak ke PDF, Karena PDF Tidak dapat memuat data yang banyak.");
	} else {
		// window.open('<?=base_url()?>index.php/c_student_record/pdf/?ProdiID='+$(".ProdiID").val(),"_Blank");
		var link			= 'ProgramID=' + programID
							+ '&ProdiID=' + prodiID
							+ '&kelasID=' + kelasID
							+ '&StatusMhswID=' + statusMhswID
							+ '&TahunMasuk=' + tahunMasuk
							+ '&SecondGeneration=' + SecondGeneration
							+ '&semesterMasuk=' + semesterMasuk
							+ '&Beasiswa=' + Beasiswa
							+ '&keyword=' + keyword
							+ '&statusPindahan=' + statusPindahan;
		
		window.open('<?=$baseUrl?><?=$prefix?>/pdf/?' + link,"_Blank");
	}
}
	
function excel()
{
	var programID 		= $(".ProgramID").val();
	var prodiID 		= $(".ProdiID").val();
	var kelasID 		= $(".KelasID").val();
	var tahunMasuk 		= $(".TahunMasuk").val();
	var semesterMasuk 	= $(".semesterMasuk").val();
	var statusMhswID 	= $(".StatusMhswID").val();
	var statusPindahan 	= $(".statusPindahan").val();
	var SecondGeneration = $(".SecondGeneration").val();
	var Beasiswa 		= $(".Beasiswa").val();
	var keyword 		= $(".keyword").val();

	var link			= 'ProgramID=' + programID
							+ '&ProdiID=' + prodiID
							+ '&kelasID=' + kelasID
							+ '&StatusMhswID=' + statusMhswID
							+ '&TahunMasuk=' + tahunMasuk
							+ '&SecondGeneration=' + SecondGeneration
							+ '&semesterMasuk=' + semesterMasuk
							+ '&Beasiswa=' + Beasiswa
							+ '&keyword=' + keyword
							+ '&statusPindahan=' + statusPindahan;
	
	window.open('<?=$baseUrl?><?=$prefix?>/excel/?' + link,"_Blank");
}

function excelfed(){
			var ProgramID = $(".ProgramID").val();
			var ProdiID = $(".ProdiID").val();
			var TahunMasuk = $(".TahunMasuk").val();
			var StatusMhswID = $(".StatusMhswID").val();
			var JenjangID = $(".JenjangID").val();
		window.open('<?=$baseUrl?><?=$prefix?>/excelfed/?ProgramID='+ProgramID+'&ProdiID='+ProdiID+'&TahunMasuk='+TahunMasuk+'&StatusMhswID='+StatusMhswID,"_Blank");
}


function checkall(chkAll,checkid) {
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
		$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
    }
}

function changebeasiswa(){
	$.ajax({
		url:"<?=$baseUrl?><?=$prefix?>/list_diskon",
		type:"POST",
		data: {
			ProdiID : $(".ProdiID").val()
		},
		success: function(data){
			$(".Beasiswa").html(data);
			autocomplete('Beasiswa');
		}
	});
}
changebeasiswa()

</script>

<!------------------------------------------------------------------ End Javascript Area ----------------------------------------------------------------