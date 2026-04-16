@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    @if ($Create == 'YA')
                        <a href="{{ url(request()->segment(1) . '/add') }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('header_lang.add') }} Data</a>
                    @endif
                    <div class="btn-group">
                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                        <div class="dropdown-menu">
                            <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}</a>
                            <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.excel') }}</a>
                        </div>
                    </div>
                    <button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><i class="mdi mdi-delete"></i> {{ __('header_lang.delete') }}</button>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h4 class="m-0">Program Kuliah</h4></label>
                <select class="ProgramID form-control" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach ($programOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h4 class="m-0">Program Studi</h4></label>
                <select class="ProdiID form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach ($prodiOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-12">
                <label class="col-form-label mt-2"><h4 class="m-0">{{ __('header_lang.keyword_legend') }}</h4></label>
                <input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} ..">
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
<script>
function filter(url) {
    var targetUrl = url || "{{ url(request()->segment(1) . '/search') }}";

    $.ajax({
        type: 'POST',
        url: targetUrl,
        data: {
            _token: '{{ csrf_token() }}',
            keyword: $('.keyword').val(),
            ProgramID: $('.ProgramID').val(),
            ProdiID: $('.ProdiID').val()
        },
        success: function (data) {
            $('#konten').html(data);
        }
    });

    return false;
}

function pdf() {
    var link = 'ProgramID=' + encodeURIComponent($('.ProgramID').val())
        + '&ProdiID=' + encodeURIComponent($('.ProdiID').val())
        + '&keyword=' + encodeURIComponent($('.keyword').val());
    window.open("{{ url(request()->segment(1) . '/pdf') }}?" + link, '_blank');
}

function excel() {
    var link = 'ProgramID=' + encodeURIComponent($('.ProgramID').val())
        + '&ProdiID=' + encodeURIComponent($('.ProdiID').val())
        + '&keyword=' + encodeURIComponent($('.keyword').val());
    window.open("{{ url(request()->segment(1) . '/excel') }}?" + link, '_blank');
}

function checkall(chkAll, form) {
    var checkboxes = form ? form.querySelectorAll("input[name='checkID[]']") : [];
    checkboxes.forEach(function (item) {
        item.checked = chkAll.checked;
    });

    $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
    $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
}

filter();
</script>
@endpush
@endsection
