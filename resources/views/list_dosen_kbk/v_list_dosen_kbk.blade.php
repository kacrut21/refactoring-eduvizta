@extends('layouts.template1')
@section('content')

<div class="card">
	<div class="card-body">
		<div class="row">
			<div class="col-md-12">
				<div class="button-list">
					<div class="btn-group">
						<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
						<div class="dropdown-menu">
							<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> PDF</a>
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-12">
				<label class="col-form-label"><h5 class="mb-0">Pencarian</h5></label>
				<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="Cari berdasarkan kata kunci .." />
			</div>
		</div>
	</div>
<div class="card">
	<div class="card-body">
		<div id="konten"></div>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
	function filter(url) {
		if(url == null)
		url = "{{ url('list_dosen_kbk/search') }}";

		$.ajax({
			type: "POST",
			url: url,
			data: {
				keyword : $(".keyword").val(),
				_token: "{{ csrf_token() }}"
			},
			beforeSend: function(data) {
				$("#konten").html("<center><h3>Loading ..</h3></center>");
			},
			success: function(data) {
				$("#konten").html(data);
			}
		});
		return false;
	}

	function pdf(){
		window.open("{{ url('list_dosen_kbk/pdf') }}?keyword="+$(".keyword").val(),"_Blank");
	}

	function excel(){
		window.open("{{ url('list_dosen_kbk/excel') }}?keyword="+$(".keyword").val(),"_Blank");
	}

	function checkall(chkAll,checkid) {
		if (checkid != null)
		{
			if (checkid.length == null) checkid.checked = chkAll.checked;
			else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;

			$("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
			$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
		}
	}
	filter();
</script>
@endpush

@endsection
