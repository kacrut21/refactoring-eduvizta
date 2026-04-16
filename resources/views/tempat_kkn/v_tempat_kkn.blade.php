@php
    $moduleSegment = request()->segment(1) ?: 'c_tempat_kkn';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    @if ($Create == 'YA')
                        <a href="{{ url($moduleSegment . '/add') }}" class="btn btn-primary waves-effect waves-light"><icon class="fa fa-plus"></icon> {{ __('header_lang.add') }} Data</a>
                    @endif
                    <div class="btn-group">
                        <button class="btn btn-info dropdown-toggle" data-toggle="dropdown">
                            <icon class="icon-download-alt"></icon> Cetak
                            <span class="mdi mdi-chevron-down"></span>
                        </button>
                        <div class="dropdown-menu">
                            <a href="javascript:void(0);" class="dropdown-item" onclick="pdf()"><icon class="icon-download-alt"></icon> {{ __('header_lang.pdf') }}</a>
                            <a href="javascript:void(0);" class="dropdown-item" onclick="excel()"><icon class="icon-download-alt"></icon> {{ __('header_lang.excel') }}</a>
                        </div>
                    </div>

                    <button type="button" class="btn btn-danger waves-effect waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><icon class="fa fa-trash"></icon> {{ __('header_lang.delete') }}</button>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Akademik</h5></label>
                <select class="TahunID form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach ($tahunOptions as $row)
                        <option value="{{ $row->ID }}" {{ $row->ProsesBuka == 1 ? 'selected' : '' }}>{{ $row->Nama }} {{ $row->ProsesBuka == 1 ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Status Publish</h5></label>
                <select class="StatusPublish form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    <option value="on">Sudah Publish</option>
                    <option value="off">Belum Publish</option>
                </select>
            </div>

            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="m-0">{{ __('header_lang.keyword_legend') }}</h5></label>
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

@push('scripts')
<script type="text/javascript">
function filter(url) {
    if (url == null) {
        url = "{{ url($moduleSegment . '/search') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: '{{ csrf_token() }}',
            keyword : $('.keyword').val(),
            TahunID : $('.TahunID').val(),
            StatusPublish : $('.StatusPublish').val()
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });
    return false;
}

$('.keyword').keyup(fncDelay(function () {
    filter();
}, 500));

function pdf(){
    window.open("{{ url($moduleSegment . '/pdf') }}?keyword=" + $('.keyword').val(), '_blank');
}

function excel(){
    window.open("{{ url($moduleSegment . '/excel') }}?keyword=" + $('.keyword').val(), '_blank');
}

function checkall(chkAll,checkid) {
    if (checkid != null)
    {
        if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
    }
}
filter();
</script>
@endpush

@endsection
