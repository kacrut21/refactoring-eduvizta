<?php
$trans = static function ($key, $default = '') {
	$value = __('mahasiswa.' . $key);
	return $value === 'mahasiswa.' . $key ? $default : $value;
};

$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<p><?=$total_row?></p>
<div class="table-responsive">
	
	<table class="table table-hover table-bordered">
		<thead class="bg-primary text-white">
			<tr>
				
				<?php if($Delete == 'YA') { ?>
				<th class="text-center" visible-phone">Select</th>
				<th class="text-center"" width="2%" style="background:none; padding-right:5px;"><input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.item('checkID[]')); show_btnDelete();" />
				</th>
				<?php } ?>
				
				<th class="text-center"" width="2%">No.</th>
				<th class="text-center"" width="33%"><?=$trans('Nama', 'Nama')?></th>
				<th class="text-center"" width="8%"><?=$trans('NPM', 'NPM')?></th>
				<th class="text-center"" width="10%"><?=$trans('StatusMhswID', 'Status Mahasiswa')?></th>
				<th class="text-center"" width="5%">FHS</th>
				<th class="text-center"" width="5%">Transkrip</th>
				<th class="text-center"" width="5%">%HDR</th>
				<th class="text-center"" width="5%">Rekap<br>HDR</th>
				<th class="text-center"" width="5%">Assesment</th>
				<th class="text-center"" width="5%">IPK</th>
				<th class="text-center"" width="5%">Tagihan<br>Mhsw</th>
				<th class="text-center"" width="5%">FRS</th>
			</tr>
		</thead>
		<tbody>
		<?php $no=$offset; $i=0; foreach($query as $row) { 
			if(isset($row->rencanastudiID))
				{
					$bg =  "rgb(233, 255, 228) none repeat scroll 0% 0%";
					$disabled = 'disabled';
				}
				else
				{
					$bg = "";
					$disabled = '';
				}
			?>
			<tr class="mahasiswa_<?=$row->ID?>" style="background:<?=$bg?>;">
				<?php if($Delete == 'YA') { ?>
				<td class="text-center" visible-phone">
				
				&nbsp;
				</td>
				<td class="text-center" hidden-phone"><span style="width:30px">
				<?php if(empty($disabled)){ ?>
					<input type="checkbox" onClick="show_btnDelete()" value="<?=$row->ID?>" id="checkID<?=$i++?>" name="checkID[]" />
				<?php }?>
				</span></td>
				<?php } ?>
							
				<td class="text-center""><?=++$no?>.</td>

				<td>
					<div class="media thumbnail">
						<?=get_photo($row->NPM, $row->Foto, $row->Kelamin, 'mahasiswa');?> 
						<div class="media-body">
							<?php if($Update == 'YA') { ?>
								<a href="#c_mahasiswa/view/<?=$row->ID?>" ><?=($row->Nama)?></a>
							<?php } else { ?>
								<?=($row->Nama)?>
							<?php } ?>
						</div>
					</div>
				</td>

				<td class="text-center"">	
				<?php if($Update == 'YA') {?>
					<a href="#c_mahasiswa/view/<?=$row->ID?>" ><?=$row->NPM?></a>
				<?php }
				else { ?>
				<?=$row->NPM?>						
				<?php }?>
				</td>
				
				<!-- <td class="text-center""><span class="label"><?php//$row->TahunMasuk?></span></td> -->
				<td class="text-center""><?=get_field($row->StatusMhswID,'statusmahasiswa')?></td>
				<td class="text-center""><button onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (FHS)','c_student_record/hasilstudi/<?=$row->ID?>','')" class="btn btn-warning"><i class="fa fa-fw fa-list"></i></button></td>
				<td class="text-center""><button onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Transkrip)','c_student_record/transkrip/<?=$row->ID?>','')" class="btn btn-warning"><i class="fa fa-fw fa-list"></i></button></td>
				<td class="text-center""><button onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Kehadiran)','c_student_record/kehadiran/<?=$row->ID?>','')" class="btn btn-warning">%</button></td>
				<td class="text-center""><button onclick="window.open('<?=$baseUrl?>#<?=$prefix?>/rekap_kehadiran/<?=$row->ID?>','_BLANK')" class="btn btn-warning"><i class="fa fa-fw fa-book"></i></button></td>
				<td class="text-center""><button onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Assesment)','c_student_record/assesment/<?=$row->ID?>','')" class="btn btn-warning"><i class="fa fa-fw fa-check"></i></button></td>
				<td class="text-center""><a href="javascript:;" onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (IPK)','c_student_record/ipk/<?=$row->ID?>','')"><?=($row->current_ipk !== null && $row->current_ipk !== '') ? $row->current_ipk : '-' ?></a></td>
				<td class="text-center""><button onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Assesment)','c_student_record/tagihan/<?=$row->ID?>','')" class="btn btn-warning"><i class="fa fa-fw fa-money-bill-alt"></i></button></td>
				<td>
				<?php
					if (!empty($approval[$row->ID]) && count($approval[$row->ID]) > 0) {
						if (!empty($approval[$row->ID][1])) { ?>
							<a  onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Enrollment)','c_student_record/disetujui/<?=$row->ID?>/1','','')"><label class="badge badge-secondary" style="cursor:pointer;">Belum disetujui : <?=$approval[$row->ID][1]?> Matkul</label></a>
							<br >
				<?php } if (!empty($approval[$row->ID][2])) { ?>
							<a  onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Enrollment)','c_student_record/disetujui/<?=$row->ID?>/2','','')"><label class="badge badge-success" style="cursor:pointer;">Disetujui : <?=$approval[$row->ID][2]?> Matkul</label></a>
							<br >
				<?php	} if (!empty($approval[$row->ID][3])) { ?>
							<a  onclick="load_modalLarge('Nama : <?=addslashes($row->Nama)?> (Enrollment)','c_student_record/disetujui/<?=$row->ID?>/3','','')"><label class="badge badge-danger" style="cursor:pointer;">Tidak disetujui : <?=$approval[$row->ID][3]?> Matkul</label></a>
							<br >
				<?php	}
						} else {
							echo '<label class="badge badge-secondary">Belum melakukan KRS</label><br>';
						}
						echo $row->frs_summary;
				?>
				</td>
				
			</tr>
			<?php } ?>
			
		</tbody>
	</table>
</div>
<div class="hide modal fade in" id="spmodal">
	<div class="modal-header">
		<p>
		Surat Peringatan
		<button type="button" class="close " data-dismiss="modal" aria-hidden="true">&times;</button>
		</p>
	</div>
	<div class="modal-body">
		<div class="form-horizontal">
			<div class="control-group">
				<label class="control-label" for="SP">SP Ke -</label>
				<div class="controls">
					<select name="SP" id="SP" class="span6">
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="Nomor">Nomor</label>
				<div class="controls">
					<input type="hidden" name="mhswID" id="mhswID" value="">
					<input type="text" name="Nomor" id="Nomor" class="span6">
				</div>
			</div>
			<!-- <div class="control-group">
				<label class="control-label" for="NoSK">Bahasa</label>
				<div class="controls">
					<select name="bahasa_skaktif" id="bahasa_skaktif" class="span6">
						<option value="ID">Indonesia</option>
						<option value="EN">Inggris</option>
					</select>
				</div>
			</div> -->
			<div class="control-group">
				<label class="control-label" for="Tanggal">Tanggal</label>
				<div class="controls">
					<input type="date" class="datepicker" name="Tanggal" id="Tanggal" value="<?=date('Y-m-d')?>">
				</div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" id="skbutton" onclick="kirimSP()" class="btn btn-primary"><icon class="icon-file"></icon> Kirim</button>
		<a class="btn btn-danger" data-dismiss="modal"><icon class="icon-remove"></icon> <?=$trans('close', 'Close');?></a>
	</div>
</div>
<div class="row-fluid">
	<div class="span2"></div>
	<div class="span10"><?=$link?></div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script>
function tahun_krs(ID){
	$.ajax({
		type: 'POST',
		url : '<?=base_url()?>index.php/c_mahasiswa/tahun_akademik',
		data : {mhswID:ID},
		success: function(data){
			console.log(data);
			$("#tahun_akade").html(data);
		}
	});
}

function spmodal(id){
	var maxsp = parseInt($('#maxsp'+id).val());
	var opt = '';
	for(var i=maxsp+1;i<=3;i++){
		opt += "<option value='"+i+"'>"+i+"</option>";
	}
	$("#SP").html(opt);
	$('#mhswID').val(id);
	$('#spmodal').modal('show');
}

function cek_sp(id,tahun){
	$.ajax({
		type: 'POST',
		url : '<?=$baseUrl?><?=$prefix?>/cek_sp',
		data : {mhswID:id,TahunID:tahun},
		success: function(data){
			$("#SP").html(data);
		}
	});
}

function kirimSP(){
	$.ajax({
		type: 'POST',
		url : '<?=$baseUrl?><?=$prefix?>/kirim_sp',
		data : {
			MhswID:$('#mhswID').val(),
			SP:$('#SP').val(),
			Tanggal: $('#Tanggal').val(),
			Nomor: $('#Nomor').val(),
		},
		success: function(data){
			$('#spmodal').modal('hide');
			if(data == '1') {
				toastr.options = {
				  "closeButton": false,
				  "debug": false,
				  "newestOnTop": false,
				  "progressBar": false,
				  "positionClass": "toast-top-left",
				  "preventDuplicates": false,
				  "onclick": null,
				  "showDuration": "300",
				  "hideDuration": "1000",
				  "timeOut": "5000",
				  "extendedTimeOut": "1000",
				  "showEasing": "swing",
				  "hideEasing": "linear",
				  "showMethod": "fadeIn",
				  "hideMethod": "fadeOut"
				}
				toastr["success"]("", "SP Berhasil Dikirim");
			} else {
				toastr.options = {
				  "closeButton": false,
				  "debug": false,
				  "newestOnTop": false,
				  "progressBar": false,
				  "positionClass": "toast-top-left",
				  "preventDuplicates": false,
				  "onclick": null,
				  "showDuration": "300",
				  "hideDuration": "1000",
				  "timeOut": "5000",
				  "extendedTimeOut": "1000",
				  "showEasing": "swing",
				  "hideEasing": "linear",
				  "showMethod": "fadeIn",
				  "hideMethod": "fadeOut"
				}
				toastr["error"]("", "SP Gagal Dikirim");
			}
			filter();
		},
		error: function(){
				toastr.options = {
				  "closeButton": false,
				  "debug": false,
				  "newestOnTop": false,
				  "progressBar": false,
				  "positionClass": "toast-top-left",
				  "preventDuplicates": false,
				  "onclick": null,
				  "showDuration": "300",
				  "hideDuration": "1000",
				  "timeOut": "5000",
				  "extendedTimeOut": "1000",
				  "showEasing": "swing",
				  "hideEasing": "linear",
				  "showMethod": "fadeIn",
				  "hideMethod": "fadeOut"
				}
				toastr["error"]("", "SP Gagal Dikirim");
		}
	});
}

function cetaksp()
{
	var id = $('#mhswID').val();
	window.open("<?=$baseUrl?><?=$prefix?>/sp/"+id+'/'+$('#SP').val()+'/?Nomor='+$('#Nomor').val()+'&Tanggal='+$('#Tanggal').val(),'_BLANK');
}


tablesorter();
</script>

<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>