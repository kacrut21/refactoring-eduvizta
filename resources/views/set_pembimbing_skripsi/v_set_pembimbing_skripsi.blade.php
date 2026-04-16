@php
    $moduleSegment = request()->segment(1) ?: 'set_pembimbing_skripsi';
@endphp
@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Homebase Dosen</h5></label>
                <select class="ProdiID form-control" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach($prodiOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Semester</h5></label>
                <select class="TahunID form-control" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($tahunOptions as $row)
                        <option value="{{ $row->ID }}" {{ $row->ProsesBuka == '1' ? 'selected' : '' }}>{{ $row->TahunID }} || {{ $row->Nama }}{{ $row->ProsesBuka == '1' ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label"><h5 class="mb-0">{{ __('header_lang.keyword_legend') }}</h5></label>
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
            TahunID: $('.TahunID').val(),
            ProdiID: $('.ProdiID').val(),
            keyword: $('.keyword').val(),
            _token: '{{ csrf_token() }}'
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

function checkall(chkAll, checkid) {
    if (checkid != null) {
        if (checkid.length == null) {
            checkid.checked = chkAll.checked;
        } else {
            for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;
        }
        
        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}
</script>
@endpush
@endsection
