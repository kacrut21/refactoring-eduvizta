@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'JenjangID' => '',
        'Nama' => '',
        'NamaInggris' => '',
        'JumlahSemester' => '',
        'NamaPanjang' => '',
        'NamaPanjang2' => '',
        'IstilahTugasAkhir' => '',
    ];
    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="jenjang-config"
            data-save="{{ $save }}"
            data-index-url="{{ url(request()->segment(1)) }}"
            data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
            data-save-label="{{ __('header_lang.save') }}"></div>

        <form id="f_jenjang" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ __('jenjang.title') }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="JenjangID">{{ __('jenjang.JenjangID') }} *</label>
                    <div class="controls">
                        <input type="text" @if((string) $save === '2') readonly @endif required id="JenjangID" name="JenjangID" class="form-control" value="{{ $row->JenjangID }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">{{ __('jenjang.Nama') }} *</label>
                    <div class="controls">
                        <input type="text" @if((string) $save === '2') readonly @endif required id="Nama" name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="NamaInggris">{{ __('jenjang.NamaInggris') }} *</label>
                    <div class="controls">
                        <input type="text" required id="NamaInggris" name="NamaInggris" class="form-control" value="{{ $row->NamaInggris }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="JumlahSemester">{{ __('jenjang.JumlahSemester') }} *</label>
                    <div class="controls">
                        <input type="number" required id="JumlahSemester" name="JumlahSemester" class="form-control num" value="{{ $row->JumlahSemester }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="NamaPanjang">{{ __('jenjang.NamaPanjang') }} *</label>
                    <div class="controls">
                        <input type="text" required id="NamaPanjang" name="NamaPanjang" class="form-control" value="{{ $row->NamaPanjang }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="NamaPanjang2">{{ __('jenjang.NamaPanjang2') }} *</label>
                    <div class="controls">
                        <input type="text" required id="NamaPanjang2" name="NamaPanjang2" class="form-control" value="{{ $row->NamaPanjang2 }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="IstilahTugasAkhir">{{ __('jenjang.IstilahTugasAkhir') }} *</label>
                    <div class="controls">
                        <input type="text" required id="IstilahTugasAkhir" name="IstilahTugasAkhir" class="form-control" value="{{ $row->IstilahTugasAkhir }}" />
                    </div>
                </div>
            </div>

            <button onclick="btnEdit(jenjangConfig.dataset.save, 1)" type="button" class="btn btn-success btn-phone-block btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-primary btn-phone-block btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onclick="back()" class="btn btn-danger btn-phone-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var jenjangConfig = document.getElementById('jenjang-config');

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
                if(jenjangConfig.dataset.save == '1')
                {
                    window.location = jenjangConfig.dataset.indexUrl;
                }

                if(jenjangConfig.dataset.save == '2')
                {
                    window.location = jenjangConfig.dataset.viewUrl;
                }
                berhasil();
                alertsuccess();
            }
        },
        error: function(){
            $('.btnSave').html(jenjangConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
            $('.btnSave').removeAttr('disabled');
            alertfail('Kesalahan jaringan, cobalah beberapa saat lagi.');
        }
    });
}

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

function back() {
    window.location = jenjangConfig.dataset.indexUrl;
}

$('#f_jenjang').submit(function(e){
    e.preventDefault();
    savedata(this);
});

btnEdit(jenjangConfig.dataset.save);
</script>
@endpush

@endsection
