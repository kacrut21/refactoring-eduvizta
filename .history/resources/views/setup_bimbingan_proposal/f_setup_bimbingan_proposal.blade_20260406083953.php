@php
    $moduleSegment = request()->segment(1) ?: 'setup_bimbingan_proposal';
    $row = $row ?? (object) [
        'ID' => $ProdiID ?? '',
        'Nama' => '',
        'NamaJenjang' => '',
        'JumlahPembimbing' => '',
        'MinBimbingan' => '',
    ];
    $saveMode = (int) ($save ?? 2);
    $rowId = (string) ($ProdiID ?? $row->ID ?? '');
    $btn = $rowId !== '' ? __('header_lang.edit') : __('header_lang.add');
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <form id="f_setup" data-save="{{ $saveMode }}" data-row-id="{{ $rowId }}" data-index-url="{{ url($moduleSegment) }}" onsubmit="savedata(this); return false;" action="{{ url($moduleSegment . '/save/' . $saveMode) }}" enctype="multipart/form-data">
            @csrf
            <input class="form-control" type="hidden" name="ID" id="ID" value="{{ $rowId }}">
            <h3>Setup Bimbingan Proposal</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">{{ __('programstudi.Nama') }} *</label>
                    <div class="controls">
                        <input type="text" id="Nama" class="form-control" value="{{ ($row->NamaJenjang ?? '') . ' | ' . ($row->Nama ?? '') }}" readonly>
                        <input type="hidden" name="ID" value="{{ $rowId }}">
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="JumlahPembimbing">Jumlah Pembimbing</label>
                    <div class="controls">
                        <div class="input-group">
                            <input type="number" min="1" id="JumlahPembimbing" name="JumlahPembimbing" class="form-control" value="{{ $row->JumlahPembimbing ?: 0 }}">
                            <div class="input-group-append">
                                <span class="input-group-text">Orang</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="MinBimbingan">Minimal Bimbingan</label>
                    <div class="controls">
                        <div class="input-group">
                            <input type="number" min="1" id="MinBimbingan" name="MinBimbingan" class="form-control" value="{{ $row->MinBimbingan ?: 0 }}">
                            <div class="input-group-append">
                                <span class="input-group-text">Bimbingan Per Dosen Pembimbing</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button onclick="btnEdit(Number(document.getElementById('f_setup').dataset.save), 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onclick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
var setupBimbinganProposalForm = document.getElementById('f_setup');
var proposalSaveMode = Number(setupBimbinganProposalForm.dataset.save || 0);
var proposalRowId = setupBimbinganProposalForm.dataset.rowId || '';
var proposalIndexUrl = setupBimbinganProposalForm.dataset.indexUrl || '';

function savedata(formz) {
    var formData = new FormData(formz);
    $.ajax({
        type: 'POST',
        url: $(formz).attr('action'),
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        dataType: 'JSON',
        beforeSend: function () {
            silahkantunggu();
        },
        success: function (response) {
            if (!response.status) {
                alertfail();
            } else {
                window.location = proposalIndexUrl;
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
    $('#JumlahPembimbing').attr('disabled', true);
    $('#MinBimbingan').attr('disabled', true);
    $('input:file').attr('disabled', true);
    $('input:radio').attr('disabled', true);
    $('button:submit').attr('disabled', true);
    $('select').attr('disabled', true);
    $('textarea').attr('disabled', true);
    $('.btnSave').css('display', 'none');

    if (checkid === 1) {
        $('input:text').removeAttr('disabled');
        $('#JumlahPembimbing').removeAttr('disabled');
        $('#MinBimbingan').removeAttr('disabled');
        $('input:file').removeAttr('disabled');
        $('input:radio').removeAttr('disabled');
        $('select').removeAttr('disabled');
        $('textarea').removeAttr('disabled');
        $('button:submit').removeAttr('disabled');
        $('.btnEdit').fadeOut(0);
        $('.btnSave').fadeIn(0);
    }
}

btnEdit(proposalSaveMode);
</script>
@endpush
@endsection
