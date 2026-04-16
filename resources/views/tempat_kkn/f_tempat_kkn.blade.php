@php
    $moduleSegment = request()->segment(1) ?: 'c_tempat_kkn';
    if (empty($row)) {
        $row = (object) [
            'ID' => '',
            'TahunID' => '',
            'Nama' => '',
            'Alamat' => '',
            'DosenID' => '',
            'Kuota' => '',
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
        <form id="f_tempat_kkn" data-save="{{ $saveMode }}" data-row-id="{{ $row->ID }}" data-index-url="{{ url($moduleSegment) }}" action="{{ url($moduleSegment . '/save/' . $saveMode) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
        <h3>{{ $btn }} Data Tempat KKN</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TahunID">Tahun/Semester *</label>
                    <div class="controls">
                    <select class="form-control" id="TahunID" name="TahunID">
                        <option value="">Pilih</option>
                        @foreach ($tahunOptions as $riw)
                            @php
                                if ($saveMode == 1) {
                                    $select = ($riw->ProsesBuka == 1) ? 'selected' : '';
                                } else {
                                    $select = ($row->TahunID == $riw->ID) ? 'selected' : '';
                                }
                                $aktif = ($riw->ProsesBuka == 1) ? '(Aktif)' : '';
                            @endphp
                            <option value="{{ $riw->ID }}" {{ $select }}>{{ $riw->Nama }} {{ $aktif }}</option>
                        @endforeach
                    </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Nama Tempat *</label>
                    <div class="controls">
                        <input type="text" id="Nama" required name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Alamat">Alamat *</label>
                    <div class="controls">
                        <textarea id="Alamat" required name="Alamat" class="form-control">{{ $row->Alamat }}</textarea>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="DosenID">Dosen *</label>
                    <div class="controls">
                        <select id="DosenID" name="DosenID" class="form-control" required>
                            <option value=""> Pilih </option>
                            @foreach($dosenOptions as $dos)
                                <option value="{{ $dos->ID }}" {{ $row->DosenID == $dos->ID ? 'selected' : '' }}>{{ $dos->NIDN }} | {{ $dos->Title }} {{ $dos->Nama }} {{ $dos->Gelar }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Kuota">Kuota Mahasiswa *</label>
                    <div class="controls">
                        <div class="input-group">
                            <input type="number" id="Kuota" required name="Kuota" class="form-control num" value="{{ $row->Kuota }}" />
                            <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2">Orang</span>
                            </div>
                        </div>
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
autocomplete('DosenID','','-- Pilih Dosen --');

var tempatKknForm = document.getElementById('f_tempat_kkn');
var formSaveMode = Number(tempatKknForm.dataset.save || 0);
var rowId = tempatKknForm.dataset.rowId || '';
var indexUrl = tempatKknForm.dataset.indexUrl || '';

function savedata(formz){
    var formData = new FormData(formz);
    $.ajax({
        type:'POST',
        url: $(formz).attr('action'),
        data:formData,
        cache:false,
        contentType: false,
        processData: false,
        beforeSend: function(){
            silahkantunggu();
        },
        success:function(data){
            if(data == 'gagal'){
                alertfail();
                berhasil();
            }else{
                if(formSaveMode == 1)
                {
                    window.location = indexUrl;
                }

                if(formSaveMode == 2)
                {
                    load_content('{{ $moduleSegment }}/view/' + rowId);
                }
                berhasil();
                alertsuccess();
            }
        },
        error: function(){
            $('.btnSave').html("{{ __('header_lang.save') }} Data <icon class='icon-check icon-white-t'></icon>");
            $('.btnSave').removeAttr('disabled');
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

$('#f_tempat_kkn').on('submit', function(){
    savedata(this);
    return false;
});

function btnEdit(type,checkid) {
    $('input:text').attr('disabled',true);
    $('.num').attr('disabled',true);
    $('input:file').attr('disabled',true);
    $('input:radio').attr('disabled',true);
    $('button:submit').attr('disabled',true);
    $('select').attr('disabled',true);
    $('textarea').attr('disabled',true);
    $('.btnSave').css('display','none');

    if (checkid == 1)
    {
        $('input:text').removeAttr('disabled');
        $('.num').removeAttr('disabled');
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
