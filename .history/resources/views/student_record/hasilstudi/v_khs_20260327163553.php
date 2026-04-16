<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<h3>KHS Mahasiswa</h3>
<div class="row">
	<div class="form-group col-md-12">
		<input type="hidden" value="<?=$d_mhs->ID?>" id="KHSMhswID" class="MhswID">
		<select class="form-control" id="KHSTahunID" onchange="filter_khs();">
			<?php foreach(($tahunList ?? []) as $thn) { 
				$s = ($thn->ProsesBuka == 1)?'(Aktif)':'';
				echo '<option value="'.$thn->ID.'">'.$thn->TahunID.' | '.$thn->Nama.' '.$s.'</option>'; 
			}
			?>
			
		</select>
	</div>
</div>
<div id="khs_konten">

</div>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script>
$(document).ready(function(){
	filter_khs();
});
function filter_khs(){
	url = "<?=$baseUrl?><?=$prefix?>/s_hasilstudi";
	$.ajax({
		type: "POST",
		url: url,
		data: {
			MhswID : $("#KHSMhswID").val(),
			TahunID : $("#KHSTahunID").val(),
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