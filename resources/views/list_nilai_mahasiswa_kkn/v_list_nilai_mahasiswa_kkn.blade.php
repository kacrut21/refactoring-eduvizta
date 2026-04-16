@php
    $moduleSegment = request()->segment(1) ?: 'c_list_nilai_mahasiswa_kkn';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info font-size-15">
                    <strong>Informasi Pengguna :</strong>

                    <li>Data yang muncul adalah Pengajuan KKN Mahasiswa yang sudah disetujui.</li>
                    <li>Nilai yang muncul adalah Nilai yang diinput oleh Dosen Pembimbing KKN di portal lecturer.</li>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <a href="javascript:void(0);" class="btn btn-outline-success waves-effect waves-light" onclick="excel()"><icon class="mdi mdi-download"></icon> Cetak Excel</a>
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
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Periode KKN</h5></label>
                <select class="PeriodeKKNID form-control" onchange="filter()" disabled>
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                </select>
            </div>
            <div class="form-group col-md-9">
                <label class="col-form-label mt-2"><h5 class="m-0">{{ __('header_lang.keyword_legend') }}</h5></label>
                <input type="text" class="form-control keyword" placeholder="{{ __('header_lang.keyword') }} ..">
                <div class="clearfix"></div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <button class="btn btn-bordered-info waves-effect width-md waves-light" onclick="publish_ke_mahasiswa(1)" id="btn_publish_ke_mahasiswa" disabled>Publish Ke Mahasiswa</button>
                    <button class="btn btn-bordered-danger waves-effect width-md waves-light" onclick="publish_ke_mahasiswa(0)" id="btn_unpublish_ke_mahasiswa" disabled>Batalkan Publish Ke Mahasiswa</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var keywordDelay = null;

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
            TahunID: $('.TahunID').val(),
            ProgramID: $('.ProgramID').val(),
            ProdiID: $('.ProdiID').val(),
            TahunMasuk: $('.TahunMasuk').val(),
            PeriodeKKNID: $('.PeriodeKKNID').val(),
            keyword: $('.keyword').val()
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });
    return false;
}

$('.keyword').on('keyup', function() {
    clearTimeout(keywordDelay);
    keywordDelay = setTimeout(function() {
        filter();
    }, 500);
});

filterPeriode();
function filterPeriode() {
    $.ajax({
        type: 'POST',
        url: "{{ url($moduleSegment . '/getPeriode') }}",
        data: {
            _token: '{{ csrf_token() }}',
            TahunID: $('.TahunID').val()
        },
        success: function(data) {
            $('.PeriodeKKNID').removeAttr('disabled');
            $('.PeriodeKKNID').html(data);
            filter();
        }
    });
}

function excel() {
    var link = '&TahunID=' + $('.TahunID').val() +
        '&ProgramID=' + $('.ProgramID').val() +
        '&ProdiID=' + $('.ProdiID').val() +
        '&TahunMasuk=' + $('.TahunMasuk').val() +
        '&PeriodeKKNID=' + $('.PeriodeKKNID').val() +
        '&keyword=' + encodeURI($('.keyword').val());

    window.open("{{ url($moduleSegment . '/excel') }}?1" + link, '_blank');
}

function publish_ke_mahasiswa(status_publish)
{
    var selected = [];
    $('input:checkbox[name="checkID[]"]:checked').each(function() {
        selected.push($(this).val());
    });

    if (selected.length === 0) {
        swal('Pemberitahuan', 'Pilih data terlebih dahulu.', 'warning');
        return false;
    }

    var text;
    if (status_publish == 1) {
        text = 'Untuk Publish Ke Mahasiswa Nilai yang dipilih';
    } else if (status_publish == 0) {
        text = 'Untuk Membatalkan Publish Ke Mahasiswa Nilai yang dipilih';
    }

    swal({
        title: 'Apakah Anda Yakin ?',
        text: text,
        type: 'warning',
        showCloseButton: true,
        showCancelButton: true,
        focusConfirm: false
    }).then(function(isConfirm) {
        if (isConfirm) {
            $.ajax({
                type: 'POST',
                dataType: 'JSON',
                url: "{{ url($moduleSegment . '/publish_ke_mahasiswa') }}",
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: {
                    _token: '{{ csrf_token() }}',
                    selected: selected,
                    status_publish: status_publish,
                    akses: $('#akses').val()
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter();
                    } else {
                        swal('Pemberitahuan', data.message, 'error');
                        filter();
                    }
                },
                error: function() {
                    swal('Pemberitahuan', 'Maaf, data gagal diproses !.', 'error');
                    filter();
                }
            });
        }
    });
    return false;
}

function checkall(chkAll, checkid) {
    if (checkid != null) {
        if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}
</script>
@endpush

@endsection