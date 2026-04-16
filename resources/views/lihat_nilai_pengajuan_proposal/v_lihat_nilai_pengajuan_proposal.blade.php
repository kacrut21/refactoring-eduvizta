@php
    $moduleSegment = request()->segment(1) ?: 'lihat_nilai_pengajuan_proposal';
@endphp

@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h4 class="m-0">Tahun Semester</h4></label>
                <select class="tahunID form-control" id="tahunID" onchange="filter();">
                    <option value=""> -- Lihat Semua -- </option>
                @foreach(get_all('tahun', 'TahunID', 'DESC') as $row)
                    @php
                        $select = ($row->ProsesBuka == 1) ? 'selected' : '';
                        $label  = ($row->ProsesBuka == 1) ? '(Aktif)' : '';
                    @endphp
                    <option value="{{ $row->ID }}" {{ $select }}>{{ $row->Nama }} {{ $label }}</option>
                @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h4 class="m-0">Program Kuliah</h4></label>
                <select class="programID form-control" id="programID" onchange="changeKurikulum(); filter();">
                    <option value=""> -- Lihat Semua -- </option>
                @foreach(get_all('program') as $row)
                    <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h4 class="m-0">Program Studi</h4></label>
                <select class="prodiID form-control" id="prodiID" onchange="changeKurikulum(); filter();">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach(get_all('programstudi') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID,'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h4 class="m-0">Kurikulum</h4></label>
                <select class="kurikulumID form-control" id="kurikulumID" onchange="filter()">
                    <option value=""> -- Lihat Semua -- </option>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h4 class="m-0">Tahun Masuk</h4></label>
                <select class="tahunMasuk form-control" id="tahunMasuk" onchange="filter()">
                    <option value=""> -- Lihat Semua -- </option>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label mt-2"><h4 class="m-0">Status Pindahan</h4></label>
                <select class="statusPindahan form-control" id="statusPindahan" onchange="filter()">
                    <option value=""> -- Lihat Semua -- </option>
                    @foreach(\Illuminate\Support\Facades\DB::table('jenis_pendaftaran')->where('Aktif','Ya')->get() as $jp)
                        <option value="{{ $jp->Kode }}"> {{ $jp->Nama }} </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-12">
                <label class="col-form-label mt-2"><h4 class="m-0">Kata Kunci</h4></label>
                <input type="text" class="form-control keyword" id="keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} ..">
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
    changeKurikulum();
    changeTahunMasuk();
    filter();

    function changeKurikulum() {
        $.ajax({
            type: "POST",
            url: "{{ url($moduleSegment . '/changeKurikulum') }}",
            data: {
                programID : $("#programID").val(),
                prodiID   : $("#prodiID").val(),
                _token    : '{{ csrf_token() }}'
            },
            success: function(data) {
                $("#kurikulumID").html(data);
            }
        });
        return false;
    }

    function changeTahunMasuk() {
        $.ajax({
            type: "POST",
            url: "{{ url($moduleSegment . '/changeTahunMasuk') }}",
            data: {
                programID : $("#programID").val(),
                prodiID   : $("#prodiID").val(),
                _token    : '{{ csrf_token() }}'
            },
            success: function(data) {
                $("#tahunMasuk").html(data);
            }
        });
        return false;
    }

    function changeKelas() {
        $.ajax({
            type: "POST",
            url: "{{ url($moduleSegment . '/changeKelas') }}",
            data: {
                prodiID : $("#prodiID").val(),
                _token  : '{{ csrf_token() }}'
            },
            success: function(data) {
                $("#kelasID").html(data);
            }
        });
        return false;
    }

    function filter(url) {
        if(url == null)
            url = "{{ url($moduleSegment . '/search') }}";

        $.ajax({
            type: "POST",
            url: url,
            beforeSend: function() {
                $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
            },
            data: {
                programID      : $("#programID").val(),
                prodiID        : $("#prodiID").val(),
                kurikulumID    : $("#kurikulumID").val(),
                tahunMasuk     : $("#tahunMasuk").val(),
                statusPindahan : $("#statusPindahan").val(),
                tahunID        : $("#tahunID").val(),
                keyword        : $("#keyword").val(),
                _token         : '{{ csrf_token() }}'
            },
            success: function(data) {
                $("#konten").html(data);
            }
        });
        return false;
    }
</script>
@endpush
@endsection
