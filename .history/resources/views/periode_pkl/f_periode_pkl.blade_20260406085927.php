@php
    $moduleSegment = request()->segment(1) ?: 'c_periode_pkl';
    if (empty($row)) {
        $row = (object) [
            'ID' => '',
            'NamaPeriode' => '',
            'TanggalMulai' => '',
            'TanggalSelesai' => '',
            'TanggalMulaiPKL' => '',
            'TanggalSelesaiPKL' => '',
            'TahunID' => '',
            'ProgramID' => '',
            'ProdiID' => '',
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
        <form id="f_periode_pkl" data-save="{{ $saveMode }}" data-row-id="{{ $row->ID }}" data-index-url="{{ url('c_periode_pkl') }}" action="{{ url($moduleSegment . '/save/' . $saveMode) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
        <h3>{{ __('periode_pkl.title', [], app()->getLocale()) ?: 'Periode PKL' }}</h3>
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
                    <label class="col-form-label" for="ProgramID">Program Kuliah *</label>
                    <div class="controls">
                        <select class="form-control" id="ProgramID" name="ProgramID">
                            <option value="">Pilih</option>
                            @foreach ($programOptions as $riw)
                                <option value="{{ $riw->ID }}" {{ $riw->ID == $row->ProgramID ? 'selected' : '' }}>{{ $riw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="ProdiID">Program Studi *</label>
                    <div class="controls">
                        <select class="form-control" id="ProdiID" name="ProdiID">
                            <option value="">Pilih</option>
                            @foreach ($prodiOptions as $riw)
                                <option value="{{ $riw->ID }}" {{ $riw->ID == $row->ProdiID ? 'selected' : '' }}>{{ get_field($riw->JenjangID, 'jenjang') }} | {{ $riw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="NamaPeriode">Nama Periode *</label>
                    <div class="controls">
                        <input type="text" id="NamaPeriode" name="NamaPeriode" class="form-control" value="{{ $row->NamaPeriode }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalMulai">Tanggal Mulai Pendaftaran *</label>
                    <div class="controls">
                        <input type="text" id="TanggalMulai" name="TanggalMulai" class="form-control" value="{{ tgl($row->TanggalMulai, '04') }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalSelesai">Tanggal Selesai Pendaftaran *</label>
                    <div class="controls">
                        <input type="text" id="TanggalSelesai" name="TanggalSelesai" class="form-control" value="{{ tgl($row->TanggalSelesai, '04') }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalMulaiPKL">Tanggal Mulai PKL *</label>
                    <div class="controls">
                        <input type="text" id="TanggalMulaiPKL" name="TanggalMulaiPKL" class="form-control" value="{{ tgl($row->TanggalMulaiPKL, '04') }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalSelesaiPKL">Tanggal Selesai PKL *</label>
                    <div class="controls">
                        <input type="text" id="TanggalSelesaiPKL" name="TanggalSelesaiPKL" class="form-control" value="{{ tgl($row->TanggalSelesaiPKL, '04') }}" />
                    </div>
                </div>
            </div>
        <button onClick="btnEdit({{ $saveMode }},1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
        <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
        <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
kalender('TanggalMulai');
kalender('TanggalSelesai');
kalender('TanggalMulaiPKL');
kalender('TanggalSelesaiPKL');

var periodePklForm = document.getElementById('f_periode_pkl');
var saveMode = Number(periodePklForm.dataset.save || 0);
var rowId = periodePklForm.dataset.rowId || '';
var indexUrl = periodePklForm.dataset.indexUrl || '';

$('#f_periode_pkl').validate({
    rules: {
        NamaPeriode: {
            required: true
        },
        TanggalMulai: {
            required: true
        },
        TanggalSelesai: {
            required: true
        },
        TanggalWisuda: {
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
                }else{
                    if(saveMode == 1)
                    {
                        window.location = indexUrl;
                    }

                    if(saveMode == 2)
                    {
                        load_content('c_periode_pkl/view/' + rowId);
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
btnEdit(saveMode);
</script>
@endpush

@endsection