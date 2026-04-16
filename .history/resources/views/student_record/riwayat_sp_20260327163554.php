<?php
$baseUrl = rtrim(url('/'), '/') . '/';
$prefix = $currentPrefix ?? 'c_student_record';
?>

<div class="row-fluid">
	<div class="span12">
		<h1>Surat Peringatan Mahasiswa</h1>
		<hr />
	</div>
</div>
<div class="row-fluid">
	<div class="span6 pull-left" style="text-align:left;">
		<input type="hidden" value="<?=$MhswID?>" id="SPMhswID" class="MhswID">
		<select class="form-control span12" id="SPTahunID" onchange="filter_sp();">
						<?php foreach(($tahunList ?? []) as $thn) { 
							$s = ($thn->ProsesBuka == 1)?'(Aktif)':'';
							echo '<option value="'.$thn->ID.'">'.$thn->TahunID.' | '.$thn->Nama.' '.$s.'</option>'; 
						}
						?>
						
					</select>
	</div>
</div>
<span class="label label-success" style="color: #fff;background-color: #28a745;border-color: #28a745;" id="lab-tahun"></span>&nbsp;&nbsp;
<span class="label label-warning" style="color: #212529;background-color: #ffc107;border-color: #ffc107;" id="lab-program"></span>&nbsp;&nbsp;
<span class="label label-info" style="color: #fff;background-color: #007bff;border-color: #007bff;" id="lab-prodi"></span>&nbsp;&nbsp;
<div style="margin-bottom:10px"></div>

<div class="table-responsive">
	<table width="100%" class="table table-bordered table-hover" id="dataTable1">
		<thead class="bg-gray">
			<th style="vertical-align:middle;text-align:center;width:1%">No.</th>
			<th style="vertical-align:middle;text-align:center">Tahun</th>
			<th style="vertical-align:middle;text-align:center">Nama</th>
			<th style="vertical-align:middle;text-align:center">Nomor</th>
			<th style="vertical-align:middle;text-align:center">Tanggal</th>
			<th style="vertical-align:middle;text-align:center">Status</th>	
			<th style="vertical-align:middle;text-align:center">Action</th>	
		</thead>
		<tbody id="list_sp">
			
		</tbody>
	</table>
</div>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

<script>
$(document).ready(function(){
	filter_sp();
});
function filter_sp(){
	url = "<?=$baseUrl?><?=$prefix?>/riwayat_sp";
	$.ajax({
		type: "POST",
		url: url,
		data: {
			MhswID : $("#SPMhswID").val(),
			TahunID : $("#SPTahunID").val(),
		},
		dataType: 'JSON',
		beforeSend: function(){
			$('.loading').show();
		},
		success: function(data) {
			$('.loading').hide();
			$('#lab-tahun').html(data.labtahun);
			$('#lab-program').html(data.labprogram);
			$('#lab-prodi').html(data.labprodi);
			var text = '';
			if(data.status == 1){
				var no = 1;
				$.each(data.data,function(i,v){
					text += "<tr>";
					text += "<td>"+no+"</td>";
					text += "<td>"+v.NamaTahun+"</td>";
					text += "<td>SP Ke - "+v.SP+"</td>";
					text += "<td>"+v.Nomor+"</td>";
					text += "<td>"+v.strTanggal+"</td>";
					text += "<td class='center'>"+v.strStatus+"</td>";
					text += "<td class='center'><button type='button' class='btn btn-sm btn-danger' onclick='cetaksp("+v.MhswID+","+v.ID+")'><icon class='fa fa-file-pdf-o'></icon> Cetak</button></td>";
					text += "</tr>";
					no++;
				});
			}else{
				text += "<tr><td class='center' colspan='5'>Mahasiswa Ini tidak Memiliki Riwayat SP</td></tr>";
			}
			$("#list_sp").html(text);
		}
	});
	return false;
}
function cetaksp(mhs,id){
	window.open("<?=$baseUrl?><?=$prefix?>/cetakSP/"+mhs+"/"+id,'_BLANK');
}

</script>


<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>		