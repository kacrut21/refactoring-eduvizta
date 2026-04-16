@php
    $moduleSegment = request()->segment(1) ?: 'c_list_mahasiswa_skripsi';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <a href="javascript:void(0);" class="btn btn-danger" onclick="modal_pdf_sk()"><icon class="icon-download-alt"></icon> Cetak SK Pembimbing Skripsi</a>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Akademik</h5></label>
                <select class="TahunID form-control" onchange="filter()" style="width: 100%">
                    @foreach ($dataTahun as $riw)
                        <option value="{{ $riw->ID }}" {{ $riw->ProsesBuka == 1 ? 'selected' : '' }}>{{ $riw->Nama }}{{ $riw->ProsesBuka == 1 ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Program</h5></label>
                <select class="ProgramID form-control" onchange="filter()" style="width: 100%">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach (get_all('program') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Program Studi</h5></label>
                <select class="ProdiID form-control" onchange="filter();" style="width: 100%">
                    <option value=""> -- Pilih Semua -- </option>
                    @foreach (get_all('programstudi') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Angkatan</h5></label>
                <select class="TahunMasuk form-control" onchange="filter()" name="TahunMasuk" style="width: 100%">
                    <option value="">-- Semua Tahun --</option>
                    @foreach ($angkatan as $thn)
                        <option value="{{ $thn->TahunMasuk }}">{{ $thn->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Status Pengajuan Proposal</h5></label>
                <select class="PengajuanProposal form-control" onchange="filter()" name="PengajuanProposal" style="width: 100%">
                    <option value="">-- Pilih Semua --</option>
                    <option value="1">Sudah</option>
                    <option value="0">Belum</option>
                </select>
            </div>

            <div class="form-group col-md-9">
                <label class="col-form-label mt-2"><h5 class="m-0">Pencarian</h5></label>
                <input type="text" class="form-control keyword" placeholder="{{ __('header_lang.keyword') }} ..">
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

<div class="modal" id="modal_pdf_sk" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                Cetak SK
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label class="col-form-label">Tanggal Surat</label>
                        <input type="date" class="Tanggals form-control" id="TanggalSK" value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label">Nomor Surat</label>
                        <input type="text" class="form-control" id="NomorSK" value="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-danger btn-sm" id="btn_cetak_sk" onclick="pdf_sk();">Cetak</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
function excel() {
    var link = buildFilterQuery();
    window.open("{{ url($moduleSegment . '/excel') }}?1" + link, '_blank');
}

function pdf() {
    var link = buildFilterQuery();
    window.open("{{ url($moduleSegment . '/pdf') }}?1" + link, '_blank');
}

function modal_pdf_sk()
{
    var ProdiID = $('.ProdiID').val();
    if (ProdiID) {
        $('#modal_pdf_sk').modal('show');
    } else {
        swal('Pemberitahuan', 'Silahkan Pilih Filter Prodi Terlebih Dahulu', 'info');
    }
}

function pdf_sk() {
    var link = buildFilterQuery() +
        '&TanggalSK=' + $('#TanggalSK').val() +
        '&NomorSK=' + encodeURIComponent($('#NomorSK').val());

    window.open("{{ url($moduleSegment . '/pdf_sk') }}?1" + link, '_blank');
}

function buildFilterQuery() {
    return '&TahunMasuk=' + $('.TahunMasuk').val() +
        '&TahunID=' + $('.TahunID').val() +
        '&ProgramID=' + $('.ProgramID').val() +
        '&ProdiID=' + $('.ProdiID').val() +
        '&PengajuanProposal=' + $('.PengajuanProposal').val() +
        '&keyword=' + encodeURIComponent($('.keyword').val());
}

function filter(url) {
    if (url == null) {
        url = "{{ url($moduleSegment . '/search') }}";
    }
    $.ajax({
        type: 'POST',
        url: url,
        beforeSend: function() {
            $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
        },
        data: {
            _token: '{{ csrf_token() }}',
            TahunMasuk: $('.TahunMasuk').val(),
            TahunID: $('.TahunID').val(),
            ProgramID: $('.ProgramID').val(),
            ProdiID: $('.ProdiID').val(),
            PengajuanProposal: $('.PengajuanProposal').val(),
            keyword: $('.keyword').val()
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });
    return false;
}

filter();

$('.keyword').keyup(fncDelay(function () {
    filter();
}, 500));
</script>
@endpush
@endsection
