<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<h3>Prosentase Kehadiran</h3>
<div class="row">
	<div class="form-group col-md-12">
		<input type="hidden" value="<?=$MhswID?>" id="kehadiran_mhswid" class="MhswID">
		<select class="form-control" id="kehadiran_tahun" onchange="kehadiran()">
			<?php foreach(($tahunList ?? []) as $thn) { 
				$s = ($thn->ProsesBuka == 1)?'(Aktif)':'';
				echo '<option value="'.$thn->ID.'">'.$thn->TahunID.' | '.$thn->Nama.' '.$s.'</option>'; 
			}
			?>
			
		</select>
	</div>
</div>
<div id="kehadiran_konten">
</div>
<script>
	function kehadiran(url) {
		if(url == null)
		url = "<?=$baseUrl?><?=$prefix?>/s_kehadiran";
		
		$.ajax({
			type: "POST",
			url: url,
			beforeSend: function() {
				$('#kehadiran_konten').html('<center><i class = "fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
			},
			data: {
				MhswID : $("#kehadiran_mhswid").val(),
				TahunID : $("#kehadiran_tahun").val(),
			},
			success: function(data) {
				$("#kehadiran_konten").html(data);
			}
		});
		return false;
	}
	kehadiran();
</script>