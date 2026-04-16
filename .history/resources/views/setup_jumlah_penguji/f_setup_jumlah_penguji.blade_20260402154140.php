@php
    $moduleSegment = request()->segment(1) ?: 'setup_jumlah_penguji';
    if (empty($row)) {
        $row = (object) [
            'ID' => '',
            'Nama' => '',
            'JenjangID' => '',
            'JumlahPenguji' => '',
        ];
        $btn = __('header_lang.add');
    } else {
        $btn = __('header_lang.edit');
    }
    $saveMode = (int) $save;
    $rowId = (string) ($row->ID ?? '');
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <form id="f_tarif_sks" data-save="{{ $saveMode }}" data-row-id="{{ $rowId }}" data-index-url="{{ url($moduleSegment) }}" data-change-prodi-url="{{ url('c_programstudi/change_by_fakultas') }}" data-pilihan-prodi="{{ $row->PilihanProdi ?? '' }}" onsubmit="savedata(this); return false;" action="{{ url($moduleSegment . '/save/' . $save) }}" enctype="multipart/form-data">
            @csrf
            <input class="form-control" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>Setup Jumlah Penguji</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Pilihan Jenjang *</label>
                    <div class="controls">
                        <select id="JenjangID" name="JenjangID" required class="form-control">
                            @foreach ($jenjangOptions as $r)
                                <option value="{{ $r->ID }}" {{ $r->ID == $row->JenjangID ? 'selected' : '' }}>{{ $r->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Jumlah Penguji *</label>
                    <div class="controls">
                        <input type="number" id="JumlahPenguji" name="JumlahPenguji" value="{{ $row->JumlahPenguji }}" required class="form-control num">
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
var formSetupJumlahPenguji = document.getElementById('f_tarif_sks');
var formSaveMode = Number(formSetupJumlahPenguji.dataset.save || 0);
var rowId = formSetupJumlahPenguji.dataset.rowId || '';
var changeByFakultasUrl = formSetupJumlahPenguji.dataset.changeProdiUrl || '';
var indexUrl = formSetupJumlahPenguji.dataset.indexUrl || '';
var pilihanProdi = formSetupJumlahPenguji.dataset.pilihanProdi || '';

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
            $( '.alert-error' ).animate({
                backgroundColor: '#ec9b9b'
            }, 1000 );
            $( '.alert-error' ).animate({
                backgroundColor: '#df3d3d'
            }, 1000 );
            $( '.alert-error' ).animate({
                backgroundColor: '#ec9b9b'
            }, 1000 );
            $( '.alert-error' ).animate({
                backgroundColor: '#df3d3d'
            }, 1000 );

            $('.alert-error').show();
            $('.alert-error-content').html("{{ __('header_lang.alert-error') }}");
            window.setTimeout(function() { $('.alert-error').slideUp('slow'); }, 6000);
        }
    });
}

function btnEdit(type,checkid) {
    $('input:text').attr('disabled',true);
    $('input:file').attr('disabled',true);
    $('.num').attr('disabled',true);
    $('input:radio').attr('disabled',true);
    $('button:submit').attr('disabled',true);
    $('select').attr('disabled',true);
    $('textarea').attr('disabled',true);
    $('.btnSave').css('display','none');

    if (checkid == 1)
    {
        $('input:text').removeAttr('disabled');
        $('input:file').removeAttr('disabled');
        $('.num').removeAttr('disabled');
        $('input:radio').removeAttr('disabled');
        $('select').removeAttr('disabled');
        $('textarea').removeAttr('disabled');
        $('button:submit').removeAttr('disabled');
        $('.btnEdit').fadeOut(0);
        $('.btnSave').fadeIn(0);
    }
}
btnEdit(formSaveMode);

function getProdi(){
    $.ajax({
        url : changeByFakultasUrl,
        type: 'POST',
        data: {
            FakultasID : $('#PilihanFakultas').val(),
            ProdiID: pilihanProdi,
            _token: '{{ csrf_token() }}'
        },
        success: function(data){
            $('#PilihanProdi').html(data);
            autocomplete('PilihanProdi');
        }
    });
}
getProdi();
</script>
@endpush

@endsection
