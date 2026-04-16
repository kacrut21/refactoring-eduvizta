@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'AksesID' => '',
        'MasterModulID' => '',
        'Nama' => '',
        'Ikon' => '',
        'Urut' => '',
        'Script' => '',
        'Keterangan' => '',
    ];
    $judul = 'Tambah Data Modul Grup';
    $btn = 'Tambah';
} else {
    $judul = 'Detail Data Modul Grup';
    $btn = 'Ubah';
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="modulgrup-config" data-save="{{ $save }}" data-index-url="{{ url(request()->segment(1)) }}"></div>
        <form id="f_modulgrup" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="col-dm-12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ $judul }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="AksesID">Akses *</label>
                    <select class="form-control" required id="AksesID" name="AksesID">
                        <option value="">-- Pilih Akses --</option>
                        @foreach(get_all('akses') as $raw)
                            <option value="{{ $raw->ID }}" @selected(($row->AksesID ?? '') == $raw->ID)>{{ $raw->Nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="MasterModulID">Master Modul *</label>
                    <div class="controls">
                        <select class="form-control" required id="MasterModulID" name="MasterModulID">
                            <option value="">-- Pilih Master Modul --</option>
                            @foreach(get_all('mastermodul') as $raw)
                                <option value="{{ $raw->ID }}" @selected(($row->MasterModulID ?? '') == $raw->ID)>{{ $raw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Nama *</label>
                    <div class="controls">
                        <input type="text" required id="Nama" name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Ikon">Ikon *</label>
                    <div class="controls">
                        <input type="text" required id="Ikon" name="Ikon" class="form-control" value="{{ $row->Ikon }}" placeholder="Inputkan path gambar." />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Urut">Urut *</label>
                    <div class="controls">
                        <input type="number" required id="Urut" name="Urut" class="form-control" value="{{ $row->Urut }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Script">Link/URL *</label>
                    <div class="controls">
                        <input type="text" required id="Script" name="Script" class="form-control" value="{{ $row->Script }}" />
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Keterangan">Deskripsi *</label>
                    <div class="controls">
                        <textarea required id="Keterangan" name="Keterangan" class="form-control">{{ $row->Keterangan }}</textarea>
                    </div>
                </div>
            </div>

            <button onClick="btnEdit(modulgrupConfig.dataset.save, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
            <button type="submit" id="save_modulgrup" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan Data</button>
            <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">Kembali</button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var modulgrupConfig = document.getElementById('modulgrup-config');

$(document).ready(function() {
    btnEdit(modulgrupConfig.dataset.save);

    $('#f_modulgrup').validate({
        rules: {
            AksesID: { required: true },
            MasterModulID: { required: true },
            Nama: { required: true },
            Ikon: { required: true },
            Urut: { required: true },
            Script: { required: true },
            Keterangan: { required: true }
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
                    window.location.href = modulgrupConfig.dataset.indexUrl;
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
        $('#save_modulgrup').hide();
        $('.btnEdit').show();
    } else if (checkid == 1) {
        $("input[type='number'], input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', false);
        $('.btnEdit').hide();
        $('#save_modulgrup').show();
    }
}

function back() {
    window.location.href = modulgrupConfig.dataset.indexUrl;
}
</script>
@endpush

@endsection
