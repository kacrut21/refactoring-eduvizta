@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'Icon' => '',
        'MdlGrpID' => '',
        'Nama' => '',
        'Script' => '',
        'Urut' => '',
        'AksesID' => '',
        'Author' => '',
        'Keyword' => '',
    ];
    $judul = 'Tambah Data Modul';
    $btn = 'Tambah';
} else {
    $judul = 'Detail Data Modul';
    $btn = 'Ubah';
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="modul-config" data-save="{{ $save }}" data-index-url="{{ url(request()->segment(1)) }}"></div>
        <form id="f_modul" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="col-md-12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ $judul }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="MdlGrpID">Grup Modul *</label>
                    <div class="controls">
                        <select name="MdlGrpID" required id="MdlGrpID" class="form-control">
                            <option value="">-- Pilih Grup Modul --</option>
                            @foreach($groupOptions as $option)
                                <option value="{{ $option->ID }}" @selected(($row->MdlGrpID ?? '') == $option->ID)>{{ $option->NamaMasterModul }} - {{ $option->NamaModulGrup }}</option>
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
                    <label class="col-form-label" for="Icon">Icon</label>
                    <div class="controls">
                        <input type="text" id="Icon" name="Icon" class="form-control" value="{{ $row->Icon }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Script">Script *</label>
                    <div class="controls">
                        <input type="text" required id="Script" name="Script" class="form-control" value="{{ $row->Script }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Urut">Urut *</label>
                    <div class="controls">
                        <input type="number" required id="Urut" name="Urut" class="form-control" value="{{ $row->Urut }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="AksesID">Akses *</label>
                    <div class="controls">
                        <select class="form-control" required id="AksesID" name="AksesID">
                            <option value="">-- Pilih Akses --</option>
                            @foreach(get_all('akses') as $raw)
                                <option value="{{ $raw->ID }}" @selected(($row->AksesID ?? '') == $raw->ID)>{{ $raw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Author">Author *</label>
                    <div class="controls">
                        <input type="text" required id="Author" name="Author" class="form-control" value="{{ $row->Author }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Keyword">Keyword Pencarian *</label>
                    <div class="controls">
                        <input type="text" required id="Keyword" name="Keyword" class="form-control" value="{{ $row->Keyword }}" />
                    </div>
                </div>
            </div>

            <button onClick="btnEdit(modulConfig.dataset.save, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
            <button type="submit" id="save_modul" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan Data</button>
            <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">Kembali</button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var modulConfig = document.getElementById('modul-config');

$(document).ready(function() {
    btnEdit(modulConfig.dataset.save);

    $('#f_modul').validate({
        rules: {
            MdlGrpID: { required: true },
            Nama: { required: true },
            Script: { required: true },
            Urut: { required: true },
            AksesID: { required: true },
            Author: { required: true },
            Keyword: { required: true }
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
                    window.location.href = modulConfig.dataset.indexUrl;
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
        $('#save_modul').hide();
        $('.btnEdit').show();
    } else if (checkid == 1) {
        $("input[type='number'], input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', false);
        $('.btnEdit').hide();
        $('#save_modul').show();
    }
}

function back() {
    window.location.href = modulConfig.dataset.indexUrl;
}
</script>
@endpush

@endsection
