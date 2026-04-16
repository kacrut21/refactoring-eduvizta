@php
    $moduleSegment = request()->segment(1) ?: 'set_pembimbing_skripsi';
@endphp

@extends('layouts.template1')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h3>Tahun Akademik {{ get_field($TahunID ?? '', 'tahun') }}</h3>
        </div>
    </div>
    <div class="col-md-6">
        <form id="f_pembimbing1" enctype="multipart/form-data">
            <div class="card">
                <div class="card-header">Mahasiswa Mengambil KRS TA/Skripsi/Tesis Yang Belum Memiliki Pembimbing</div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label class="col-form-label"><h5 class="mb-0 mt-0">{{ __('mahasiswa.ProgramID') }} & {{ __('mahasiswa.ProdiID') }}</h5></label>
                            <div class="row">
                                <div class="col-md-6">
                                    <select id="ProgramID" class="form-control">
                                        <option value=""> -- {{ __('header_lang.select') }} {{ __('mahasiswa.ProgramID') }} -- </option>
                                        @foreach($programOptions as $row)
                                            <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select id="ProdiID" class="form-control">
                                        @foreach($prodiOptions as $row)
                                            <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="col-form-label"><h5 class="mb-0 mt-0">Angkatan</h5></label>
                            <div class="row">
                                <div class="col-md-3">
                                    <select class="TahunMasuk form-control" id="TahunMasuk">
                                        <option value=""> -- {{ __('header_lang.select') }} {{ __('mahasiswa.ProgramID') }} -- </option>
                                        @foreach($angkatanOptions as $row)
                                            <option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="keyword" id="keyword" class="form-control" placeholder="{{ __('header_lang.keyword') }}">
                                </div>
                                <div class="col-md-3">
                                    <button onclick="filter_mahasiswa();" class="btn btn-bordered-danger waves-effect waves-light btn-block" type="button"><i class="fa fa-search"></i> Cari</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mahasiswa"></div>
                </div>
            </div>
        </form>
    </div>
    <div class="col-md-2">
        <div class="card">
            <div class="card-body">
                <button type="button" id="move_tambah" onclick="$('#f_pembimbing1').submit()" class="btn btn-bordered-success waves-effect waves-light btn-block btnEdit"> Move >> </button>
                <button type="button" id="move_delete" onclick="$('#f_pembimbing2').submit()" class="btn btn-bordered-primary waves-effect waves-light btn-block btnSave"> << Move </button>
                <button type="button" onclick="back()" class="btn btn-bordered-danger waves-effect waves-light btn-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <form id="f_pembimbing2" enctype="multipart/form-data">
            <div class="card">
                <div class="card-header">Mahasiswa TA/Skripsi/Tesis Yang sudah Memiliki Pembimbing</div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label class="col-form-label"><h5 class="mb-0 mt-0">Pilih Pembimbing TA/Skripsi/Tesis</h5></label>
                            <select id="pa" class="form-control">
                                @foreach($dosenOptions as $row)
                                    <option value="{{ $row->ID }}" {{ (string) $PembimbingIDactive === (string) $row->ID ? 'selected' : '' }}>{{ $row->Nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="col-form-label"><h5 class="mb-0 mt-0">Mahasiswa Yang Dibimbing</h5></label>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" name="keyword" id="keyword2" class="form-control" placeholder="{{ __('header_lang.keyword') }}">
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-bordered-danger waves-effect waves-light" type="button" onclick="filter_mahasiswa2()"><i class="fa fa-search"></i> Cari</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mahasiswa2"></div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
const saveMode = Number('{{ $save }}');

$(document).ready(function() {
    $('#f_pembimbing1').submit(function() {
        $.ajax({
            type: 'POST',
            url: "{{ url($moduleSegment . '/save') }}/" + $('#pa').val() + '/{{ $TahunID }}',
            data: $("input:checkbox[name='checkID1[]']:checked").serialize() + '&_token={{ csrf_token() }}',
            beforeSend: function() {
                $('#move_tambah').html("<i class='fa fa-spin fa-spinner'></i> Loading...");
                $('#move_tambah').prop('disabled', true);
            },
            success: function() {
                if (saveMode == 1) {
                    window.location.href = "{{ url($moduleSegment . '/add_student') }}/" + $('#pa').val() + '/{{ $TahunID }}';
                }
                alertsuccess("{{ __('header_lang.alert-success') }}");
            },
            error: function() {
                alertfail("{{ __('header_lang.alert-error') }}");
            }
        });
        return false;
    });

    $('#f_pembimbing2').submit(function() {
        $.ajax({
            type: 'POST',
            url: "{{ url($moduleSegment . '/delete') }}/" + $('#pa').val() + '/{{ $TahunID }}',
            data: $("input:checkbox[name='checkID2[]']:checked").serialize() + '&_token={{ csrf_token() }}',
            beforeSend: function() {
                $('#move_delete').html("<i class='fa fa-spin fa-spinner'></i> Loading...");
                $('#move_delete').prop('disabled', true);
            },
            success: function() {
                if (saveMode == 1) {
                    window.location.href = "{{ url($moduleSegment . '/add_student') }}/" + $('#pa').val() + '/{{ $TahunID }}';
                }
                alertsuccess("{{ __('header_lang.alert-success') }}");
            },
            error: function() {
                alertfail("{{ __('header_lang.alert-error') }}");
            }
        });
        return false;
    });
});

function checkall1(chkAll) {
    const checkid = $("input:checkbox[name='checkID1[]']");
    if (checkid != null) {
        if (checkid.length == null) {
            checkid.checked = chkAll.checked;
        } else {
            for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;
        }
        $("input:checkbox[name='checkID1[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID1[]']:checked").parents('tr').addClass('table-danger');
    }
}

function checkall2(chkAll) {
    const checkid = $("input:checkbox[name='checkID2[]']");
    if (checkid != null) {
        if (checkid.length == null) {
            checkid.checked = chkAll.checked;
        } else {
            for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;
        }
        $("input:checkbox[name='checkID2[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID2[]']:checked").parents('tr').addClass('table-danger');
    }
}

function filter_mahasiswa(url) {
    if (url == null) {
        url = "{{ url($moduleSegment . '/paging') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            ProgramID: $('#ProgramID').val(),
            ProdiID: $('#ProdiID').val(),
            TahunMasuk: $('#TahunMasuk').val(),
            keyword: $('#keyword').val(),
            TahunID: '{{ $TahunID }}',
            _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            $('.mahasiswa').html("<i class='fa fa-spin fa-spinner'></i> Memuat data...");
        },
        success: function(data) {
            $('.mahasiswa').html(data);
        }
    });
    return false;
}

function filter_mahasiswa2(url) {
    if (url == null) {
        url = "{{ url($moduleSegment . '/paging2') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            keyword: $('#keyword2').val(),
            PembimbingID: $('#pa').val(),
            TahunID: '{{ $TahunID }}',
            _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            $('.mahasiswa2').html("<i class='fa fa-spin fa-spinner'></i> Memuat data...");
        },
        success: function(data) {
            $('.mahasiswa2').html(data);
        }
    });
    return false;
}

filter_mahasiswa("{{ url($moduleSegment . '/paging/0') }}");
filter_mahasiswa2("{{ url($moduleSegment . '/paging2/0') }}");
</script>
@endpush
@endsection
