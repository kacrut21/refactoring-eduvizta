@extends('layouts.template1')
@section('content')

@php
if(empty($row)) {
	$row = (object)[
		'ID' => '',
		'TabelUserID' => '',
		'EntityID' => '',
		'Nama' => '',
		'Password' => '',
		'Lock' => '',
		'NamaEntity' => '',
	];

	$judul = __('user_lang.title_add');
	$slog = __('user_lang.slog_add');
	$btn = __('user_lang.title_add');
} else {
	$judul = __('user_lang.title_view');
	$slog = __('user_lang.slog_view') . '<b>' . ($row->Nama ?? '') . '</b>';
	$btn = __('user_lang.title_edit');
}
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_user" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
		@csrf
		<input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID ?? '' }}">
		<h3>{{ __('user_lang.title') }}</h3>
		<div class="form-row mt-3">
			<div class="form-group col-md-12">
				<label class="col-form-label" for="Nama">Tipe User *</label>
				@foreach(DB::table('tipeuser')->get() as $r)
					@if($r->ID == ($row->TabelUserID ?? ''))
					<input type="hidden" name="TabelUserID" value="{{ $r->ID }}">
					<p>{{ $r->Nama }}</p>
					@endif
				@endforeach
			</div>
			<div class="form-group col-md-12">
				<label class="col-form-label" for="Nama">Nama *</label>
				<div class="controls">
				@php
				$NamaEntity = '';
				if(($row->TabelUserID ?? '') == 1){
					$NamaEntity = get_field($row->EntityID ?? '', 'karyawan', 'Nama');
				}
				elseif(($row->TabelUserID ?? '') == 4){
					$NamaEntity = get_field($row->EntityID ?? '', 'mahasiswa', 'Nama');
				}
				@endphp
				<p>{{ $NamaEntity }}</p>
				<input type="hidden" name="EntityID" value="{{ $row->EntityID ?? '' }}">
				<input type="hidden" name="NamaEntity" value="{{ $row->NamaEntity ?? '' }}">
				</div>
			</div>
			<div class="form-group col-md-12">
				<label class="col-form-label" for="Nama">Username *</label>
				<div class="controls">
					<p>{{ $row->Nama ?? '' }}</p>
					<input type="hidden" id="Nama" name="Username" class="form-control" value="{{ $row->Nama ?? '' }}" />
				</div>
			</div>
			@if(($row->TabelUserID ?? '') == 1)
			<div class="form-group col-md-12">
				<label class="col-form-label">Level User *</label>
				<div id='dlm'>
					@php
					$prefix = request()->segment(1);
					@endphp
					@foreach(get_all('level') as $raw)
					@php
					$uid_row = DB::table('user')->where('ID', $row->ID ?? '')->where('TabelUserID', 1)->first();
					$ch = '';
					if ($save == 2 && $uid_row) {
						$count = DB::table('leveluser')->where('UserID', $uid_row->ID)->where('LevelID', $raw->ID)->count();
						$ch = ($count > 0) ? 'checked' : '';
					} elseif ($save == 1) {
						$ch = 'checked';
					}
					@endphp
					<input {{ $ch }} type="checkbox" class="lvlcheck" name="LevelID[]" value="{{ $raw->ID }}"/> <span style="color:#000;"> <span id="nama_level_{{ $raw->ID }}">{{ $raw->Nama }}</span> &nbsp;
					
					</span> <br />
					@endforeach
				</div>	
			</div>
			
			
			<div class="ubah hidden">
			
			<div class="form-group col-md-12">
				<label class="col-form-label" for="Nama">Password Baru</label>
				<div class="controls">
					<input type="password" id="Password" name="Password" class="form-control" value="" />
				</div>
			</div>

			
			</div>
		</div>  
		
		
		<button onClick="btnEdit({{ $save }},1)" type="button" class="btn btn-bordered-success waves-effect  width-md waves-light btnEdit">{{ $btn }} Data</button>
		<button type="submit" class="btn btn-bordered-primary waves-effect  width-md waves-light btnSave">{{ __('header.save') }} Data</button>
		@endif
		<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect  width-md waves-light">{{ __('header.back') }}</button>
				
		</form>
</div>

@push('scripts')
<script type="text/javascript">

$(document).ready(function() {
	btnEdit({{ $save }});

	$("#f_user").validate({
		rules: {
			TabelUserID: {
				required: true     
			},EntityID: {
				required: true     
			},Nama: {
				required: true     
			},Password: {
				required: true     
			},Lock: {
				required: true     
			},
		},	
		submitHandler: function(form){
		var formData = new FormData(form);
				
		$.ajax({
			type:'POST',
			url: $(form).attr('action'),
			data:formData,
			cache:false,
			contentType: false,
			processData: false,
			success:function(data){
				if({{ $save }} == '1')
				{
					window.location.href = "{{ url(request()->segment(1)) }}";
				}
				
				if({{ $save }} == '2')
				{
					window.location.href = "{{ url(request()->segment(1) . '/view/' . ($row->ID ?? '')) }}";
				}

				alertsuccess("{{ __('header.alert-success') }}");
			},
			error: function(data){
				alertfail("{{ __('header.alert-error') }}");
			}
		});
		}
	});
});

function btnEdit(type, checkid = 0) {
	$("input:text").attr('disabled',true);
    $("input:file").attr('disabled',true);
    $("input:radio").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
    $("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
	$(".lvlcheck").attr('disabled',true);
	
	if (checkid == 1) 
	{
    $("input:text").removeAttr('disabled');
    $("input:file").removeAttr('disabled');
    $("input:radio").removeAttr('disabled');
    $("select").removeAttr('disabled');
    $("textarea").removeAttr('disabled');
	$("button:submit").removeAttr('disabled');
	$(".lvlcheck").removeAttr('disabled');
	$(".btnEdit").fadeOut(0);
	$(".btnSave").fadeIn(0);
   	}
}

function changeid(){
	url = "{{ url(request()->segment(1) . '/changeid') }}";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			TabelUserID : $("#TabelUserID").val(),
			EntityID : $("#EntityID").val(),
			_token: "{{ csrf_token() }}"
		},
		success: function(data) {
			$("#EntityID").html(data);
			autocomplete("EntityID");
		}
	});
}
changeid();

function back() {
	window.location.href = "{{ url(request()->segment(1)) }}";
}
</script>
@endpush

@endsection
