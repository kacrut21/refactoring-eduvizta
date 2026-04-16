@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="col-md-12">
                <div class="button-list">
                    <a onclick="tampilkan()" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-printer"></i> Cetak Batch Ijazah</a>
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.ProgramID') }}</h5></label>
                <select class="ProgramID form-control" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($programList as $row)
                        <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.ProdiID') }}</h5></label>
                <select class="ProdiID form-control" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($prodiList as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ $row->Nama }} || {{ get_field($row->JenjangID, 'jenjang') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.TahunMasuk') }}</h5></label>
                <select class="TahunMasuk form-control" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($tahunList as $row)
                        <option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-12">
                <label class="col-form-label"><h5 class="mb-0">{{ __('header_lang.keyword_legend') }}</h5></label>
                <input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} .." />
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>
<div class="modal" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="mdl">Filter Data Cetak Batch Ijazah</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card">
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="col-form-label"><h5 class="m-0">Program Studi</h5></label>
                                <div class="controls">
                                    <select id="ProdiID2" class="form-control">
                                        @foreach($prodiList as $row)
                                            <option value="{{ $row->ID }}">{{ get_field($row->JenjangID, 'jenjang') }} | {{ $row->Nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="col-form-label"><h5 class="mb-0">Tahun Masuk</h5></label>
                                <select id="TahunMasuk2" class="form-control">
                                    @foreach($tahunList as $row)
                                        <option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="col-form-label" for="TanggalCetak2">Tanggal Cetak *</label>
                                <div class="controls">
                                    <input type="text" id="TanggalCetak2" name="TanggalCetak2" class="form-control" value="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="savet()">Cetak Data Ijazah</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
kalender('TanggalCetak2', null, 'Y-m-d');

function filter(url) {
    if (url == null) {
        url = "{{ url(request()->segment(1) . '/search') }}";
    }

    $.ajax({
        type: "POST",
        url: url,
        data: {
            _token: "{{ csrf_token() }}",
            ProgramID: $(".ProgramID").val(),
            ProdiID: $(".ProdiID").val(),
            TahunMasuk: $(".TahunMasuk").val(),
            keyword: $(".keyword").val()
        },
        success: function(data) {
            $("#konten").html(data);
        }
    });
    return false;
}

function tampilkan() {
    $('#modal').modal('show');
}

function savet() {
    var prodiID = $('#ProdiID2').val();
    var tahunMasuk = $('#TahunMasuk2').val();
    var tanggalCetak = $('#TanggalCetak2').val();
    var link = "{{ url(request()->segment(1) . '/cetak_ijazah_all') }}?ProdiID=" + encodeURIComponent(prodiID) + "&TahunMasuk=" + encodeURIComponent(tahunMasuk) + "&TanggalCetak=" + encodeURIComponent(tanggalCetak);
    window.open(link, '_blank');
}

filter();
</script>
@endpush
@endsection