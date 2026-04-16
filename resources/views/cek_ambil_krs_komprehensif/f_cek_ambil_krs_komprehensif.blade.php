@php
    $row = $row ?? (object) [
        'ID' => '',
        'ProdiID' => '',
        'ProgramID' => '',
        'SyaratMK' => '',
        'MinimalSKS' => '',
        'Except' => '[]',
        'AdaBiayaKhusus' => '',
    ];
    $isAdd = (string) $save === '1';
    $btn = $isAdd ? __('header_lang.add') : __('header_lang.edit');
    $saveMode = (int) $save;
    $rowId = (string) $row->ID;
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <form id="f_cek_ambil_krs_komprehensif" data-save="{{ $saveMode }}" data-row-id="{{ $rowId }}" onsubmit="savedata(this); return false;" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <h3>{{ $btn }} Setting Syarat KRS Komprehensif</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="ProgramID">Program Kuliah *</label>
                    <select id="ProgramID" required name="ProgramID" class="form-control">
                        <option value="">Pilih</option>
                        @foreach ($programOptions as $raw)
                            <option value="{{ $raw->ID }}" {{ $raw->ID == $row->ProgramID ? 'selected' : '' }}>{{ $raw->Nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="ProdiID">Program Studi *</label>
                    <select id="ProdiID" required name="ProdiID" class="form-control">
                        <option value="">Pilih</option>
                        @foreach ($prodiOptions as $raw)
                            <option value="{{ $raw->ID }}" {{ $raw->ID == $row->ProdiID ? 'selected' : '' }}>{{ get_field($raw->JenjangID, 'jenjang') }} || {{ $raw->Nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="SyaratMK">Syarat Sudah Melalui Tahap?</label>
                    <select id="SyaratMK" name="SyaratMK[]" class="form-control" multiple>
                        @php $expSyarat = array_filter(explode(',', (string) $row->SyaratMK)); @endphp
                        @foreach ($jenisMatakuliahOptions as $raw)
                            <option value="{{ $raw->ID }}" {{ in_array($raw->ID, $expSyarat) ? 'selected' : '' }}>{{ $raw->Nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="MinimalSKS">Minimal SKS Lulus *</label>
                    <div class="input-group">
                        <input type="number" required min="0" id="MinimalSKS" name="MinimalSKS" class="form-control num j1" value="{{ $row->MinimalSKS }}">
                        <div class="input-group-append">
                            <div class="input-group-text">SKS</div>
                        </div>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="MinimalSKS">Toleransi Nilai Huruf</label>
                    <div class="table-responsive" id="dataPilihan">
                        <table class="table table-bordered table-hovered">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>Nilai Huruf</th>
                                    <th style="width: 20%;">Jumlah MK</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bodyPilihan">
                                @php
                                    $arrEx = json_decode($row->Except, true) ?: [];
                                    $loopIndex = 0;
                                @endphp
                                @foreach ($arrEx as $k)
                                    <tr id="item_{{ $loopIndex }}">
                                        <td><input type="text" name="Huruf[]" class="form-control" value="{{ $k['Huruf'] ?? '' }}"></td>
                                        <td><input type="number" min="0" name="Maks[]" class="form-control num" value="{{ $k['Maks'] ?? 0 }}"></td>
                                        <td class="center"><button type="button" class="btn btn-bordered-danger waves-effect waves-light btn-block btn-pilihan" data-row-id="{{ $loopIndex }}" onclick="deleteRow(Number(this.dataset.rowId));"><i class="mdi mdi-delete"></i> Hapus</button></td>
                                    </tr>
                                    @php $loopIndex++; @endphp
                                @endforeach
                                <input type="hidden" id="totalPilihan" value="{{ $loopIndex }}">
                            </tbody>
                            <tfoot id="actionPilihan">
                                <tr>
                                    <td colspan="2">Tambah Toleransi Nilai Huruf Baru</td>
                                    <td class="center"><button type="button" class="btn btn-bordered-success waves-effect waves-light btn-block" onclick="addPilihan();"><i class="mdi mdi-plus"></i> Tambah</button></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="AdaBiayaKhusus">Ada Biaya Khusus? *</label>
                    <select id="AdaBiayaKhusus" name="AdaBiayaKhusus" class="form-control" required>
                        <option value=""> -- Pilih -- </option>
                        <option value="Ya" {{ $row->AdaBiayaKhusus === 'Ya' ? 'selected' : '' }}>Ya</option>
                        <option value="Tidak" {{ $row->AdaBiayaKhusus === 'Tidak' ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
            </div>
            <button onclick="btnEdit(Number(document.getElementById('f_cek_ambil_krs_komprehensif').dataset.save),1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data</button>
            <button type="button" onclick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
var formSaveMode = Number(document.getElementById('f_cek_ambil_krs_komprehensif').dataset.save || 0);
var currentRowId = document.getElementById('f_cek_ambil_krs_komprehensif').dataset.rowId || '';

autocomplete('SyaratMK', '', 'Pilih');

function addPilihan() {
    var nomor = parseInt($('#totalPilihan').val(), 10) || 0;
    var temp = '';
    temp += '<tr id="item_' + nomor + '">';
    temp += '<td><input type="text" name="Huruf[]" class="form-control"></td>';
    temp += '<td><input type="number" min="0" name="Maks[]" class="form-control number"></td>';
    temp += '<td class="center"><button type="button" class="btn btn-bordered-danger waves-effect waves-light btn-block btn-pilihan" onClick="deleteRow(' + nomor + ');"><i class="mdi mdi-delete"></i> Hapus</button></td>';
    temp += '</tr>';

    nomor++;
    $('#bodyPilihan').append(temp);
    $('#totalPilihan').val(nomor);
}

function deleteRow(id) {
    swal({
        title: 'Apakah anda yakin ?',
        text: 'Anda akan menghapus item toleransi nilai huruf.',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DD6B55',
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then(function () {
        $('#item_' + id).remove();
    });
}

function savedata(formz) {
    var formData = new FormData(formz);
    $.ajax({
        type: 'POST',
        url: $(formz).attr('action'),
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function () {
            silahkantunggu();
        },
        success: function (data) {
            if (data === 'gagal') {
                alertfail();
                berhasil();
            } else {
                if (formSaveMode === 1) {
                    window.location = "{{ url(request()->segment(1)) }}";
                }

                if (formSaveMode === 2) {
                    load_content('{{ request()->segment(1) }}/view/' + currentRowId);
                }

                berhasil();
                alertsuccess();
            }
        },
        error: function () {
            $('.btnSave').html("{{ __('header_lang.save') }} Data <icon class='icon-check icon-white-t'></icon>");
            $('.btnSave').removeAttr('disabled');
            alertfail('Kesalahan jaringan, cobalah beberapa saat lagi.');
        }
    });
}

function btnEdit(type, checkid) {
    $('input:text').attr('disabled', true);
    $('.num').attr('disabled', true);
    $('input:file').attr('disabled', true);
    $('input:radio').attr('disabled', true);
    $('button:submit').attr('disabled', true);
    $('select').attr('disabled', true);
    $('textarea').attr('disabled', true);
    $('.btnSave').css('display', 'none');

    if (checkid === 1) {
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

btnEdit(formSaveMode);
</script>
@endpush
@endsection
