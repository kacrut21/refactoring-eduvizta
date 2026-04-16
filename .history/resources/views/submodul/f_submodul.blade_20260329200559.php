@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'ModulID' => '',
        'Nama' => '',
        'Script' => '',
        'Urut' => '',
        'Author' => '',
        'Keyword' => '',
    ];
    $judul = 'Tambah Data Sub Modul';
    $btn = 'Tambah';
} else {
    $judul = 'Detail Data Sub Modul';
    $btn = 'Ubah';
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="submodul-config" data-save="{{ $save }}" data-index-url="{{ url(request()->segment(1)) }}"></div>
        <form id="f_submodul" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="col-md-12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ $judul }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="ModulID">Modul *</label>
                    <div class="controls">
                        <select name="ModulID" required id="ModulID" class="form-control">
                            <option value="">-- Pilih Modul --</option>
                            @foreach($modulOptions as $option)
                                <option value="{{ $option->ID }}" @selected(($row->ModulID ?? '') == $option->ID)>{{ $option->NamaMasterModul }} - {{ $option->NamaModulGrup }} - {{ $option->NamaModul }}</option>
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

            <button onClick="btnEdit(submodulConfig.dataset.save, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
            <button type="submit" id="save_submodul" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan Data</button>
            <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">Kembali</button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var submodulConfig = document.getElementById('submodul-config');

$(document).ready(function() {
    btnEdit(submodulConfig.dataset.save);

    $('#f_submodul').validate({
        rules: {
            ModulID: { required: true },
            Nama: { required: true },
            Script: { required: true },
            Urut: { required: true },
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
                    window.location.href = submodulConfig.dataset.indexUrl;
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
        $('#save_submodul').hide();
        $('.btnEdit').show();
    } else if (checkid == 1) {
        $("input[type='number'], input[type='text'], input[type='file'], input[type='radio'], select, textarea").prop('disabled', false);
        $('.btnEdit').hide();
        $('#save_submodul').show();
    }
}

function back() {
    window.location.href = submodulConfig.dataset.indexUrl;
}
</script>
@endpush

@endsection
