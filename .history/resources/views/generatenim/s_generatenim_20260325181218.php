<?php
$trans = static function ($key, $default = '') {
	$value = __('mahasiswa.' . $key);
	return $value === 'mahasiswa.' . $key ? $default : $value;
};

$baseUrl = rtrim(url('/'), '/') . '/';
$Qlvl = \Illuminate\Support\Facades\DB::table('leveluser')
	->where('USerID', session('UserID'))
	->first();
?>

<p><?=$total_row?></p>

<button class='btn btn-bordered-primary waves-effect waves-light mb-2' id="btnGenerate" type='button' data-placement="top" data-toggle="modal">Generate <?=$trans('NPM', 'NIM')?></button>

<form id="f_generatenim" action="<?=$baseUrl . encrypt_url('c_generatenim/generate')?>" >
		<div class="table-responsive">
			
			<table class="table table-hover table-bordered tablesorter">
				<thead class="bg-primary text-white">
					<tr>
					  
					  <?php if($Update == 'YA') { ?>
						<th width="2%">
							<div class="checkbox checkbox-info">
								<input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_generatenim')); show_btnGenerate();">
								<label for="checkAll"></label>
							</div>
						</th>
					  <?php } ?>
					  
						<th class="text-center" width="2%">No.</th>
						<th class="text-center" width="10%">No Ujian</th>
						<th class="text-center" width="33%"><?=$trans('Nama', 'Nama')?></th>
						<th class="text-center" width="15%">Gelombang</th>
						<th class="text-center" width="9%"><?=$trans('TahunMasuk', 'Tahun Masuk')?></th>
						<th class="text-center" width="9%">Jenis Pendaftaran</th>
						<th class="text-center" width="10%"><?=$trans('ProgramID', 'Program')?></th>
						<th class="text-center" width="15%"><?=$trans('ProdiID', 'Prodi')?></th>
						<th class="text-center" width="10%"><?=$trans('NPM', 'NIM')?></th>
					</tr>
				</thead>
				<tbody>
				<?php $no=$offset; $i=0; foreach($query as $row) { ?>
					<tr class="generatenim_<?=$row->ID?>">
					  <?php 
						if($row->generate != '1') {
							if($Update == 'YA') { ?>
								<td>
									<div class="checkbox checkbox-info">
										<input type="checkbox" name="checkID[]" id="checkID<?=$i?>" onclick="show_btnGenerate()" value="<?=$row->ID?>" >
										<label for="checkID<?=$i?>"></label>
									</div>
								</td>
					  <?php $i++; }
						} else { ?>
							<td></td>
					  <?php } ?> 
						<td class="text-center"><?=++$no?>.</td>
						<td class="text-center"><?=$row->noujian_pmb?></td>
						<td><?=$row->Nama?></td>
						<td class="text-center"><?=$row->nama_gelombang?></td>
						<td class="text-center"><span class="label"><?=$row->tahun?></span></td>
						<td class="text-center"><?=$row->statuspindahan?></td>
						<td class="text-center"><?=$row->nama_program?></td>
						<td class="text-center"><?=($row->nama_prodi_lulus)?$row->nama_prodi_lulus:$row->nama_prodi?></td>
						<td class="text-center">
							<?php if($row->generate == '1') { ?>
								<?=$row->NPM?><br>
								<button class='btn btn-danger' id="btnGenerate" type='button' onclick="batalGenerate('<?=$row->ID?>','<?=$row->NPM?>')">Batalkan</button>
							<?php } else { ?>
								Belum Generate
							<?php } ?>
						</td>
					</tr>
					<?php } ?>
					
				</tbody>
			</table>
			
		</div>
	<div class="row">
		<div class="col-md-12">
			<?=$link?>
		</div>
	</div>
	<div class="row">
		<div id="hapus" class="modal" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="hapus">Konfirmasi Generate NPM</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					</div>
					<div class="modal-body">
						<p>Apakah anda yakin akan menggenerate data yang di pilih ?</p>
						<p class="data_name"></p>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-primary waves-effect" id="btnYaGenerate" >Ya, Generate !</button>
						<button type="button" class="btn btn-danger waves-effect waves-light" data-dismiss="modal"><?=$trans('close', 'Tutup');?></button>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script>
$('#offset').val('<?=$offset?>');

tablesorter();
$("#f_generatenim").submit(function(){
	$('#btnYaGenerate').prop('disabled');
	$('#btnYaGenerate').html('Loading..');
	
	$.ajax({
	type: "POST",
	dataType: "JSON",
	url: $("#f_generatenim").attr('action'),
	data: $("#f_generatenim").serialize(),
	success:function(data){
		$("#hapus").modal("hide");
		filter('<?=$baseUrl?>c_generatenim/search/'+$('#offset').val());

		if(data.status == 1){
			if(data.gagal == '0') {
				swal('Berhasil !',data.berhasil+' data berhasil digenerate !','success');
			} else {
				if(data.detail_gagal) {
					swal('Info !',data.berhasil+' data berhasil digenerate ! <br>'+data.gagal+' data gagal digenerate ! <br><br><h5>Detail Gagal</h5>'+data.detail_gagal,'info');
				} else {
					swal('Info !',data.berhasil+' data berhasil digenerate ! <br>'+data.gagal+' data gagal digenerate !','info');
				}
			}
		}else{
			swal('Pemberitahuan',data.message,'error');
		}
	},
	error: function(data){
		swal('Gagal !','Data gagal digenerate','error');
	}
	});
	return false;
});

function batalGenerate(id,nim) {
	swal({
	  title: 'Apa anda yakin ?',
	  text: "Anda akan membatalkan mahasiswa yang sudah digenerate",
	  type: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Ya',
	  cancelButtonText: 'Batalkan'
	}).then(function(result) {
		$.ajax({
			type: "POST",
			dataType: "JSON",
			url: '<?=$baseUrl?>c_generatenim/batalGenerate',
			data: {
				id : id,
				nim : nim
			},
			success:function(data){
				filter('<?=$baseUrl?>c_generatenim/search/'+$('#offset').val());
				if(data == 1) {
					swal('Berhasil !','NPM berhasil dibatalkan !','success');
				} else if(data == 0){
					swal('Gagal !','NPM gagal dibatalkan','error');
				} else if(data == 2){
					swal('Gagal !','NPM gagal dibatalkan, Karena Mahasiswa sudah mempunyai data KRS','error');
				}else if(data == 3){
					swal('Gagal !','NPM gagal dibatalkan, Karena Mahasiswa sudah mempunyai data KRS dan Nilai','error');
				}
			},
			error: function(data){
				swal('Gagal !','NPM gagal dibatalkan','error');
			}
		});
		
		return false;
	});
}

function show_btnGenerate(){
	i=0; hasil = false;
	while(document.getElementsByName('checkID[]').length > i)
	{
		var checkname = document.getElementById('checkID'+i).checked;
		
		if(checkname == true)
		{
			hasil = true;
		}
		i++;
	}
	if(hasil == true) {
		$('#btnGenerate').removeAttr('disabled');
		$('#btnGenerate').removeAttr('href');
		$('#btnGenerate').removeAttr('title');
		$('#btnGenerate').attr('href', '#hapus');
	}
	else
	{
		$('#btnGenerate').attr('disabled','disabled');
		$('#btnGenerate').attr('href','#');
		$('#btnGenerate').attr('title', 'Pilih dahulu data yang akan di generate');
	}
}
show_btnGenerate();

$("input:checkbox[name='checkID[]']").click(function(){
	if(this.checked == true){
		$(this).parents('tr').addClass('table-danger');
	}
	else
	{
		$(this).parents('tr').removeClass('table-danger');
	}
});

$('#btnGenerate').click(function(){
	$.ajax({
		url : "<?=$baseUrl?>welcome/test/?table=mahasiswa&field=Nama",
		type: "POST",
		data: $("input:checkbox[name='checkID[]']:checked").serialize(),
		success: function(data){
			$('.data_name').html(data);
		}
	});
});
</script>

<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>