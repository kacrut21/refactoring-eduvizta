<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<h3>Enrollment Mahasiswa</h3>
<div class="row">
	<div class="form-group col-md-12">
		<input type="hidden" value="<?=$mhswID?>" id="EnMhswID">
		<input type="hidden" value="<?=$approval?>" id="EnApp">
		<select class="form-control" id="EnTahunID" onchange="filter_enroll()">
			<?php foreach(($tahunList ?? []) as $thn) { 
				$s = ($thn->ProsesBuka == 1)?'(Aktif)':'';
				echo '<option value="'.$thn->ID.'">'.$thn->TahunID.' | '.$thn->Nama.' '.$s.'</option>'; 
			}
			?>
			
		</select>
	</div>
</div>
<div id="En_konten">
</div>
<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script>
$(document).ready(function(){
	filter_enroll();
});
function filter_enroll(){
	url = "<?=$baseUrl?><?=$prefix?>/s_disetujui";
	$.ajax({
		type: "POST",
		url: url,
		data: {
			MhswID : $("#EnMhswID").val(),
			TahunID : $("#EnTahunID").val(),
			Approval : $("#EnApp").val(),
		},
		beforeSend: function(){
			$('.loading').show();
		},
		success: function(data) {
			$('.loading').hide();
			$("#En_konten").html(data);
		}
	});
	return false;
}

</script>


<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>		