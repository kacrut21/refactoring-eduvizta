@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'Urut' => '',
        'Nama' => '',
    ];
    $judul = 'Tambah Data Master Modul';
    $btn = 'Tambah';
} else {
    $judul = 'Detail Data Master Modul';
    $btn = 'Ubah';
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="mastermodul-config" data-save="{{ $save }}" data-index-url="{{ url(request()->segment(1)) }}"></div>
        <form id="f_mastermodul" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">

            <h3>{{ $judul }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Urut">Urut *</label>
                    <div class="controls">
                        <input type="number" id="Urut" name="Urut" class="form-control number" value="{{ $row->Urut }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Nama *</label>
                    <div class="controls">
                        <input type="text" id="Nama" name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>
            </div>

            <button onClick="btnEdit(mastermodulConfig.dataset.save, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" id="save_mastermodul" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onclick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">Kembali <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var mastermodulConfig = document.getElementById('mastermodul-config');

$(document).ready(function() {
    btnEdit(mastermodulConfig.dataset.save);

    $('#f_mastermodul').validate({
        rules: {
            Urut: { required: true },
            Nama: { required: true }
        },
        submitHandler: function(form) {
            var formData = new FormData(form);

            $.ajax({
                type: 'POST',
                url: $(form).attr('action'),
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                dataType: 'json',
                beforeSend: function() {
                    silahkantunggu();
                },
                success: function(data) {
                    alertsuccess(data.message || 'Data berhasil disimpan.');
                    window.location.href = mastermodulConfig.dataset.indexUrl;
                },
                error: function(xhr) {
                    var response = xhr.responseJSON || {};
                    alertfail(response.message || 'Gagal menyimpan data!');
                    berhasil();
                }
            });
        }
    });
});

function btnEdit(type, checkid = 0) {
    if (checkid == 0) {
        $("input[type='number'], input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', true);
        $('#save_mastermodul').hide();
        $('.btnEdit').show();
    } else if (checkid == 1) {
        $("input[type='number'], input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', false);
        $('.btnEdit').hide();
        $('#save_mastermodul').show();
    }
}

function back() {
    window.location.href = mastermodulConfig.dataset.indexUrl;
}
</script>
@endpush

@endsection
