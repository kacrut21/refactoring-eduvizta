@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
	$row = (object)[];
	$row->id = '';	
	$row->tahun = '';
	$row->judulform = '';
	$row->deskripsi = '';
	$row->status = '';
	$row->listfield = '[]';
	
	$judul = __('header_lang.title_add');
	$slog = __('header_lang.slog_add');
	$btn = __('header_lang.add');
}
else
{
	$judul = __('header_lang.title_view');
	$slog = __('header_lang.slog_view') . ' <b>' . ($row->judulform ?? '') . '</b>';
	$btn = __('header_lang.edit');
}

$listfield = json_decode($row->listfield ?? '[]', true);
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_alumni_formulir" onsubmit="savedata(this); return false;" action="{{ url('alumni_formulir/save/'.$save) }}" enctype="multipart/form-data">
		@csrf
		<input type="hidden" name="id" id="id" value="{{ $row->id ?? '' }}">
			<h3>Formulir Alumni</h3>
			
			<div class="form-row mt-3">
				<div class="form-group col-md-12">
					<label class="col-form-label" for="tahun">Tahun *</label>
					<div class="controls">
						<input type="text" id="tahun" required name="tahun" class="form-control" value="{{ $row->tahun ?? '' }}" />
					</div>
				</div>
				
				<div class="form-group col-md-12">
					<label class="col-form-label" for="judulform">Judul Formulir *</label>
					<div class="controls">
						<input type="text" id="judulform" required name="judulform" class="form-control" value="{{ $row->judulform ?? '' }}" />
					</div>
				</div>
				
				<div class="form-group col-md-12">
					<label class="col-form-label" for="deskripsi">Deskripsi Formulir *</label>
					<div class="controls">
						<textarea name="deskripsi" id="deskripsi" class="form-control" rows="8">{{ $row->deskripsi ?? '' }}</textarea>
					</div>
				</div>
				
				<div id="mas_group_column" style="display:none">
					<div class="form-group col-md-12 pl-1 pr-1" id="form_template">
						<div class="row">
							<div class="form-group col-md-6">
								<select name="optform[]" class="form-control optform">
									<option value="input">Input</option>
									<option value="textarea">Textarea</option>
									<option value="select">Select Option</option>
									<option value="radio">Radio Button</option>
									<option value="checkbox">Checkbox</option>
									<option value="date">Date</option>
								</select>
							</div>
							<div class="form-group col-md-6">
								<select name="optrequired[]" class="form-control optrequired">
									<option value="non">Non Required</option>
									<option value="required">Required</option>
								</select>
							</div>
							<div class="form-group col-md-6">
								<input type="text" name="namafield[]" value="" placeholder="Masukan Judul Form" maxlength="200" class="form-control" />
							</div>
							<div class="form-group col-md-6">
								<div class="row">
									<div class="col-md-10 field_isi" style="display: none;">
										<input class="form-control" type="text" name="isifield[]" value="" placeholder="Masukan Daftar Pilihan, pisahkan dengan tanda titik koma (;)" />
									</div>
									<div class="col-md-2">
										<button type="button" class="btn btn-bordered-danger remove_el_field btn-block"><i class="mdi mdi-delete"></i></button>
									</div>
								</div>
							</div>
						</div>		
					</div>
				</div>
				
				<div id="form_only_column" class="w-100">
					@if(!empty($listfield))
						@foreach($listfield as $f)
						<div class="form-group col-md-12 pl-1 pr-1">
							<div class="row">
								<div class="form-group col-md-6">
									<select name="optform[]" class="form-control optform">
										<option value="input" {{ ($f['type'] ?? '') == 'input' ? 'selected' : '' }}>Input Text</option>
										<option value="textarea" {{ ($f['type'] ?? '') == 'textarea' ? 'selected' : '' }}>Textarea</option>
										<option value="select" {{ ($f['type'] ?? '') == 'select' ? 'selected' : '' }}>Select Option</option>
										<option value="radio" {{ ($f['type'] ?? '') == 'radio' ? 'selected' : '' }}>Radio Button</option>
										<option value="checkbox" {{ ($f['type'] ?? '') == 'checkbox' ? 'selected' : '' }}>Checkbox</option>
										<option value="date" {{ ($f['type'] ?? '') == 'date' ? 'selected' : '' }}>Date</option>
									</select>
								</div>
								<div class="form-group col-md-6">
									<select name="optrequired[]" class="form-control optrequired">
										<option value="non" {{ ($f['required'] ?? '') == 'non' ? 'selected' : '' }}>Non Required</option>
										<option value="required" {{ ($f['required'] ?? '') == 'required' ? 'selected' : '' }}>Required</option>
									</select>
								</div>
								<div class="form-group col-md-6">
									<input type="text" name="namafield[]" value="{{ $f['judulfield'] ?? '' }}" placeholder="Masukan Judul Form" maxlength="200" class="form-control" />
								</div>
								<div class="form-group col-md-6">
									@php
									$isi_text = '';
									if(!empty($f['isifield'])) {
										$isi_arr = [];
										foreach($f['isifield'] as $is) { $isi_arr[] = $is['nama']; }
										$isi_text = implode(';', $isi_arr);
									}
									$show_isi = in_array($f['type'] ?? '', ['select', 'radio', 'checkbox']) ? '' : 'display:none;';
									@endphp
									<div class="row">
										<div class="col-md-10 field_isi" style="{{ $show_isi }}">
											<input class="form-control" type="text" name="isifield[]" value="{{ $isi_text }}" placeholder="Masukan Daftar Pilihan, pisahkan dengan tanda titik koma (;)" />
										</div>
										<div class="col-md-2">
											<button type="button" class="btn btn-bordered-danger remove_el_field btn-block"><i class="mdi mdi-delete"></i></button>
										</div>
									</div>
								</div>
							</div>		
						</div>
						@endforeach
					@else
						<div class="form-group col-md-12 pl-1 pr-1">
							<div class="row">
								<div class="form-group col-md-6">
									<select name="optform[]" class="form-control optform">
										<option value="input">Input Text</option>
										<option value="textarea">Textarea</option>
										<option value="select">Select Option</option>
										<option value="radio">Radio Button</option>
										<option value="checkbox">Checkbox</option>
										<option value="date">Date</option>
									</select>
								</div>
								<div class="form-group col-md-6">
									<select name="optrequired[]" class="form-control optrequired">
										<option value="non">Non Required</option>
										<option value="required">Required</option>
									</select>
								</div>
								<div class="form-group col-md-6">
									<input type="text" name="namafield[]" value="" placeholder="Masukan Judul Form" maxlength="200" class="form-control" />
								</div>
								<div class="form-group col-md-6">
									<div class="row">
										<div class="col-md-10 field_isi" style="display: none;">
											<input class="form-control" type="text" name="isifield[]" value="" placeholder="Masukan Daftar Pilihan, pisahkan dengan tanda titik koma (;)" />
										</div>
										<div class="col-md-2">
											<button type="button" class="btn btn-bordered-danger remove_el_field btn-block"><i class="mdi mdi-delete"></i></button>
										</div>
									</div>
								</div>
							</div>		
						</div>
					@endif
				</div>

				<div class="form-group col-md-12">
					<button type="button" name="additem" class="additem btn btn-bordered-success">
						<span><i class="mdi mdi-plus"></i> Tambah Inputan</span>
					</button>
				</div>
				
				<div class="form-group col-md-12">
					<label class="col-form-label" for="status">Publish *</label>
					<div class="controls">
						<div class="bootstrap-switch bootstrap-switch-mini">
							<input type="checkbox" class="form-control" name="status" id="customSwitch1" value="1" {{ ($row->status ?? '') == 1 ? 'checked' : '' }}>
						</div>
					</div>
				</div>
					
			</div>	
			<button onClick="btnEdit({{ $save }},1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
			<button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data</button>
			<button type="button" onClick="window.location='{{ url('alumni_formulir') }}'" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
		</form>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
if(typeof tinymce !== 'undefined'){
    tinymce.EditorManager.editors = []; 
}

$("#customSwitch1").bootstrapSwitch({
	onText : "Ya",
	offText : "Tidak",
});	

function savedata(formz){
    var formData = new FormData(formz);	
	$.ajax({
		type:'POST',
		url: $(formz).attr('action'),
		data:formData,
		cache:false,
		contentType: false,
		processData: false,		
		beforeSend: function(r){
			silahkantunggu();
		},
		success:function(data){
			if(data.status == 'error'){
				alertfail();
				berhasil();
			}else{	
				berhasil();
				alertsuccess();
				window.location = "{{ url('alumni_formulir') }}";
			}
		},
		error: function(data){
			$(".btnSave").removeAttr("disabled");
			alertfail();
		}
	});
}
	
function btnEdit(type,checkid) {
	$(".additem, .remove_el_field, input, select, textarea, button:submit").attr('disabled',true);
	$(".btnSave").css('display','none');
	
	if (checkid == 1) {
		$(".additem, .remove_el_field, input, select, textarea, button:submit").removeAttr('disabled');
		$(".btnEdit").fadeOut(0);
		$(".btnSave").fadeIn(0);
   	}
}
btnEdit({{ $save }});

$('.additem').on('click', function(){
	var clone = $('#mas_group_column #form_template').clone();
	clone.removeAttr('id');
	clone.show();
	$('#form_only_column').append(clone); 
});

$(document).on('change', '.optform', function() {
	var val = $(this).val();
	var fieldIsi = $(this).closest('.row').find('.field_isi');
	if(val == "select" || val == "radio" || val == "checkbox"){
		fieldIsi.show();
	} else {
		fieldIsi.hide();
	}
});

$(document).on('click', '.remove_el_field', function(){
	$(this).closest('.form-group.col-md-12').remove(); 
});
</script>
@endpush
@endsection
