@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'judul' => '',
        'isi' => '',
        'tanggal' => date('Y-m-d'),
        'waktu' => '',
        'tempat' => '',
        'gambar' => '',
        'publish' => 1,
        'metatitle' => '',
        'metakeywords' => '',
        'metadescription' => ''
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
		<form id="f_agenda" onsubmit="savedata(this); return false;" method="POST" action="{{ url('alumni_agenda/save/'.$save) }}" enctype="multipart/form-data">
            @csrf
		    <input type="hidden" name="id" id="id" value="{{ $row->id }}">
			<h3>Agenda</h3>
				<div class="form-row mt-3">

				    <div class="form-group col-md-12">
                        <label class="col-form-label" for="judul">Judul Agenda *</label>
                        <div class="controls">
                            <input type="text" id="judul" name="judul" class="form-control" value="{{ $row->judul ?? '' }}" required />
                        </div>
                    </div>
                    
                    <div class="form-group col-md-6">
                        <label class="col-form-label" for="tanggal">Tanggal *</label>
                        <div class="controls">
                            <input type="text" id="tanggal" name="tanggal" class="form-control datepicker" value="{{ date('d/m/Y', strtotime($row->tanggal)) }}" required />
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-form-label" for="waktu">Waktu</label>
                        <div class="controls">
                            <input type="text" id="waktu" name="waktu" class="form-control timepicker" value="{{ $row->waktu ?? '' }}" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="tempat">Tempat</label>
                        <div class="controls">
                            <input type="text" id="tempat" name="tempat" class="form-control" value="{{ $row->tempat ?? '' }}" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="isi">Isi Agenda *</label>
                        <div class="controls">
                            <textarea id="isi" name="isi" class="form-control tinymce" rows="10">{!! $row->isi ?? '' !!}</textarea>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="gambar">Gambar Utama</label>
                        <div class="controls">
                            <input type="file" id="gambar" name="gambar" class="form-control" />
                            <input type="hidden" id="foto" name="foto" value="{{ $row->gambar ?? '' }}" />
                            <p>File Sebelumnya : {!! (($row->gambar ?? '') != "") ? "<a href='".CLIENT_HOST."/alumni/agenda/".$row->gambar."' target='_blank'>".$row->gambar."</a>" : "(Tidak Ada)" !!}</p>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="publish">Status Publish</label>
                        <div class="controls">
                            <select name="publish" id="publish" class="form-control">
                                <option value="1" {{ ($row->publish == 1) ? 'selected' : '' }}>Published</option>
                                <option value="0" {{ ($row->publish == 0) ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3">
                        <hr>
                        <h4>SEO Metadata (Opsional)</h4>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="metatitle">Meta Title</label>
                        <div class="controls">
                            <input type="text" id="metatitle" name="metatitle" class="form-control" value="{{ $row->metatitle ?? '' }}" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="metakeywords">Meta Keywords</label>
                        <div class="controls">
                            <input type="text" id="metakeywords" name="metakeywords" class="form-control" value="{{ $row->metakeywords ?? '' }}" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="metadescription">Meta Description</label>
                        <div class="controls">
                            <textarea id="metadescription" name="metadescription" class="form-control" rows="3">{{ $row->metadescription ?? '' }}</textarea>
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
        images_upload_url: "{{ url('alumni_agenda/upload_file') }}",
        file_picker_types: 'image', 
        paste_data_images: true,
        relative_urls : false,
        remove_script_host : true,
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', "{{ url('alumni_agenda/upload_file') }}");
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
                    window.location="{{ url('alumni_agenda') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.href = "{{ url('alumni_agenda/view') }}/" + $("#id").val();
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
    window.location.href = "{{ url('alumni_agenda') }}";
}

function silahkantunggu(){
    $(".btnSave").html('<i class="fa fa-spinner fa-spin"></i> Silahkan tunggu...');
    $(".btnSave").attr("disabled","disabled");
}

function berhasil(){
    $(".btnSave").html("{{ __('header_lang.save') }} Data");
    $(".btnSave").removeAttr("disabled");
}

$(".datepicker").datepicker({
    dateFormat: 'dd/mm/yy',
    yearRange: '1980:{{ date("Y")+5 }}',
    changeMonth: true,
    changeYear: true
});	

$('.timepicker').datetimepicker({
    format:'H:i',
    datepicker:false,
    mask:'29:59'
});
</script>
@endpush
@endsection
