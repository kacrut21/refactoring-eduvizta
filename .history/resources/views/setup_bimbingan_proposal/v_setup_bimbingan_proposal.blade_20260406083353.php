@php
    $moduleSegment = request()->segment(1) ?: 'setup_bimbingan_proposal';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="mb-0">Fakultas</h5></label>
                <select class="FakultasID form-control" onchange="filter()">
                    <option value="">-- Lihat Semua --</option>
                    @foreach ($fakultasOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="mb-0">{{ __('header_lang.keyword_legend') }}</h5></label>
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
autocompletebyclass('FakultasID', '', '-- Lihat Semua --');

function filter(url) {
    if (url == null) {
        url = "{{ url($moduleSegment . '/search') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: '{{ csrf_token() }}',
            FakultasID: $('.FakultasID').val(),
            keyword: $('.keyword').val()
        },
        success: function (data) {
            $('#konten').html(data);
        }
    });

    return false;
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

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
    }
}

filter();
</script>
@endpush
@endsection
