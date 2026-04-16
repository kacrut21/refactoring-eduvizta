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
							<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('mahasiswa.pdf') }}</a>
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('mahasiswa.excel') }}</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">Tahun Semester</h5></label>
				<select class="TahunID form-control" onchange="filter()">
					<option value="">-- Lihat Semua --</option>
					@foreach($tahun as $row)
						<option value="{{ $row->ID }}">{{ $row->Nama }}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.ProgramID') }}</h5></label>
				<select class="ProgramID form-control" onchange="filter()">
					<option value=""> -- {{ __('mahasiswa.view_all') }} -- </option>
					@foreach($program as $row)
						<option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
					@endforeach
				</select>
            </div>
			
            <div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.ProdiID') }}</h5></label>
				<select class="ProdiID form-control" onchange="filter();">
				<option value="">-- {{ __('mahasiswa.view_all') }} --</option>
				@foreach($programstudi as $row)
					<option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
				@endforeach
				</select>
			</div>

            <div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">Status Tracer</h5></label>
				<select class="Status form-control" onchange="filter();">
					<option value="">-- {{ __('mahasiswa.view_all') }} --</option>
					<option value="1">Sudah</option>
					<option value="2">Belum</option>
				</select>
			</div>
			<div class="form-group col-md-12">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.keyword_legend') }}</h5></label>
				<input type="text" class="form-control keyword" placeholder="{{ __('mahasiswa.keyword') }} ..">
			</div>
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
	url = "{{ url('alumni/search') }}";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			_token: "{{ csrf_token() }}",
			ProgramID : $(".ProgramID").val(),
			ProdiID : $(".ProdiID").val(),
			keyword : $(".keyword").val(),
			TahunID : $(".TahunID").val(),
			Status : $(".Status").val(),
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}
filter();

$('.keyword').keyup(fncDelay(function (e) {
	filter();
}, 500));

function pdf(){
	var programID 		= $(".ProgramID").val();
	var prodiID 		= $(".ProdiID").val();
	var keyword 		= $(".keyword").val();
	var TahunID 		= $(".TahunID").val();
	var Status 		    = $(".Status").val();
	
	var link		= 'programID=' + programID
					+ '&prodiID=' + prodiID
					+ '&TahunID=' + TahunID
					+ '&Status=' + Status
					+ '&keyword=' + keyword;
	window.open('{{ url("alumni/pdf") }}/?' + link, "_Blank");
}

function excel()
{
	var programID 		= $(".ProgramID").val();
	var prodiID 		= $(".ProdiID").val();
	var keyword 		= $(".keyword").val();
	var TahunID 		= $(".TahunID").val();
	var Status 		    = $(".Status").val();

	var link			= 'programID=' + programID
						+ '&prodiID=' + prodiID
						+ '&TahunID=' + TahunID
						+ '&Status=' + Status
						+ '&keyword=' + keyword;
	
	window.open('{{ url("alumni/excel") }}/?' + link, "_Blank");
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

</script>
@endpush
@endsection
