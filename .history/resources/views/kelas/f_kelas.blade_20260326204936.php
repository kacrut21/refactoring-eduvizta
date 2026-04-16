@extends('layouts.template1')
@section('content')

@php
if(empty($row)) {
	$row = (object)[
		'ID' => '',
		'Nama' => '',
		'KodeDikti' => '',
		'ProdiID' => '',
		'ProgramID' => ''
	];
	$judul = __('kelas.slog_add');
	$btn = __('kelas.title_add');
} else {
	$judul = __('kelas.slog_edit');
	$btn = __('kelas.title_edit');
}
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_kelas" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
		@csrf
		<input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">

			<h3>{{ $judul }}</h3>
			<div class="form-row mt-3">
				<div class="form-group col-md-12">
					<label class="col-form-label" for="KodeDikti">{{ __('kelas.KodeDikti') }} *</label>
					<div class="controls">
						<input type="text" id="KodeDikti" name="KodeDikti" class="form-control" value="{{ $row->KodeDikti }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="Nama">{{ __('kelas.Nama') }} *</label>
					<div class="controls">
						<input type="text" id="Nama" name="Nama" class="form-control" value="{{ $row->Nama }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="ProdiID">{{ __('kelas.programstudi') }} *</label>
					<div class="controls">
						@if($save == 1)
						<select name="ProdiID[]" id="ProdiID" class="form-control" multiple>
						@else
						<select name="ProdiID" id="ProdiID" class="form-control">
						@endif
							<option value="">-- {{ __('kelas.select') }} --</option>
							@foreach(get_all('programstudi') as $prodi)
							<option value="{{ $prodi->ID }}" {{ ($row->ProdiID == $prodi->ID) ? 'selected' : '' }}>{{ $prodi->ProdiID ?? '' }} || {{ get_field($prodi->JenjangID,'jenjang') }} || {{ $prodi->Nama }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="ProgramID">Program *</label>
					<div class="controls">
						<select name="ProgramID" id="ProgramID" class="form-control">
							<option value="">-- {{ __('kelas.select') }} --</option>
							@foreach(get_all('program') as $prog)
							<option value="{{ $prog->ID }}" {{ ($row->ProgramID == $prog->ID) ? 'selected' : '' }}>{{ $prog->ProgramID ?? '' }} || {{ $prog->Nama }}</option>
							@endforeach
						</select>
					</div>
				</div>
			</div>

		<button onClick="btnEdit({{ $save }},1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
		<button type="submit" id="save_kelas" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan Data <icon class="icon-check icon-white-t"></icon></button>
		<button type="button" id="backbut" onclick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">Kembali <icon class="icon-share-alt icon-white-t"></icon></button>

		</form>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
	btnEdit({{ $save }});

	autocomplete('ProdiID');
	autocomplete('ProgramID');

	$("#f_kelas").validate({
		rules: {
			Nama: { required: true },
			KodeDikti: { required: true }
		},
		submitHandler: function(form){
			var formData = new FormData(form);

			$.ajax({
				type:'POST',
				url: $(form).attr('action'),
				data: formData,
				cache: false,
				contentType: false,
				processData: false,
				dataType: 'json',
				success:function(data){
					if(data.status){
						toastr["success"]("", data.message);
						setTimeout(function(){
							window.location.href = "{{ url(request()->segment(1)) }}";
						}, 1000);
					} else {
						toastr["error"]("", data.message);
					}
				},
				error: function(data){
					$(".alert-error").show();
					$(".alert-error-content").html("Gagal Menyimpan Data!");
					window.setTimeout(function() { $(".alert-error").slideUp("slow"); }, 6000);
				}
			});
		}
	});
});

function btnEdit(type, checkid = 0) {
	if (checkid == 0) {
		$("input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', true);
		$("#save_kelas").hide();
		$(".btnEdit").show();
	} else if (checkid == 1) {
		$("input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', false);
		$(".btnEdit").hide();
		$("#save_kelas").show();
	}
}

function back() {
	window.location.href = "{{ url(request()->segment(1)) }}";
}
</script>
@endpush
@endsection
