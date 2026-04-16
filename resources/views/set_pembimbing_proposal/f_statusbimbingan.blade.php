@php
    $moduleSegment = request()->segment(1) ?: 'set_pembimbing_proposal';
@endphp

@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <h3>{{ ($dsn->NIDN ?? '') . ' / ' . ($dsn->Nama ?? '') }}</h3>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
                <select class="ProdiID form-control" onchange="filter_mahasiswa()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach($prodiOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label"><h5 class="mb-0">Angkatan</h5></label>
                <select class="TahunMasuk form-control" onchange="filter_mahasiswa()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($angkatanOptions as $row)
                        <option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="content"></div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
function filter_mahasiswa(){
    $.ajax({
        url: "{{ url($moduleSegment . '/search_statusbimbingan') }}",
        type: 'POST',
        data: {
            pemid: '{{ $pemid }}',
            TahunID: '{{ $TahunID }}',
            ProdiID: $('.ProdiID').val(),
            TahunMasuk: $('.TahunMasuk').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function(data){
            $('#content').html(data);
        }
    });
}

filter_mahasiswa();
</script>
@endpush
@endsection
