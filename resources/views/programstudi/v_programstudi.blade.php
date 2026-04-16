@extends('layouts.template1')
@section('content')

<div id="programstudi-config"
    data-search-url="{{ url($basePath . '/search') }}"
    data-pdf-url="{{ url($basePath . '/pdf') }}"
    data-excel-url="{{ url($basePath . '/excel') }}"
    data-fakid="{{ $fakid ?? '' }}"
    data-add-url="{{ !empty($fakid) ? url($basePath . '/add/' . $fakid) : '' }}"
    data-back-url="{{ $backUrl }}"></div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    @if(($Create ?? '') === 'YA' && !empty($fakid))
                        <a href="{{ url($basePath . '/add/' . $fakid) }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('header_lang.add') }} Data</a>
                    @endif
                    <div class="btn-group">
                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                        <div class="dropdown-menu">
                            <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}</a>
                            <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.excel') }}</a>
                        </div>
                    </div>
                    <button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><i class="mdi mdi-delete"></i> {{ __('header_lang.delete') }}</button>
                    <a href="{{ $backUrl }}" class="btn btn-bordered-warning waves-effect width-md waves-light"><i class="fa fa-arrow-left"></i> {{ __('header_lang.back') }}</a>
                </div>
            </div>
        </div>
        <div class="form-row">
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
<script type="text/javascript">
var programStudiConfig = document.getElementById('programstudi-config');

function filter(url) {
    if (url == null) {
        url = programStudiConfig.dataset.searchUrl;
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: '{{ csrf_token() }}',
            keyword: $('.keyword').val(),
            fakid: programStudiConfig.dataset.fakid
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });

    return false;
}

function pdf(){
    window.open(programStudiConfig.dataset.pdfUrl + '?keyword=' + encodeURIComponent($('.keyword').val()) + '&fakid=' + encodeURIComponent(programStudiConfig.dataset.fakid), '_blank');
}

function excel(){
    window.open(programStudiConfig.dataset.excelUrl + '?keyword=' + encodeURIComponent($('.keyword').val()) + '&fakid=' + encodeURIComponent(programStudiConfig.dataset.fakid), '_blank');
}

function checkall(chkAll, checkid) {
    if (checkid != null) {
        if (checkid.length == null) {
            checkid.checked = chkAll.checked;
        } else {
            for (i = 0; i < checkid.length; i++) {
                checkid[i].checked = chkAll.checked;
            }
        }

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}

filter();
</script>
@endpush

@endsection
