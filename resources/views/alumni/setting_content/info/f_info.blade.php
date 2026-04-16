@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'email' => '',
        'telepon' => '',
        'whatsapp' => '',
        'fax' => '',
        'instagram' => '',
        'facebook' => '',
        'twitter' => '',
        'youtube' => '',
        'logo' => ''
    ];
	
	$judul = __('header_lang.add');
	$btn = __('header_lang.add');
}
else
{
	$judul = __('header_lang.edit');
	$btn = __('header_lang.edit');
}
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_info" onsubmit="savedata(this); return false;" method="POST" action="{{ url('alumni_info/save') }}" enctype="multipart/form-data">
            @csrf
			<h3>Info Alumni</h3>
			<div class="form-row mt-3">
				<div class="form-group col-md-12">
					<label class="col-form-label" for="logo">Logo Panjang Alumni <span class="text-info">(Rekomendasi Ukuran : 266 x 57 px)</span></label>
					<div class="controls">
						<input type="file" id="logo" name="logo" class="form-control mb-1" />
						<input type="hidden" id="foto" name="foto" value="{{ $row->logo ?? '' }}" />
						<small>File Sebelumnya : {!! (($row->logo ?? '') != "") ? "<a href='".CLIENT_HOST."/alumni/logo/".$row->logo."' target='_blank'>".$row->logo."</a>" : "(Tidak Ada)" !!}</small>
					</div>
					<p class="mb-1 mt-1">Penerapan Logo :</p>
					<img src="{{ ASSETS_HOST }}/template1/assets/images/contoh-logo-panjang.png" alt="" class="w-100 border radius">
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="email">Email</label>
					<div class="controls">
						<input type="email" id="email" name="email" class="form-control email" value="{{ $row->email ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="telepon">Telepon</label>
					<div class="controls">
						<input type="text" id="telepon" name="telepon" onkeypress="return event.charCode > 47 && event.charCode < 58;" class="form-control" value="{{ $row->telepon ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="whatsapp">WhatsApp</label>
					<div class="controls">
						<input type="text" id="whatsapp" name="whatsapp" onkeypress="return event.charCode > 47 && event.charCode < 58;" class="form-control" value="{{ $row->whatsapp ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="fax">Fax</label>
					<div class="controls">
						<input type="text" id="fax" name="fax" onkeypress="return event.charCode > 47 && event.charCode < 58;" class="form-control" value="{{ $row->fax ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="instagram">Url Instagram</label>
					<div class="controls">
						<input type="url" id="instagram" name="instagram" class="form-control url" value="{{ $row->instagram ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="facebook">Url Facebook</label>
					<div class="controls">
						<input type="url" id="facebook" name="facebook" class="form-control url" value="{{ $row->facebook ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="twitter">Url Twitter</label>
					<div class="controls">
						<input type="url" id="twitter" name="twitter" class="form-control url" value="{{ $row->twitter ?? '' }}" />
					</div>
				</div>
				<div class="form-group col-md-12">
					<label class="col-form-label" for="youtube">Url Youtube</label>
					<div class="controls">
						<input type="url" id="youtube" name="youtube" class="form-control url" value="{{ $row->youtube ?? '' }}" />
					</div>
				</div>
				
			</div>		
			<button onClick="btnEdit(1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
			<button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave" style="display:none;">{{ __('header_lang.save') }} Data</button>
			
		</form>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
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
            if(data.status !== 'success'){
                alertfail(data.message || 'Terjadi kesalahan!');
                berhasil();
            }else{	
                berhasil();
                alertsuccess(data.message);
                window.location.reload();
            }
		},
		error: function(data){
			$(".btnSave").html("{{ __('header_lang.save') }} Data");
			$(".btnSave").removeAttr("disabled");
			alertfail("{{ __('header_lang.alert-error') }}");
		}
	});
}

function btnEdit(checkid) {
	$(".url").attr('disabled',true);
	$(".email").attr('disabled',true);
	$("input:text").attr('disabled',true);
    $("input:file").attr('disabled',true);
    $("input:radio").attr('disabled',true);
    $("input:checkbox").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
    $("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
    $(".btnEdit").show();
	
	if (checkid == 1) 
	{
        $(".url").removeAttr('disabled');
        $(".email").removeAttr('disabled');
        $("input:text").removeAttr('disabled');
        $("input:file").removeAttr('disabled');
        $("input:radio").removeAttr('disabled');
        $("input:checkbox").removeAttr('disabled');
        $("select").removeAttr('disabled');
        $("textarea").removeAttr('disabled');
        $("button:submit").removeAttr('disabled');
        $(".btnEdit").fadeOut(0);
        $(".btnSave").fadeIn(0);
   	}
}
btnEdit();

function silahkantunggu(){
    $(".btnSave").html('<i class="fa fa-spinner fa-spin"></i> Silahkan tunggu...');
    $(".btnSave").attr("disabled","disabled");
}

function berhasil(){
    $(".btnSave").html("{{ __('header_lang.save') }} Data");
    $(".btnSave").removeAttr("disabled");
}
</script>
@endpush
@endsection
