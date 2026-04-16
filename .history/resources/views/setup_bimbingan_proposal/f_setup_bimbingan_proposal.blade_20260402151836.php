@php
    $row = $row ?? (object) [
        'ID' => $ProdiID ?? '',
        'Nama' => '',
        'NamaJenjang' => '',
        'JumlahPembimbing' => '',
        'MinBimbingan' => '',
    ];
    $saveMode = (int) ($save ?? 2);
    $rowId = (string) ($ProdiID ?? $row->ID ?? '');
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <form id="f_setup_bimbingan_proposal" data-save="{{ $saveMode }}" data-row-id="{{ $rowId }}" onsubmit="savedata(this); return false;" action="{{ url(request()->segment(1) . '/save/' . $saveMode) }}" enctype="multipart/form-data">
            @csrf
            <input class="form-control" type="hidden" name="ID" id="ID" value="{{ $rowId }}">
            <h3>Setup Bimbingan Proposal</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label">Program Studi</label>
                    <input type="text" class="form-control" value="{{ trim(($row->NamaJenjang ?? '') . ' ' . ($row->Nama ?? '')) }}" readonly>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="JumlahPembimbing">Jumlah Pembimbing *</label>
                    <input type="number" id="JumlahPembimbing" name="JumlahPembimbing" value="{{ $row->JumlahPembimbing ?? '' }}" required class="form-control num" min="0">
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="MinBimbingan">Minimal Bimbingan *</label>
                    <input type="number" id="MinBimbingan" name="MinBimbingan" value="{{ $row->MinBimbingan ?? '' }}" required class="form-control num" min="0">
                </div>
            </div>

            <button onclick="btnEdit(Number(document.getElementById('f_setup_bimbingan_proposal').dataset.save), 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ __('header_lang.edit') }} Data</button>
            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data</button>
            <button type="button" onclick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
var proposalSaveMode = Number(document.getElementById('f_setup_bimbingan_proposal').dataset.save || 0);
var proposalRowId = document.getElementById('f_setup_bimbingan_proposal').dataset.rowId || '';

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
        success: function (response) {
            if (!response.status) {
                alertfail();
                berhasil();
            } else {
                if (proposalSaveMode === 2) {
                    load_content('{{ request()->segment(1) }}/view/' + proposalRowId);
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
    $('input:file').attr('disabled', true);
    $('.num').attr('disabled', true);
    $('input:radio').attr('disabled', true);
    $('button:submit').attr('disabled', true);
    $('select').attr('disabled', true);
    $('textarea').attr('disabled', true);
    $('.btnSave').css('display', 'none');

    if (checkid === 1) {
        $('.num').removeAttr('disabled');
        $('button:submit').removeAttr('disabled');
        $('.btnEdit').fadeOut(0);
        $('.btnSave').fadeIn(0);
    }
}

btnEdit(proposalSaveMode);
</script>
@endpush
@endsection
