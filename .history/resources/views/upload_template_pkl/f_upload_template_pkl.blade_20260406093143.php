@php
    $moduleSegment = request()->segment(1) ?: 'c_upload_template_pkl';
    if (empty($row)) {
        $row = (object) [
            'ID' => '',
            'File' => '',
            'DeskripsiFile' => '',
        ];
        $btn = __('header_lang.add');
    } else {
        $btn = __('header_lang.edit');
    }
    $saveMode = (int) $save;
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <form id="f_upload_template" data-save="{{ $saveMode }}" data-row-id="{{ $row->ID }}" data-index-url="{{ url($moduleSegment) }}" action="{{ url($moduleSegment . '/save/' . $saveMode) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
        <h3>{{ __('header_lang.title') }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="File">File *</label>
                    <div class="controls">
                        <input type="file" id="File" name="File" class="form-control" {{ $saveMode == 1 ? 'required' : '' }} accept=".pdf,.doc,.docx" />
                        <br>&nbsp;
                        File sebelumnya : {!! $row->File != '' ? '<a target="_blank" href="' . CLIENT_HOST . '/upload_template_pkl/' . $row->File . '">' . $row->File . '</a>' : 'Tidak Ada' !!}
                        <input type="hidden" value="{{ $row->File }}" name="fileLama">
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="DeskripsiFile">Deskripsi File *</label>
                    <div class="controls">
                        <textarea id="DeskripsiFile" name="DeskripsiFile" class="form-control">{{ $row->DeskripsiFile }}</textarea>
                    </div>
                </div>
            </div>
        <button onClick="btnEdit(formSaveMode,1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
        <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
        <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var uploadTemplateForm = document.getElementById('f_upload_template');
var formSaveMode = Number(uploadTemplateForm.dataset.save || 0);
var rowId = uploadTemplateForm.dataset.rowId || '';
var indexUrl = uploadTemplateForm.dataset.indexUrl || '';

$('#f_upload_template').validate({
    rules: {
        DeskripsiFile: {
            required: true
        }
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
                if(data == 'gagal'){
                    alertfail();
                    berhasil();
                }else if(String(data).indexOf('The filetype you are attempting to upload is not allowed.') !== -1){
                    alert(data);
                }else{
                    if(formSaveMode == 1)
                    {
                        window.location = indexUrl;
                    }

                    if(formSaveMode == 2)
                    {
                        load_content('{{ $moduleSegment }}/view/' + rowId);
                    }
                    $( '.alert-success' ).animate({ backgroundColor: '#dff0d8' }, 1000 );
                    $( '.alert-success' ).animate({ backgroundColor: '#b6ef9e' }, 1000 );
                    $( '.alert-success' ).animate({ backgroundColor: '#dff0d8' }, 1000 );
                    $( '.alert-success' ).animate({ backgroundColor: '#b6ef9e' }, 1000 );

                    $('.alert-success').show();
                    $('.alert-success-content').html("{{ __('header_lang.alert-success') }}");
                    window.setTimeout(function() { $('.alert-success').slideUp(); }, 10000);
                }
            },
            error: function(){
                $( '.alert-error' ).animate({ backgroundColor: '#ec9b9b' }, 1000 );
                $( '.alert-error' ).animate({ backgroundColor: '#df3d3d' }, 1000 );
                $( '.alert-error' ).animate({ backgroundColor: '#ec9b9b' }, 1000 );
                $( '.alert-error' ).animate({ backgroundColor: '#df3d3d' }, 1000 );

                $('.alert-error').show();
                $('.alert-error-content').html("{{ __('header_lang.alert-error') }}");
                window.setTimeout(function() { $('.alert-error').slideUp('slow'); }, 6000);
            }
        });
    }
});

function btnEdit(type,checkid) {
    $('input').attr('disabled',true);
    $('input:file').attr('disabled',true);
    $('input:radio').attr('disabled',true);
    $('button:submit').attr('disabled',true);
    $('select').attr('disabled',true);
    $('textarea').attr('disabled',true);
    $('.btnSave').css('display','none');

    if (checkid == 1)
    {
        $('input').removeAttr('disabled');
        $('input:file').removeAttr('disabled');
        $('input:radio').removeAttr('disabled');
        $('select').removeAttr('disabled');
        $('textarea').removeAttr('disabled');
        $('button:submit').removeAttr('disabled');
        $('.btnEdit').fadeOut(0);
        $('.btnSave').fadeIn(0);
    }
}
btnEdit(formSaveMode);
</script>
@endpush

@endsection
