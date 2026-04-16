@php
    $moduleSegment = request()->segment(1) ?: 'c_set_pembimbing_pkl';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Homebase Dosen</h5></label>
                <select class="ProdiID form-control" onchange="filter();filterPeriode();">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach($prodiOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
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
                <label class="col-form-label mt-2"><h5 class="m-0">Periode PKL</h5></label>
                <select class="PeriodePKLID form-control" onchange="filter()" disabled>
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                </select>
            </div>
            <div class="form-group col-md-3">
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
filterPeriode();
function filterPeriode(){
    $.ajax({
        type: 'POST',
        url: "{{ url($moduleSegment . '/getPeriode') }}",
        data: {
            TahunID: $('.TahunID').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function(data){
            $('.PeriodePKLID').removeAttr('disabled');
            $('.PeriodePKLID').html(data);
            filter();
        }
    });
}

function filter(url) {
    if (url == null) {
        url = "{{ url($moduleSegment . '/search') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            TahunID: $('.TahunID').val(),
            PeriodePKLID: $('.PeriodePKLID').val(),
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

$('.keyword').keyup(fncDelay(function () {
    filter();
}, 500));
</script>
@endpush
@endsection