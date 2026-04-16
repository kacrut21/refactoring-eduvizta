@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'KdJenSekolah' => '',
        'Nama' => '',
        'JurusanSekolahID' => '',
    ];

    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}

$arrJurusanSekolah = !empty($row->JurusanSekolahID) ? explode(',', $row->JurusanSekolahID) : [];
@endphp

<div class="card">
    <div class="card-body">
        <div id="jenissekolah-config"
            data-save="{{ $save }}"
            data-index-url="{{ url(request()->segment(1)) }}"
            data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
            data-save-label="{{ __('header_lang.save') }}"></div>

        <form id="f_jenissekolah" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ __('jenissekolah.title') }}</h3>
                <div class="form-row mt-3">
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="KdJenSekolah">{{ __('jenissekolah.KdJenSekolah') }} *</label>
                        <div class="controls">
                            @if($save == 1)
                                <input type="text" id="KdJenSekolah" required name="KdJenSekolah" class="form-control" value="{{ $row->KdJenSekolah }}" />
                            @else
                                <input type="hidden" id="KdJenSekolah" required name="KdJenSekolah" class="form-control" value="{{ $row->KdJenSekolah }}" />
                                <p>{{ $row->KdJenSekolah }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="Nama">{{ __('jenissekolah.Nama') }} *</label>
                        <div class="controls">
                            @if($save == 1)
                                <input type="text" id="Nama" required name="Nama" class="form-control" value="{{ $row->Nama }}" />
                            @else
                                <input type="hidden" id="Nama" required name="Nama" class="form-control" value="{{ $row->Nama }}" />
                                <p>{{ $row->Nama }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="JurusanSekolahID">Jurusan Sekolah*</label>
                        <div class="controls">
                            <select name="JurusanSekolahID[]" id="JurusanSekolahID" class="form-control select2" multiple>
                                @foreach($jurusansekolah as $riw)
                                    <option value="{{ $riw->ID }}" {{ in_array($riw->ID, $arrJurusanSekolah) ? 'selected' : '' }}>{{ $riw->Nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            <button onclick="btnEdit(jenissekolahConfig.dataset.save, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data</button>
            <button type="button" onclick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var jenissekolahConfig = document.getElementById('jenissekolah-config');

autocomplete('JurusanSekolahID');

function savedata(formz){
    var formData = new FormData(formz);

    $.ajax({
        type:'POST',
        url: $(formz).attr('action'),
        data: formData,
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
                if(jenissekolahConfig.dataset.save == '1') {
                    window.location = jenissekolahConfig.dataset.indexUrl;
                }

                if(jenissekolahConfig.dataset.save == '2') {
                    window.location = jenissekolahConfig.dataset.viewUrl;
                }
                berhasil();
                alertsuccess();
            }
        },
        error: function(){
            $('.btnSave').html(jenissekolahConfig.dataset.saveLabel + ' Data');
            $('.btnSave').removeAttr('disabled');
            alertfail("{{ __('header_lang.alert-error') }}");
        }
    });
}

function btnEdit(type, checkid) {
    $('input:text').attr('disabled', true);
    $('input:file').attr('disabled', true);
    $('input:radio').attr('disabled', true);
    $('button:submit').attr('disabled', true);
    $('select').attr('disabled', true);
    $('textarea').attr('disabled', true);
    $('.btnSave').css('display', 'none');

    if (checkid == 1) {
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
    window.location = jenissekolahConfig.dataset.indexUrl;
}

$('#f_jenissekolah').submit(function(e){
    e.preventDefault();
    savedata(this);
});

btnEdit(jenissekolahConfig.dataset.save);
</script>
@endpush

@endsection
