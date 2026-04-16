@php
    $moduleSegment = request()->segment(1) ?: 'laporan_evaluasi_institusi_dosen';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label"><h5 class="mb-0">Tahun / Semester</h5></label>
                <select class="tahunSemester form-control">
                    @foreach ($dataTahun as $riw)
                        @php
                            $selected = ($riw->ProsesBuka == 1 ? 'selected' : '');
                            $label = ($riw->ProsesBuka == 1 ? '(Aktif)' : '');
                        @endphp
                        <option value="{{ $riw->ID }}" {{ $selected }}>{{ $riw->Nama }}{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">{{ __('header_lang.keyword_legend') }}</h5></label>
                <input type="text" class="form-control keyword" placeholder="{{ __('header_lang.keyword') }} .." />
            </div>
            <div class="form-group col-md-2 align-self-end">
                <button class="btn btn-bordered-success waves-effect waves-light btn-block" onclick="filter()"><i class="fa fa-search"></i> Cari Data</button>
            </div>
            <div class="form-group col-md-3 align-self-end">
                <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light btn-block" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                <div class="dropdown-menu">
                    <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}</a>
                    <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.excel') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten">
            <center><h3>-- Klik Tombol Cari Data Untuk Menampilkan Data --</h3></center>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">    
    function filter(url) {
        if(url == null)
            url = "{{ url($moduleSegment . '/search') }}";
        
        $.ajax({
            type: "POST",
            url: url,
            beforeSend: function(r) {
                $("#konten").html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
            },
            data: {
                _token: '{{ csrf_token() }}',
                tahunSemester: $(".tahunSemester").val(),
                keyword: $(".keyword").val(),
            },
            success: function(data) {
                $("#konten").html(data);
            }
        });
        return false;
    }
    filter();
    
    function pdf() {
        var tahunSemester = $(".tahunSemester").val();
        var keyword = $(".keyword").val();
        window.open('{{ url($moduleSegment . "/pdf") }}?tahun=' + tahunSemester + '&keyword=' + keyword, "_Blank");
    }

    function excel() {
        var tahunSemester = $(".tahunSemester").val();
        var keyword = $(".keyword").val();
        window.open('{{ url($moduleSegment . "/excel") }}?tahun=' + tahunSemester + '&keyword=' + keyword, "_Blank");
    }
</script>
@endpush
@endsection
