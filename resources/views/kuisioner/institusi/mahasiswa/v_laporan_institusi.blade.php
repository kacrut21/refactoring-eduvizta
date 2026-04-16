@php
    $moduleSegment = request()->segment(1) ?: 'laporan_evaluasi_institusi_mahasiswa';
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                <div class="dropdown-menu">
                    <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}</a>
                    <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.excel') }}</a>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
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
                <label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
                <select class="ProdiID form-control">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach (DB::table('programstudi')->orderBy('Nama', 'ASC')->get() as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">Angkatan</h5></label>
                <select class="TahunMasuk form-control">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach (DB::table('mahasiswa')->select('TahunMasuk')->distinct()->orderBy('TahunMasuk', 'DESC')->get() as $row)
                        <option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-10">
                <label class="col-form-label"><h5 class="mb-0">{{ __('header_lang.keyword_legend') }}</h5></label>
                <input type="text" class="form-control keyword" placeholder="{{ __('header_lang.keyword') }} .." />
            </div>
            <div class="form-group col-md-2 align-self-end">
                <button class="btn btn-bordered-success waves-effect waves-light btn-block" onclick="filter()"><i class="fa fa-search"></i> Cari Data</button>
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
                ProdiID: $(".ProdiID").val(),
                TahunMasuk: $(".TahunMasuk").val(),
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
        var TahunMasuk = $(".TahunMasuk").val();
        var ProdiID = $(".ProdiID").val();
        window.open('{{ url($moduleSegment . "/pdf") }}?tahun=' + tahunSemester + '&keyword=' + keyword + '&ProdiID=' + ProdiID + '&TahunMasuk=' + TahunMasuk, "_Blank");
    }

    function excel() {
        var tahunSemester = $(".tahunSemester").val();
        var keyword = $(".keyword").val();
        var TahunMasuk = $(".TahunMasuk").val();
        var ProdiID = $(".ProdiID").val();
        window.open('{{ url($moduleSegment . "/excel") }}?tahun=' + tahunSemester + '&keyword=' + keyword + '&ProdiID=' + ProdiID + '&TahunMasuk=' + TahunMasuk, "_Blank");
    }
</script>
@endpush
@endsection
