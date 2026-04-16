@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'about' => ''
    ];
}
@endphp

<div class="card">
    <div class="card-body">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a href="#tab-edit" data-toggle="tab" aria-expanded="false" class="nav-link active">
                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                    <span class="d-none d-sm-block">Edit Text</span>            
                </a>
            </li>
            <li class="nav-item">
                <a href="#tab-view" data-toggle="tab" aria-expanded="true" class="nav-link">
                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                    <span class="d-none d-sm-block">View Plain</span> 
                </a>
            </li>
        </ul>
        <div class="tab-content border-none">
            <div role="tabpanel" class="tab-pane fade show active" id="tab-edit">
                <div class="row">
                    <div class="col-md-12">
                        <form id="f_about" onsubmit="simpandata(this);return false;" action="{{ url('alumni_about/save/'.$save) }}" method="post">
                            @csrf
                            <input type="hidden" id="id" name="id" value="{{ $row->id }}">
                            <textarea name="about" id="about" class="form-control tinymce" rows="10">{!! $row->about ?? '' !!}</textarea><br>
                            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab-view">
                <div class="row">
                    <div class="col-md-12">
                        {!! $row->about ?? '' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
    function initTinyMCE() {
        if (typeof tinymce === 'undefined') {
            console.error('TinyMCE is not loaded. Please check the asset path.');
            return;
        }

        // Destroy existing editors to prevent duplication issues
        if (tinymce.get('about')) {
            tinymce.get('about').remove();
        }

        tinymce.init({
            selector: 'textarea#about', // Menggunakan ID yang spesifik
            height: 400,
            plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                 "searchreplace wordcount visualblocks visualchars code fullscreen",
                 "insertdatetime nonbreaking save table directionality",
                 "emoticons template paste textcolor colorpicker textpattern"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
            automatic_uploads: true,
            image_advtab: true,
            images_upload_url: "{{ url('alumni_about/upload_file') }}",
            file_picker_types: 'image', 
            paste_data_images: true,
            relative_urls : false,
            remove_script_host : true,
            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', "{{ url('alumni_about/upload_file') }}");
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

    // Jalankan inisialisasi
    $(document).ready(function() {
        initTinyMCE();
    });
        
    function simpandata(formz){
        if(typeof tinymce !== 'undefined') {
            tinymce.triggerSave();
        }

        var formData = new FormData(formz);	
        $.ajax({
            type : "POST",
            url : $(formz).attr('action'),
            data: formData,
			cache:false,
			contentType: false,
			processData: false,	
            beforeSend: function(){
                silahkantunggu();
            },
            success : function(data){
                berhasil();
                alertsuccess(data.message || "Data Berhasil Disimpan!");
                // window.location.reload(); // Di-comment dulu agar user bisa melihat hasilnya
            },
            error : function(xhr){
                alertfail("Gagal menyimpan data!");
                berhasil();
            }
        });
    }

    function silahkantunggu(){
        $(".btnSave").html('<i class="fa fa-spinner fa-spin"></i> Silahkan tunggu...');
        $(".btnSave").attr("disabled","disabled");
    }

    function berhasil(){
        $(".btnSave").html("Simpan");
        $(".btnSave").removeAttr("disabled");
    }
</script>
@endpush

@endsection
