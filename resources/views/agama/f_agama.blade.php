@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'Nama' => '',
    ];
    $judul = __('agama.title_add');
    $slog = __('agama.slog_add');
    $btn = __('header_lang.add');
} else {
    $judul = __('agama.title_view');
    $slog = __('agama.slog_view') . '<b>' . ($row->Nama ?? '') . '</b>';
    $btn = __('header_lang.edit');
}
@endphp

<div class="card-box">
    <div class="row-fluid">
    </div>
    <div class="clearfix separator bottom"></div>
    <div id="agama-config"
        data-save="{{ $save }}"
        data-index-url="{{ url(request()->segment(1)) }}"
        data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
        data-save-label="{{ __('header_lang.save') }}"></div>

    <form id="f_agama" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
        <div class="row-fluid">
            <div class="span12">
                <div class="tab-pane active" id="tab-details">
                    <div class="well form-horizontal" id="oke">
                        <legend>{{ __('agama.title') }}</legend>

                        <div class="control-group">
                            <label class="control-label" for="Nama">{{ __('agama.Nama') }} *</label>
                            <div class="controls">
                                <input type="text" id="Nama" name="Nama" required class="span6 form-control" value="{{ $row->Nama }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button onclick="btnEdit(agamaConfig.dataset.save, 1)" type="button" class="btn btn-success btn-phone-block btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-primary btn-phone-block btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onclick="back()" class="btn btn-danger btn-phone-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </div>
    </form>
</div>

@push('scripts')
<script type="text/javascript">
var agamaConfig = document.getElementById('agama-config');

function savedata(formz) {
    var formData = new FormData(formz);

    $.ajax({
        type: 'POST',
        url: $(formz).attr('action'),
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function() {
            silahkantunggu();
        },
        success: function(data) {
            if (data == 'gagal') {
                alertfail();
                berhasil();
            } else {
                if (agamaConfig.dataset.save == '1') {
                    window.location = agamaConfig.dataset.indexUrl;
                }

                if (agamaConfig.dataset.save == '2') {
                    window.location = agamaConfig.dataset.viewUrl;
                }

                berhasil();
                alertsuccess();
            }
        },
        error: function() {
            $('.btnSave').html(agamaConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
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
    window.location = agamaConfig.dataset.indexUrl;
}

$('#f_agama').submit(function(e) {
    e.preventDefault();
    savedata(this);
});

btnEdit(agamaConfig.dataset.save);
</script>
@endpush

@endsection