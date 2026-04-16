@php
    $moduleSegment = request()->segment(1) ?: 'c_periode_sidang';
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
                    <a href="#hapus" class="btn btn-danger btn-phone-block" id="btnDelete" data-toggle="modal"><icon class="fa fa-trash"></icon> {{ __('header_lang.delete') }}</a>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Akademik</h5></label>
                <select class="TahunIDMulaiBerlaku form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach ($tahunOptions as $row)
                        <option value="{{ $row->ID }}" {{ $row->ProsesBuka == 1 ? 'selected' : '' }}>{{ $row->Nama }} {{ $row->ProsesBuka == 1 ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h5 class="m-0">Program Kuliah</h5></label>
                <select class="ProgramID form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach ($programOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h5 class="m-0">Program Studi</h5></label>
                <select class="ProdiID form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach ($prodiOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-12">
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
            keyword: $('.keyword').val(),
            TahunID: $('.TahunIDMulaiBerlaku').val(),
            ProgramID: $('.ProgramID').val(),
            ProdiID: $('.ProdiID').val()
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
