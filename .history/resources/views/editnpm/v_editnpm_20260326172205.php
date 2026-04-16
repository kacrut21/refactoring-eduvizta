@extends('layouts.template1')
@section('content')

<div class="card">
	<div class="card-body">
		<div class="form-row">
			<div class="form-group col-md-10">
				<label class="col-form-label"><h5 class="mb-0">Pilih Mahasiswa</h5></label>
				<select class="MhswID form-control" id="MhswID" >
						
				</select>
			</div>
			<div class="form-group col-md-2">
				<label class="col-form-label"><h5 class="mb-0">&nbsp;</h5></label>
				<div class="mt-0">
					<a href="javascript:void(0);" onclick="lihat_mahasiswa();" class="btn btn-primary waves-effect waves-light"><icon class="fa fa-search"></icon>&nbsp; Cari </a>
				</div>
			</div>
		</div>			
	</div>
</div>

<div class="card">
	<div class="card-body">
		<div class="tab-pane" id="detail_mahasiswa">
			<center><h2>~ Anda harus memilih mahasiswa. ~</h2></center>
		</div>
	</div>
</div>


<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->

@endsection

@push('scripts')

<script type="text/javascript">	



function changeprodi(){
	
}
changemahasiswa();

function changemahasiswa() {
	
	$('#MhswID').select2({ 
		ajax: {
		url: '{{ url('c_mahasiswa/json_mahasiswa2') }}',
		dataType: 'json',
		delay: 250,
		data: function (params) {
			return {
				q: params.term, // search term
				page: params.page,
				ProgramID : $(".ProgramID").val(),
				ProdiID : $(".ProdiID").val()
			};
		},
		processResults: function (data,params) {
			params.page = params.page || 1;
			return {
				results: data.items,
				pagination: {
					more: (params.page * 30) < data.total_count
				}
			};
		},
		cache: true
	}
	});
	$('#MhswID').empty().trigger("change");
}


function checkall(chkAll,checkid) {
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
		$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
    }
}



function lihat_mahasiswa(url) {
	
	var MhswID = $('#MhswID').val(); 
	
	if(MhswID == '') {
		swal("Ups!", "Anda harus memilih mahasiswa terlebih dahulu !", "error");
	}
	else {
		if(url == null)
		url = "{{ url('c_editnpm/lihat_mahasiswa') }}";

		$.ajax({
			type: "POST",
			url: url,
			data: {
				ProgramID : $(".ProgramID").val(),
				TahunID : $(".TahunID").val(),
				ProdiID : $(".ProdiID").val(),
				MhswID : $("#MhswID").val()
			},
			success: function(data) {
				$("#detail_mahasiswa").html(data);
			}
		});
		return false;
	}	
}
</script>

@endpush

<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
