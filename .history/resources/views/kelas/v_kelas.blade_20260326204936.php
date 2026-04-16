@extends('layouts.template1')
@section('content')

<div class="card-box">
	<div class="row">
		<div class="col-md-12">
			<div class="button-list">
				@if($Create == 'YA')
				<a href="{{ url(request()->segment(1) . '/add') }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('kelas.title_add') }} Data</a>
				@endif
				<button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><i class="mdi mdi-delete"></i> Hapus</button>
				<a href="javascript:;" onclick="pdf()" class="btn btn-outline-primary waves-effect waves-light btn-md"><i class="mdi mdi-printer pr-1"></i> Cetak PDF</a>
				<a href="javascript:;" onclick="excel()" class="btn btn-outline-success waves-effect waves-light btn-md"><i class="mdi mdi-printer pr-1"></i> Simpan Excel</a>
			</div>
		</div>
	</div>
	<div class="form-row">
		<div class="form-group col-md-4">
			<label class="col-form-label"><h5 class="mb-0">{{ __('kelas.programstudi') }}</h5></label>
			<select class="ProdiID form-control" onchange="filter()">
				<option value="">-- Lihat Semua --</option>
				@foreach(get_all('programstudi') as $row)
				<option value="{{ $row->ID }}">{{ $row->ProdiID ?? '' }} || {{ get_field($row->JenjangID,'jenjang') }} || {{ $row->Nama }}</option>
				@endforeach
			</select>
		</div>
		<div class="form-group col-md-6">
			<label class="col-form-label"><h5 class="mb-0">Pencarian Data</h5></label>
			<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="Masukkan kata kunci pencarian ..">
		</div>
	</div>
</div>
<div class="card-box">
	<div id="konten"></div>
</div>

@push('scripts')
<script type="text/javascript">

autocompletebyclass('ProdiID','','-- Lihat Semua --');

function filter(url) {
	if(url == null) {
		url = "{{ url(request()->segment(1) . '/search') }}";
	}

	$.ajax({
		type: "POST",
		url: url,
		data: {
			_token: "{{ csrf_token() }}",
			keyword : $(".keyword").val(),
			ProdiID : $(".ProdiID").val()
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}

function pdf(){
	window.open("{{ url(request()->segment(1) . '/pdf') }}?keyword="+$(".keyword").val()+"&ProdiID="+$(".ProdiID").val(), "_Blank");
}

function excel(){
	window.open("{{ url(request()->segment(1) . '/excel') }}?keyword="+$(".keyword").val()+"&ProdiID="+$(".ProdiID").val(), "_Blank");
}

function checkall(chkAll,checkid) {
	if (checkid != null) {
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
