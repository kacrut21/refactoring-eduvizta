@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'namamenu' => '',
        'link' => '',
        'url' => '',
        'icon' => '',
        'megamenu' => 0,
        'status' => 1
    ];
	
	$judul_h = __('header_lang.add');
	$btn = __('header_lang.add');
}
else
{
	$judul_h = __('header_lang.edit');
	$btn = __('header_lang.edit');
}
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_kanal" onsubmit="savedata(this); return false;" method="POST" action="{{ url('alumni_menu/save/'.$save) }}">
            @csrf
		    <input type="hidden" name="id" id="id" value="{{ $row->id }}">
			<h3>Menu Utama (Kanal)</h3>
				<div class="form-row mt-3">

				    <div class="form-group col-md-12">
                        <label class="col-form-label" for="namamenu">Nama Menu *</label>
                        <div class="controls">
                            <input type="text" id="namamenu" name="namamenu" class="form-control" value="{{ $row->namamenu ?? '' }}" required />
                        </div>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="url">Pilih Halaman Internal</label>
                        <div class="controls">
                            <select name="url" id="url" class="form-control select2">
                                <option value="">-- Pilih Halaman (Kosongkan jika pakai Link Eksternal) --</option>
                                @foreach($page as $p)
                                    <option value="{{ $p->id }}" {{ ($row->url == $p->id) ? 'selected' : '' }}>{{ $p->namamenu }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="link">Link Eksternal</label>
                        <div class="controls">
                            <input type="text" id="link" name="link" class="form-control" value="{{ $row->link ?? '' }}" placeholder="Isi jika menu mengarah ke URL luar (contoh: https://google.com)" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="icon">Icon (MDI Class)</label>
                        <div class="controls">
                            <input type="text" id="icon" name="icon" class="form-control" value="{{ $row->icon ?? '' }}" placeholder="Contoh: mdi mdi-home" />
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-form-label" for="megamenu">Mega Menu</label>
                        <div class="controls">
                            <select name="megamenu" id="megamenu" class="form-control">
                                <option value="0" {{ ($row->megamenu == 0) ? 'selected' : '' }}>Tidak</option>
                                <option value="1" {{ ($row->megamenu == 1) ? 'selected' : '' }}>Ya</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-form-label" for="status">Status Publish</label>
                        <div class="controls">
                            <select name="status" id="status" class="form-control">
                                <option value="1" {{ ($row->status == 1) ? 'selected' : '' }}>Published</option>
                                <option value="0" {{ ($row->status == 0) ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                    </div>
					
			</div>	
			<button onClick="btnEdit({{ $save }}, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
			<button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave" style="display:none;">{{ __('header_lang.save') }} Data</button>
			<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
				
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
                if("{{ $save }}" == '1')
                {
                    window.location="{{ url('alumni_menu') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.reload();
                }
                berhasil();
                alertsuccess(data.message);
            }
		},
		error: function(data){
			$(".btnSave").html("{{ __('header_lang.save') }} Data");
			$(".btnSave").removeAttr("disabled");
			alertfail("{{ __('header_lang.alert-error') }}");
		}
	});
}

function btnEdit(type, checkid) {
	$("input:text").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
	$(".btnSave").css('display','none');
    $(".btnEdit").show();
	
	if (checkid == 1) 
	{
        $("input:text").removeAttr('disabled');
        $("select").removeAttr('disabled');
        $("button:submit").removeAttr('disabled');
        $(".btnEdit").fadeOut(0);
        $(".btnSave").fadeIn(0);
   	}
}
btnEdit({{ $save }});

function back() {
    window.location.href = "{{ url('alumni_menu') }}";
}

function silahkantunggu(){
    $(".btnSave").html('<i class="fa fa-spinner fa-spin"></i> Silahkan tunggu...');
    $(".btnSave").attr("disabled","disabled");
}

function berhasil(){
    $(".btnSave").html("{{ __('header_lang.save') }} Data");
    $(".btnSave").removeAttr("disabled");
}

$(document).ready(function() {
    $('.select2').select2();
});
</script>
@endpush
@endsection
