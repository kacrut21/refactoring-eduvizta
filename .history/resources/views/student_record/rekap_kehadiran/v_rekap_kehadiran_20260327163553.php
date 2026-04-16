<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<div class="card">
	<div class="card-body">
	<h3>Rekap Kehadiran Mahasiswa</h3>
	<div class="form-row">
		<div class="form-group col-md-12">
			<input type="hidden" value="<?=$MhswID?>" id="RKMhswID">
			<select class="form-control" id="RKTahunID" onchange="filter_RK();">
					<?php foreach(($tahunList ?? []) as $thn) { 
						$s = ($thn->ProsesBuka == 1)?'(Aktif)':'';
						echo '<option value="'.$thn->ID.'">'.$thn->TahunID.' | '.$thn->Nama.' '.$s.'</option>'; 
					}
					?>
					
			</select>
		</div>
	</div>
	
	</div>
</div>
<div class="card">
	<div class="card-body">
		<div id="khs_konten"></div>
	</div>
</div>
<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script>
$(document).ready(function(){
	filter_RK();
});
function filter_RK(){
	url = "<?=$baseUrl?><?=$prefix?>/s_rekap_kehadiran";
	$.ajax({
		type: "POST",
		url: url,
		data: {
			MhswID : $("#RKMhswID").val(),
			TahunID : $("#RKTahunID").val(),
		},
		beforeSend: function(){
			$('.loading').show();
		},
		success: function(data) {
			$('.loading').hide();
			$("#khs_konten").html(data);
		}
	});
	return false;
}

</script>


<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>		