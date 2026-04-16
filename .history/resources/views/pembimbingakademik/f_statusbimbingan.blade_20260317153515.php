@extends('layouts.template1')
@section('content')

<style type="text/css">
	label {
		cursor: auto;
	}
</style>

@php
if (empty($row) || !is_object($row)) {
	$row = (object) [
		'ID' => '',
		'Nama' => '',
	];
} else {
	$row = (object) ((array) $row + [
		'ID' => '',
		'Nama' => '',
	]);
}

if (empty($row->ID)) {
	$judul = __('pembimbing.title_add');
	$slog = __('pembimbing.slog_add');
	$btn = __('pembimbing.add');
} else {
	$judul = __('pembimbing.title_view');
	$slog = __('pembimbing.slog_view') . '<b>' . $row->Nama . '</b>';
	$btn = __('pembimbing.edit');
}

$dsn = (object) ((array) ($dsn ?? []) + [
	'ID' => '',
	'NIDN' => '',
	'Nama' => '',
]);

$mahasiswaService = app(\App\Services\MahasiswaService::class);
$tahunList = $mahasiswaService->get_tahun();
@endphp

<div class="card">
	<div class="card-body">
		<h3>{{ $dsn->NIDN }} / {{ $dsn->Nama }}</h3>
		<div class="button-list">
			<div class="btn-group">
				<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak Status Bimbingan KRS <i class="mdi mdi-chevron-down"></i></button>
				<div class="dropdown-menu">
					<a onclick="pdf(2)" href="javascript:void(0);" class="dropdown-item">PDF Status Bimbingan KRS</a>
					<a onclick="excel(2)" href="javascript:void(0);" class="dropdown-item">Excel Status Bimbingan KRS</a>
				</div>
			</div>
			<div class="btn-group">
				<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak List Bimbingan <i class="mdi mdi-chevron-down"></i></button>
				<div class="dropdown-menu">
					<a onclick="pdf(1)" href="javascript:void(0);" class="dropdown-item">PDF List Bimbingan</a>
					<a onclick="excel(1)" href="javascript:void(0);" class="dropdown-item">Excel List Bimbingan</a>
				</div>
			</div>
			<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect waves-light">{{ __('pembimbing.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
		</div>
		<div class="form-row">
			<div class="form-group col-md-6">
				<label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
				<select class="ProdiID form-control" onchange="changekelas()">
					<option value="">-- {{ __('pembimbing.view_all') }} --</option>
					@foreach(get_all('programstudi') as $rowProdi)
						@php
							$rowProdi = (object) ((array) $rowProdi + [
								'ID' => '',
								'ProdiID' => '',
								'JenjangID' => '',
								'Nama' => '',
							]);
						@endphp
						<option value="{{ $rowProdi->ID }}">{{ $rowProdi->ProdiID }} || {{ get_field($rowProdi->JenjangID, 'jenjang') }} || {{ $rowProdi->Nama }}</option>
					@endforeach
				</select>
			</div>
			<div class="form-group col-md-6">
				<label class="col-form-label"><h5 class="mb-0">Angkatan</h5></label>
				<select class="TahunMasuk form-control" onchange="filter_mahasiswa()">
					<option value=""> -- {{ __('pembimbing.view_all') }} -- </option>
					@foreach($tahunList as $rowTahun)
						<option value="{{ $rowTahun->TahunMasuk ?? '' }}">{{ $rowTahun->TahunMasuk ?? '' }}</option>
					@endforeach
				</select>
			</div>
		</div>
	</div>
</div>
<div class="card">
	<div class="card-body">
		<div id="content"></div>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
const pemidStatusBimbingan = "{{ $pemid ?? '' }}";

function pdf(dat){
	if (dat==1)
		window.open("{{ url('pembimbing/pdf22') }}?keyword=listmhs&pemid={{ $PembimbingIDactive ?? '' }}&ProdiID="+$('.ProdiID').val()+"&KelasID="+$('.KelasID').val()+"&TahunMasuk="+$('.TahunMasuk').val(),"_Blank");
	if (dat==2)
		window.open("{{ url('pembimbing/pdf22') }}?keyword=listmhskrs&pemid={{ $PembimbingIDactive ?? '' }}&ProdiID="+$('.ProdiID').val()+"&KelasID="+$('.KelasID').val()+"&TahunMasuk="+$('.TahunMasuk').val(),"_Blank");
}
function excel(dat){
	if (dat==1)
		window.open("{{ url('pembimbing/excel22') }}?keyword=listmhs&pemid={{ $PembimbingIDactive ?? '' }}&ProdiID="+$('.ProdiID').val()+"&KelasID="+$('.KelasID').val()+"&TahunMasuk="+$('.TahunMasuk').val(),"_Blank");
	if (dat==2)
		window.open("{{ url('pembimbing/excel22') }}?keyword=listmhskrs&pemid={{ $PembimbingIDactive ?? '' }}&ProdiID="+$('.ProdiID').val()+"&KelasID="+$('.KelasID').val()+"&TahunMasuk="+$('.TahunMasuk').val(),"_Blank");
}

function filter_mahasiswa(){
	$.ajax({
		url:"{{ url('pembimbing/search_statusbimbingan') }}",
		type:"POST",
		data: {
			pemid : pemidStatusBimbingan,
			ProdiID : $(".ProdiID").val(),
			KelasID : $(".KelasID").val(),
			TahunMasuk : $(".TahunMasuk").val(),
			_token: "{{ csrf_token() }}"
		},
		success: function(data){
			$("#content").html(data);
		}
	});
}

function changekelas(){
	filter_mahasiswa();
}

function back() {
	window.location.href = "{{ url('pembimbing') }}";
}

changekelas();
</script>
@endpush

@endsection
