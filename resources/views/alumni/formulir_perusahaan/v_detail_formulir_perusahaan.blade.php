<div class="card">
	<div class="card-body">
		<div class="row mb-3">
			<div class="col-md-12">
				<div class="button-list">
					<a onclick="excel('<?=$ID?>')" class="btn btn-bordered-success waves-effect  width-md waves-light"><i class="mdi mdi-download"></i> Download Excel</a>
					<a href="#<?=$this->uri->segment(1)?>"class="btn btn-bordered-primary waves-effect  width-md waves-light"><i class="mdi mdi-arrow-left"></i> Kembali</a>
				</div>
			</div>
		</div>
		<div id="konten"></div>
	</div>
</div>

<script type="text/javascript">
function filter(url) {
	if(url == null)
	url = "{{ url() }}index.php/alumni_formulir_perusahaan/search_detail_formulir_perusahaan";
		
	$.ajax({
		type: "POST",
		url: url,
		data: {
			keyword : $(".keyword").val(),
			ID : '<?=$ID?>'
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}
filter();

function excel(ID)
{
	var link			= 'ID=' + ID;
	
	window.open('{{ url() }}index.php/alumni_formulir_perusahaan/excel/?' + link,"_Blank");
}
</script>
