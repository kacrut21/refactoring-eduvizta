@extends('layouts.template1')
@section('content')

@php
$formatDate = function ($value) {
    if (empty($value) || $value === '0000-00-00') {
        return '';
    }

    return tgl($value, '04');
};

if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'TahunID' => '',
        'NamaPeriode' => '',
        'TanggalMulai' => '',
        'TanggalSelesai' => '',
        'TanggalWisuda' => '',
        'Tempat' => '',
        'AlamatTempat' => '',
        'JamMulai' => '',
        'JamSelesai' => '',
        'NoSK' => '',
        'TanggalSK' => '',
        'Kuota' => '',
    ];
    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}
@endphp

<div id="wisuda-form-config"
    data-save="{{ $save }}"
    data-index-url="{{ url(request()->segment(1)) }}"
    data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
    data-save-label="{{ __('header_lang.save') }}"></div>

<div class="card">
    <div class="card-body">
        <form id="f_wisuda" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
            @csrf
            <input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ __('wisuda.title') }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TahunID">Tahun/Semester *</label>
                    <div class="controls">
                        <select class="form-control" id="TahunID" name="TahunID">
                            @foreach(get_all('tahun') as $riw)
                                @php
                                    $selected = (string) $row->TahunID === (string) $riw->ID;
                                    if ((string) $save === '1') {
                                        $selected = (int) $riw->ProsesBuka === 1;
                                    }
                                @endphp
                                <option value="{{ $riw->ID }}" @selected($selected)>{{ $riw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="NamaPeriode">{{ __('wisuda.NamaPeriode') }} *</label>
                    <div class="controls">
                        <input type="text" id="NamaPeriode" name="NamaPeriode" class="form-control" value="{{ $row->NamaPeriode }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalMulai">{{ __('wisuda.TanggalMulai') }} *</label>
                    <div class="controls">
                        <input type="text" id="TanggalMulai" name="TanggalMulai" class="form-control" value="{{ $formatDate($row->TanggalMulai) }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalSelesai">{{ __('wisuda.TanggalSelesai') }} *</label>
                    <div class="controls">
                        <input type="text" id="TanggalSelesai" name="TanggalSelesai" class="form-control" value="{{ $formatDate($row->TanggalSelesai) }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalWisuda">{{ __('wisuda.TanggalWisuda') }} *</label>
                    <div class="controls">
                        <input type="text" id="TanggalWisuda" name="TanggalWisuda" class="form-control" value="{{ $formatDate($row->TanggalWisuda) }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Tempat">{{ __('wisuda.Tempat') }} *</label>
                    <div class="controls">
                        <input type="text" id="Tempat" name="Tempat" class="form-control" value="{{ $row->Tempat }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="AlamatTempat">{{ __('wisuda.AlamatTempat') }} *</label>
                    <div class="controls">
                        <textarea id="AlamatTempat" name="AlamatTempat" class="form-control">{{ $row->AlamatTempat }}</textarea>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="JamMulai">{{ __('wisuda.JamMulai') }} *</label>
                    <div class="controls">
                        <input type="text" required id="JamMulai" name="JamMulai" class="form-control" value="{{ $row->JamMulai }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="JamSelesai">{{ __('wisuda.JamSelesai') }} *</label>
                    <div class="controls">
                        <input type="text" required id="JamSelesai" name="JamSelesai" class="form-control" value="{{ $row->JamSelesai }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="NoSK">Nomor SK *</label>
                    <div class="controls">
                        <input type="text" required id="NoSK" name="NoSK" class="form-control" value="{{ $row->NoSK }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalSK">Tanggal SK *</label>
                    <div class="controls">
                        <input type="text" required id="TanggalSK" name="TanggalSK" class="form-control" value="{{ $formatDate($row->TanggalSK) }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Kuota">Kuota *</label>
                    <div class="controls">
                        <input type="number" min="0" id="Kuota" name="Kuota" class="form-control" value="{{ $row->Kuota }}" />
                    </div>
                </div>
            </div>
            <button onClick="btnEdit('{{ $save }}',1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data</button>
            <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var wisudaFormConfig = document.getElementById('wisuda-form-config');

kalender('TanggalMulai');
kalender('TanggalSelesai');
kalender('TanggalWisuda');
kalender('TanggalSK');
autocomplete('TahunID');

$('#JamMulai').timepicker({
    showMeridian: !1,
    icons: {
        up: 'mdi mdi-chevron-up',
        down: 'mdi mdi-chevron-down'
    },
    defaultTime : '0:00',
});

$('#JamSelesai').timepicker({
    showMeridian: !1,
    icons: {
        up: 'mdi mdi-chevron-up',
        down: 'mdi mdi-chevron-down'
    },
    defaultTime : '0:00',
});

$('#f_wisuda').validate({
    rules: {
        NamaPeriode: { required: true },
        TanggalMulai: { required: true },
        TanggalSelesai: { required: true },
        TanggalWisuda: { required: true },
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
            beforeSend:function(){
                silahkantunggu();
            },
            success:function(){
                if(wisudaFormConfig.dataset.save == '1')
                {
                    window.location = wisudaFormConfig.dataset.indexUrl;
                }

                if(wisudaFormConfig.dataset.save == '2')
                {
                    window.location = wisudaFormConfig.dataset.viewUrl;
                }

                alertsuccess("{{ __('header_lang.alert-success') }}");
            },
            error: function(){
                alertfail("{{ __('header_lang.alert-error') }}");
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

function back() {
    window.location = wisudaFormConfig.dataset.indexUrl;
}

btnEdit('{{ $save }}');
</script>
@endpush

@endsection