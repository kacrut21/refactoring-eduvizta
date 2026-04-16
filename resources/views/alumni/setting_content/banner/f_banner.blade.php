@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'judul' => '',
        'deskripsi' => '',
        'link' => '',
        'image' => '',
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
		<form id="f_banner" onsubmit="savedata(this); return false;" method="POST" action="{{ url('alumni_banner/save/'.$save) }}" enctype="multipart/form-data">
            @csrf
		    <input type="hidden" name="id" id="id" value="{{ $row->id }}">
			<h3>Banner</h3>
				<div class="form-row mt-3">

				    <div class="form-group col-md-12">
                        <label class="col-form-label" for="judul">Judul Banner *</label>
                        <div class="controls">
                            <input type="text" id="judul" name="judul" class="form-control" value="{{ $row->judul ?? '' }}" required />
                        </div>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="deskripsi">Deskripsi</label>
                        <div class="controls">
                            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ $row->deskripsi ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="link">Link URL</label>
                        <div class="controls">
                            <input type="url" id="link" name="link" class="form-control" value="{{ $row->link ?? '' }}" placeholder="https://..." />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="gambar">Gambar Banner *</label>
                        <div class="controls">
                            <input type="file" id="gambar" name="gambar" class="form-control" {{ ($save == 1) ? 'required' : '' }} />
                            <input type="hidden" id="foto" name="foto" value="{{ $row->image ?? '' }}" />
                            <p>File Sebelumnya : {!! (($row->image ?? '') != "") ? "<a href='".CLIENT_HOST."/alumni/banner/".$row->image."' target='_blank'>".$row->image."</a>" : "(Tidak Ada)" !!}</p>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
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
                    window.location="{{ url('alumni_banner') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.href = "{{ url('alumni_banner/view') }}/" + $("#id").val();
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
    $("input:file").attr('disabled',true);
    $("input:url").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
    $("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
    $(".btnEdit").show();
	
	if (checkid == 1) 
	{
        $("input:text").removeAttr('disabled');
        $("input:file").removeAttr('disabled');
        $("input:url").removeAttr('disabled');
        $("select").removeAttr('disabled');
        $("textarea").removeAttr('disabled');
        $("button:submit").removeAttr('disabled');
        $(".btnEdit").fadeOut(0);
        $(".btnSave").fadeIn(0);
   	}
}
btnEdit({{ $save }});

function back() {
    window.location.href = "{{ url('alumni_banner') }}";
}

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
