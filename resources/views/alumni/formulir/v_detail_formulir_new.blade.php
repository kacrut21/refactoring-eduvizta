<div class="card">
	<div class="card-body">
		<div class="row mb-3">
			<div class="col-md-12">
				<div class="button-list">
					<!-- <a onclick="excel()" class="btn btn-bordered-success waves-effect  width-md waves-light"><i class="mdi mdi-download"></i> Download Excel</a>
					<a onclick="excelDikti()" class="btn btn-bordered-warning waves-effect  width-md waves-light"><i class="mdi mdi-download"></i> Download Excel Dikti</a> -->
					<a href="#<?= $this->uri->segment(1) ?>/add_formulir_default" class="btn btn-bordered-success waves-effect  width-md waves-light"><i class="mdi mdi-plus"></i> Pertanyaan Tambahan</a>
					<div class="btn-group">
						<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
						<div class="dropdown-menu">
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-download"></i> Download Excel</a>
							<a onclick="excelDikti()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-file"></i> Download Excel Dikti</a>
						</div>
					</div>
					<a onclick="load_modal('Import Data Tracer Study Alumni','migrasi_excel/view_modal/18')" class="btn btn-bordered-warning waves-effect  width-md waves-light"><i class="mdi mdi-download"></i> Import Dari Excel</a>
					<button class="btn btn-bordered-danger waves-effect  width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><i class="mdi mdi-delete"></i> <?=$this->lang->line('delete');?></button>  	
					<a href="#<?=$this->uri->segment(1)?>"class="btn btn-bordered-primary waves-effect  width-md waves-light"><i class="mdi mdi-arrow-left"></i> Kembali</a>
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-4">
				<label class="col-form-label">
					<h5 class="mb-0">Tahun Lulus</h5>
				</label>
				<select class="TahunLulus form-control" onchange="filter()">
					<option value=""> -- <?= $this->lang->line('view_all'); ?> -- </option>
					@foreach ($TahunMasuk as $row) {
						echo '<option value="' . $row->TahunMasuk . '">' . $row->TahunMasuk . '</option>';
					}
					?>
				</select>
			</div>
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Fakultas</h5></label>
				<select class="FakultasID form-control" onchange="changeprodi();">
					<?php
					$kar = get_id($this->session->userdata('EntityID'), 'karyawan');

					echo '<option value="">-- ' . $this->lang->line('view_all') . ' --</option>';

					foreach (get_all('fakultas') as $row) {
						echo '<option value="' . $row->ID . '">' . $row->Nama . '</option>';
					}
					?>
				</select>
			</div>
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
				<select class="ProdiID form-control" onchange="filter();">
				<?php 
				echo '<option value="">-- '.$this->lang->line('view_all').' --</option>';
				foreach(get_all('programstudi') as $row) {
					echo '<option value="'.$row->ProdiID.'">'.$row->ProdiID.' || '.get_field($row->JenjangID,'jenjang').' || '.$row->Nama.'</option>';
				}
				?>
				</select>
			</div>
			<div class="form-group col-md-12">
				<label class="col-form-label"><h5 class="mb-0"><?=$this->lang->line('keyword_legend');?></h5></label>
				<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="<?=$this->lang->line('keyword');?> .." />
			</div>
		</div>
	</div>
</div>
<div class="card">
	<div class="card-body">
		<div id="konten"></div>
	</div>
</div>
<script type="text/javascript">

function changeprodi(url){
	if (url == null) url = "{{ url($this->uri->segment(1)) }}/changeprodi"

	$.ajax({
		type: "POST",
		url: url,
		data: {
			FakultasID: $(".FakultasID").val()
		},
		success: function(data) {
			$(".ProdiID").html(data);
			$(".ProdiID").select2("destroy");
			autocompletebyclass('ProdiID', '', '-- Lihat Semua --');
			filter();
		}
	});
	return false;
}

function filter(url) {
	if(url == null)
	url = "{{ url() }}index.php/alumni_formulir/search_new_formulir";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			TahunLulus: $(".TahunLulus").val(),
			FakultasID: $(".FakultasID").val(),
			ProdiID: $(".ProdiID").val(),
			keyword: $(".keyword").val(),
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}

filter();

function excel()
{
	var TahunLulus 		= $(".TahunLulus").val();
	var ProdiID 		= $(".ProdiID").val();

	

	var link			= 'TahunLulus=' + TahunLulus + '&ProdiID=' +ProdiID;

	window.open('{{ url() }}index.php/alumni_formulir/new_tracer_excel?' + link,"_Blank");
}
function excelDikti()
{
	var TahunLulus 		= $(".TahunLulus").val();
	var ProdiID 		= $(".ProdiID").val();


	var link			= 'TahunLulus=' + TahunLulus + '&ProdiID=' +ProdiID;

	window.open('{{ url() }}index.php/alumni_formulir/new_tracer_excel_dikti?' + link,"_Blank");
}

function checkall(chkAll, checkid) {
		if (chkAll.checked) {
			$('input[name="checkID[]"]').attr('checked', true);
			$('input[name="checkID[]"]').prop('checked', true);
		} else {
			$('input[name="checkID[]"]').attr('checked', false);
			$('input[name="checkID[]"]').prop('checked', false);
		}
		$("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
	}
</script>
