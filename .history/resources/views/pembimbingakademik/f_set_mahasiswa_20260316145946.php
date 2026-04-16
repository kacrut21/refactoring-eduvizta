<?php
if (empty($row) || !is_object($row)) {
	$row = (object) [];
}

if (!isset($row->ID)) {
	$row->ID = '';
}

if (!isset($row->Nama)) {
	$row->Nama = '';
}

if (empty($row->ID)) {
	$judul = $this->lang->line('title_add');
	$slog = $this->lang->line('slog_add');
	$btn = $this->lang->line('add');
} else {
	$judul = $this->lang->line('title_view');
	$slog = $this->lang->line('slog_view').'<b>'.$row->Nama.'</b>';
	$btn = $this->lang->line('edit');
}
?>

<div class="row">
	<div class="col-md-6">
		<form id="f_pembimbing1"  enctype="multipart/form-data">
			<div class="card">
				<div class="card-header">Mahasiswa Yang Belum Memiliki Bimbingan</div>
				<div class="card-body">
					<div class="form-row">
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0"><?=$this->lang->line('ProgramID');?> & <?=$this->lang->line('ProdiID');?></h5></label>
							<div class="row">
								<div class="col-md-6">
									<select id="ProgramID" class="form-control">
										<option value=""> -- <?=$this->lang->line('select').' '.$this->lang->line('ProgramID');?> -- </option>
										<?php foreach(get_all('program') as $row) {
											echo '<option value="'.$row->ID.'">'.$row->ProgramID.' || '.$row->Nama.'</option>';
										}
										?>
									</select>
								</div>
								<div class="col-md-6">
									<select id="ProdiID"  class="form-control">
										<?php 
										if(!in_array('SPR',explode(',',$this->session->userdata('LevelKode'))) )
										{
											$kar = get_id($this->session->userdata('UserID'),'user');
											$where="ID IN ($kar->ProdiID)";
											$this->db->where($where);
											$get_prodi = $this->db->get('programstudi')->result();
										}else{
											$get_prodi = $this->db->get('programstudi')->result();
										}
										
										foreach($get_prodi as $row) {
											echo '<option value="'.$row->ID.'">'.$row->ProdiID.' || '.get_field($row->JenjangID,'jenjang').' || '.$row->Nama.'</option>';
										}
										?>	
									</select>
								</div>
							</div>
						</div>
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Angkatan</h5></label>
								<div class="row">
									<div class="col-md-3">
										<select class="TahunMasuk form-control" id='TahunMasuk' >
											<?php foreach($this->m_mahasiswa->get_tahun() as $row) {
												echo '<option value="'.$row->TahunMasuk.'">'.$row->TahunMasuk.'</option>';
											}
											?>
										</select>
									</div>
									<div class="col-md-6">
										<input type="text" name="keyword" id="keyword" class="form-control" placeholder="<?=$this->lang->line('keyword')?>" > 
									</div>
									<div class="col-md-3">
										<button onclick="filter_mahasiswa();" class=' btn btn-bordered-danger  waves-effect waves-light btn-block' type="button"><i class='fa fa-search'></i> Cari</button>
									</div>
								</div>
						</div>
					</div>
					<div class="mahasiswa"></div>
				</div>
			</div>
		</form>
	</div>
	<div class="col-md-2">
		<div class="card">
			<div class="card-body">
				<button type="button" id="move_tambah" onclick="$('#f_pembimbing1').submit()" class="btn btn-bordered-success waves-effect waves-light btn-block btnEdit"> Move >> </button>
				<button type="button" id="move_delete" onclick="$('#f_pembimbing2').submit()" class="btn btn-bordered-primary waves-effect waves-light btn-block btnSave"> << Move </button>
				<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect waves-light btn-block"><?=$this->lang->line('back')?> <icon class="icon-share-alt icon-white-t"></icon></button>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<form id="f_pembimbing2"  enctype="multipart/form-data">
			<div class="card">
				<div class="card-header">Mahasiswa Yang Dibimbing</div>
				<div class="card-body">
					<div class="form-row">
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Pilih dosen wali</h5></label>
							<select id="pa" class="form-control">
								<option value=""> -- Pilih Dosen P.Akademik -- </option>
								<?php foreach($pembimbing as $row) {
									$s=($PembimbingIDactive == $row->ID)?'selected':'';
									echo '<option value="'.$row->ID.'" '.$s.'>'.$row->Nama.'</option>';
								}
								?>
							</select>
						</div>
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Mahasiswa Yang Dibimbing</h5></label>
							<div class="row">
								<div class="col-md-8">
									<input type="text" name="keyword" id="keyword2" class="form-control" placeholder="<?=$this->lang->line('keyword')?>" >
								</div>
								<div class="col-md-4">
									<button class='btn btn-bordered-danger waves-effect waves-light' type='button'onclick="filter_mahasiswa2()" ><i class='fa fa-search'></i> Cari</button> 
								</div>
							</div>
						</div>			
					</div>
					<div class="mahasiswa2"></div>	
				</div>
			</div>
		</form>
	</div>
</div>
<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->



<script type="text/javascript">

$(document).ready(function() {
$('#f_pembimbing1').submit(function() {
    $.ajax({
		type:'POST',
		url: "<?=base_url()?>index.php/c_pembimbing/save/3/?PembimbingID="+$("#pa").val(),
		data:$("input:checkbox[name='checkID1[]']:checked").serialize(),
		beforeSend:function(e){
			$("#move_tambah").html("<i class='fa fa-spin fa-spinner'></i> Loading...");
			$("#move_tambah").prop("disabled",true);
		},
		success:function(data){
			if(<?=$save?> == '1')
			{
				load_content('c_pembimbing/add_student/'+$("#pa").val());
			}
			
			$( ".alert-success" ).animate({
					backgroundColor: "#dff0d8"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#b6ef9e"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#dff0d8"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#b6ef9e"
			}, 1000 );
			
			$(".alert-success").show();
			$(".alert-success-content").html("<?=$this->lang->line('alert-success')?>");
			window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
		},
		error: function(data){
			$( ".alert-error" ).animate({
					backgroundColor: "#ec9b9b"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#df3d3d"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#ec9b9b"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#df3d3d"
			}, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("<?=$this->lang->line('alert-error')?>");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
		}
	});
	return false;
	});
	
	$('#f_pembimbing2').submit(function() {
    $.ajax({
		type:'POST',
		url: "<?=base_url()?>index.php/c_setpembimbing/delete/?PembimbingID="+$("#pa").val(),
		data:$("input:checkbox[name='checkID2[]']:checked").serialize(),
		beforeSend:function(e){
			$("#move_delete").html("<i class='fa fa-spin fa-spinner'></i> Loading...");
			$("#move_delete").prop("disabled",true);
		},
		success:function(data){
			if(<?=$save?> == '1')
			{
				load_content('c_pembimbing/add_student/'+$("#pa").val());
			}
			
			$( ".alert-success" ).animate({
					backgroundColor: "#dff0d8"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#b6ef9e"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#dff0d8"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#b6ef9e"
			}, 1000 );
			
			$(".alert-success").show();
			$(".alert-success-content").html("<?=$this->lang->line('alert-success')?>");
			window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
		},
		error: function(data){
			$( ".alert-error" ).animate({
					backgroundColor: "#ec9b9b"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#df3d3d"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#ec9b9b"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#df3d3d"
			}, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("<?=$this->lang->line('alert-error')?>");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
		}
	});
	return false;
	});
});

function checkall1(chkAll,checkid) {
	checkid=$("input:checkbox[name='checkID1[]']");
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID1[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID1[]']:checked").parents('tr').addClass('table-danger');
    }
}

function checkall2(chkAll,checkid) {
	checkid=$("input:checkbox[name='checkID2[]']");
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID2[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID2[]']:checked").parents('tr').addClass('table-danger');
    }
}



function filter_mahasiswa(url) {
	if(url == null)
	url = "<?=base_url()?>index.php/c_pembimbing/paging";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			ProgramID : $("#ProgramID").val(),
			ProdiID : $("#ProdiID").val(),
			TahunMasuk : $("#TahunMasuk").val(),
			keyword : $("#keyword").val()
		},
		beforeSend:function(e){
		$(".mahasiswa").html("<i class='fa fa-spin fa-spinner'></i> Memuat data...");
		},
		success: function(data) {
			$(".mahasiswa").html(data);
		}
	});
	return false;
}

function filter_mahasiswa2(url) {
	if(url == null)
	url = "<?=base_url()?>index.php/c_pembimbing/paging2";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			keyword : $("#keyword2").val(),
			PembimbingID : $("#pa").val()
		},
		beforeSend:function(e){
		$(".mahasiswa2").html("<i class='fa fa-spin fa-spinner'></i> Memuat data...");
		},
		success: function(data) {
			$(".mahasiswa2").html(data);
		}
	});
	return false;
}

filter_mahasiswa('<?=base_url()?>index.php/c_pembimbing/paging/0');
filter_mahasiswa2('<?=base_url()?>index.php/c_pembimbing/paging2/0');
</script>


<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
