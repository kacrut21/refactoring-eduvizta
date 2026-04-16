@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'IdentitasID' => '',
        'Nama' => '',
        'Alamat' => '',
        'Kota' => '',
        'Telepon' => '',
        'Fax' => '',
    ];
    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="kampus-config"
            data-save="{{ $save }}"
            data-index-url="{{ url(request()->segment(1)) }}"
            data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
            data-save-label="{{ __('header_lang.save') }}"></div>

        <form id="f_kampus" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ __('kampus.title') }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="IdentitasID">{{ __('kampus.IdentitasID') }} *</label>
                    <div class="controls">
                        <select id="IdentitasID" required name="IdentitasID" class="form-control">
                            <option value="">-- {{ __('kampus.select') }} {{ __('kampus.IdentitasID') }} --</option>
                            @foreach($identitasOptions as $riw)
                                <option value="{{ $riw->ID }}" @selected((string) $row->IdentitasID === (string) $riw->ID)>{{ $riw->NamaPT }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">{{ __('kampus.Nama') }} *</label>
                    <div class="controls">
                        <input type="text" id="Nama" required name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Alamat">{{ __('kampus.Alamat') }} *</label>
                    <div class="controls">
                        <input type="text" id="Alamat" required name="Alamat" class="form-control" value="{{ $row->Alamat }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Kota">{{ __('kampus.Kota') }} *</label>
                    <div class="controls">
                        <input type="text" id="Kota" required name="Kota" class="form-control" value="{{ $row->Kota }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Telepon">{{ __('kampus.Telepon') }} *</label>
                    <div class="controls">
                        <input type="number" id="Telepon" required name="Telepon" class="form-control number" value="{{ $row->Telepon }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Fax">{{ __('kampus.Fax') }} *</label>
                    <div class="controls">
                        <input type="number" id="Fax" required name="Fax" class="form-control number" value="{{ $row->Fax }}" />
                    </div>
                </div>
            </div>

            <button onclick="btnEdit(kampusConfig.dataset.save, 1)" type="button" class="btn btn-success btn-phone-block btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-primary btn-phone-block btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onclick="back()" class="btn btn-danger btn-phone-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var kampusConfig = document.getElementById('kampus-config');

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
                if(kampusConfig.dataset.save == '1')
                {
                    window.location = kampusConfig.dataset.indexUrl;
                }

                if(kampusConfig.dataset.save == '2')
                {
                    window.location = kampusConfig.dataset.viewUrl;
                }
                berhasil();
                alertsuccess();
            }
        },
        error: function(){
            $('.btnSave').html(kampusConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
            $('.btnSave').removeAttr('disabled');
            alertfail('Kesalahan jaringan, cobalah beberapa saat lagi.');
        }
    });
}

function btnEdit(type,checkid) {
    $('.number').attr('disabled',true);
    $('input:text').attr('disabled',true);
    $('input:file').attr('disabled',true);
    $('input:radio').attr('disabled',true);
    $('button:submit').attr('disabled',true);
    $('select').attr('disabled',true);
    $('textarea').attr('disabled',true);
    $('.btnSave').css('display','none');

    if (checkid == 1)
    {
        $('.number').removeAttr('disabled');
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
    window.location = kampusConfig.dataset.indexUrl;
}

$('#f_kampus').submit(function(e){
    e.preventDefault();
    savedata(this);
});

btnEdit(kampusConfig.dataset.save);
</script>
@endpush

@endsection
