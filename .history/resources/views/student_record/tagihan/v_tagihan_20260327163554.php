<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<h3>Tagihan Kehadiran</h3>
<div class="row">
	<div class="form-group col-md-12">
		<input type="hidden" value="<?=$MhswID?>" id="TagMhswID">
		<select class="form-control" id="TagTahunID" onchange="filter_Tag()">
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
	filter_Tag();
});
function filter_Tag(){
	url = "<?=$baseUrl?><?=$prefix?>/s_tagihan";
	$.ajax({
		type: "POST",
		url: url,
		data: {
			MhswID : $("#TagMhswID").val(),
			TahunID : $("#TagTahunID").val(),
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
function kwitansi(NoKwitansi){
    var npm = '<?=$mahasiswa->NPM?>';
    var link = 'checkID='+NoKwitansi+'&npm='+npm;
    
	window.open('<?=$baseUrl?><?=$prefix?>/kwitansi/?'+link,"_Blank");
  }
</script>


<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>		