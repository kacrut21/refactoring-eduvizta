@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'Kode' => '',
        'Nama' => '',
        'ProdiID' => '',
    ];

    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}

$arrProdi = !empty($row->ProdiID) ? explode(',', $row->ProdiID) : [];
@endphp

<div class="card">
    <div class="card-body">
        <div id="jurusansekolah-config"
            data-save="{{ $save }}"
            data-index-url="{{ url(request()->segment(1)) }}"
            data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
            data-save-label="{{ __('header_lang.save') }}"></div>

        <form id="f_jurusansekolah" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>Jurusan Sekolah</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Kode">Kode *</label>
                    <div class="controls">
                        <input type="text" id="Kode" required name="Kode" class="form-control" value="{{ $row->Kode }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Nama *</label>
                    <div class="controls">
                        <input type="text" id="Nama" required name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="ProdiID">Program Studi*</label>
                    <div class="controls">
                        <select name="ProdiID[]" id="ProdiID" class="form-control select2" multiple>
                            @foreach($prodi as $riw)
                                <option value="{{ $riw->ID }}" {{ in_array($riw->ID, $arrProdi) ? 'selected' : '' }}>{{ get_field($riw->JenjangID, 'jenjang') }} | {{ $riw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button onclick="btnEdit(jurusansekolahConfig.dataset.save, 1)" type="button" class="btn btn-success btn-phone-block btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-primary btn-phone-block btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onclick="back()" class="btn btn-danger btn-phone-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var jurusansekolahConfig = document.getElementById('jurusansekolah-config');

autocomplete('ProdiID');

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
                if(jurusansekolahConfig.dataset.save == '1')
                {
                    window.location = jurusansekolahConfig.dataset.indexUrl;
                }

                if(jurusansekolahConfig.dataset.save == '2')
                {
                    window.location = jurusansekolahConfig.dataset.viewUrl;
                }
                berhasil();
                alertsuccess();
            }
        },
        error: function(){
            $('.btnSave').html(jurusansekolahConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
            $('.btnSave').removeAttr('disabled');
            alertfail("{{ __('header_lang.alert-error') }}");
        }
    });
}

function btnEdit(type,checkid) {
    $('input:text').attr('disabled',true);
    $('input:file').attr('disabled',true);
    $('input:radio').attr('disabled',true);
    $('button:submit').attr('disabled',true);
    $('select').attr('disabled',true);
    $('textarea').attr('disabled',true);
    $('.btnSave').css('display','none');

    if (checkid == 1)
    {
        $('input:text').removeAttr('disabled');
        $('input:file').removeAttr('disabled');
        $('input:radio').removeAttr('disabled');
        $('select').removeAttr('disabled');
        $('textarea').removeAttr('disabled');
        $('button:submit').removeAttr('disabled');
        $('.btnEdit').fadeOut(0);
        $('.btnSave').fadeIn(0);
    }
}

function back() {
    window.location = jurusansekolahConfig.dataset.indexUrl;
}

$('#f_jurusansekolah').submit(function(e){
    e.preventDefault();
    savedata(this);
});

btnEdit(jurusansekolahConfig.dataset.save);
</script>
@endpush

@endsection
