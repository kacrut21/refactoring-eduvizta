@php
    $moduleSegment = request()->segment(1) ?: 'c_list_pendaftaran_pkl';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info font-size-15">
                <strong>Informasi Pengguna :</strong>

                <li>Data yang muncul adalah Nama Perusahaan/Industri yang sudah diajukan mahasiswa untuk Pendaftaran PKL Di portal student.</li>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <a href="javascript:void(0);" class="btn btn-outline-success waves-effect waves-light" onclick="excel()"><icon class="mdi mdi-download"></icon> Cetak Excel</a>
                    <button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><i class="mdi mdi-delete"></i> {{ __('header_lang.delete') }}</button>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Semester</h5></label>
                <select class="TahunID form-control" onchange="filterPeriode()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($tahunOptions as $row)
                        <option value="{{ $row->ID }}" {{ $row->ProsesBuka == '1' ? 'selected' : '' }}>{{ $row->TahunID }} || {{ $row->Nama }}{{ $row->ProsesBuka == '1' ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">{{ __('mahasiswa.ProgramID') }}</h5></label>
                <select class="ProgramID form-control" onchange="filter();filterPeriode();">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($programOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">{{ __('mahasiswa.ProdiID') }}</h5></label>
                <select class="ProdiID form-control" onchange="filter();filterPeriode();">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach($prodiOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">{{ __('mahasiswa.TahunMasuk') }}</h5></label>
                <select class="TahunMasuk form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach($angkatan as $angkatanRow)
                        <option value="{{ $angkatanRow->TahunMasuk }}">{{ $angkatanRow->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="m-0">Periode PKL</h5></label>
                <select class="PeriodePKLID form-control" onchange="filter()" disabled>
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="m-0">{{ __('header_lang.keyword_legend') }}</h5></label>
                <input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} .." />
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
    <div id="konten"></div>
    </div>
</div>

<div class="modal" id="detailpkl">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Data Mahasiswa</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="datadetailpkl"></div>
            <div class="modal-footer">
                <a href="javascript:void(0);" class="btn btn-danger" data-dismiss="modal"><icon class="mdi mdi-close"></icon> {{ __('header_lang.close') }}</a>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modalpembimbingpkl">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Data Pembimbing PKL</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="datamodalpembimbingpkl"></div>
            <div class="modal-footer">
                <a href="javascript:void(0);" class="btn btn-danger" data-dismiss="modal"><icon class="mdi mdi-close"></icon> {{ __('header_lang.close') }}</a>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modalsuratpkl">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Upload Dokumen Surat Izin / Pengantar PKL</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="datamodalsuratpkl"></div>
            <div class="modal-footer">
                <a href="javascript:void(0);" class="btn btn-danger" data-dismiss="modal"><icon class="mdi mdi-close"></icon> {{ __('header_lang.close') }}</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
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
            TahunID : $('.TahunID').val(),
            ProgramID : $('.ProgramID').val(),
            ProdiID : $('.ProdiID').val(),
            TahunMasuk : $('.TahunMasuk').val(),
            PeriodePKLID : $('.PeriodePKLID').val(),
            keyword : $('.keyword').val()
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });
    return false;
}
filterPeriode();
function filterPeriode(){
    $.ajax({
        type : 'POST',
        url : "{{ url($moduleSegment . '/getPeriode') }}",
        data : {
            _token: '{{ csrf_token() }}',
            TahunID : $('.TahunID').val()
        },
        success : function(data){
            $('.PeriodePKLID').removeAttr('disabled');
            $('.PeriodePKLID').html(data);
            filter();
        }
    });
}

function excel() {
    var link = '&TahunID=' + $('.TahunID').val() +
                '&ProgramID=' + $('.ProgramID').val() +
                '&ProdiID=' + $('.ProdiID').val() +
                '&TahunMasuk=' + $('.TahunMasuk').val() +
                '&PeriodePKLID=' + $('.PeriodePKLID').val() +
                '&keyword=' + encodeURI($('.keyword').val());

    window.open("{{ url($moduleSegment . '/excel') }}?1" + link, '_blank');
}

function checkall(chkAll,checkid) {
    if (checkid != null)
    {
        if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}
</script>
@endpush

@endsection