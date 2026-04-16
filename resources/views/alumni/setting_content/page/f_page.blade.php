@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'namamenu' => '',
        'isi' => '',
        'link' => '',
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
		<form id="f_page" onsubmit="savedata(this); return false;" method="POST" action="{{ url('alumni_page/save/'.$save) }}">
            @csrf
		    <input type="hidden" name="id" id="id" value="{{ $row->id }}">
			<h3>Custom Page</h3>
				<div class="form-row mt-3">

				    <div class="form-group col-md-12">
                        <label class="col-form-label" for="namamenu">Nama Menu *</label>
                        <div class="controls">
                            <input type="text" id="namamenu" name="namamenu" class="form-control" value="{{ $row->namamenu ?? '' }}" required />
                        </div>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="link">Link Eksternal (Opsional)</label>
                        <div class="controls">
                            <input type="text" id="link" name="link" class="form-control" value="{{ $row->link ?? '' }}" placeholder="Isi jika menu mengarah ke URL luar" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="isi">Isi Halaman</label>
                        <div class="controls">
                            <textarea id="isi" name="isi" class="form-control tinymce" rows="10">{!! $row->isi ?? '' !!}</textarea>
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
function initTinyMCE() {
    if (typeof tinymce === 'undefined') return;

    if (tinymce.get('isi')) {
        tinymce.get('isi').remove();
    }

    tinymce.init({
        selector: 'textarea#isi',
        height: 200,
        plugins: [
            "advlist autolink lists link image charmap print preview hr anchor pagebreak",
             "searchreplace wordcount visualblocks visualchars code fullscreen",
             "insertdatetime nonbreaking save table directionality",
             "emoticons template paste textcolor colorpicker textpattern"
        ],
        toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
        automatic_uploads: true,
        image_advtab: true,
        images_upload_url: "{{ url('alumni_page/upload_file') }}",
        file_picker_types: 'image', 
        paste_data_images: true,
        relative_urls : false,
        remove_script_host : true,
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', "{{ url('alumni_page/upload_file') }}");
            xhr.onload = function() {
                var json;
                if (xhr.status != 200) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                json = JSON.parse(xhr.responseText);
                if (!json || typeof json.location != 'string') {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                success(json.location);
            };
            formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            formData.append('_token', "{{ csrf_token() }}");
            xhr.send(formData);
        }
    });
}

$(document).ready(function() {
    initTinyMCE();
});

function savedata(formz){
    if(typeof tinymce !== 'undefined') tinymce.triggerSave();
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
                    window.location="{{ url('alumni_page') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.href = "{{ url('alumni_page/view') }}/" + $("#id").val();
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
    $("input:radio").attr('disabled',true);
    $("input:checkbox").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
    $("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
    $(".btnEdit").show();
	
	if (checkid == 1) 
	{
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
btnEdit({{ $save }});

function back() {
    window.location.href = "{{ url('alumni_page') }}";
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
