@php
    $moduleSegment = request()->segment(1) ?: 'c_upload_template_pkl';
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
            keyword: $('.keyword').val()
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
