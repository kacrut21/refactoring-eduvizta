@php
    $moduleSegment = request()->segment(1) ?: 'list_pengajuan_sidang';
@endphp

@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <strong>List Mahasiswa yang Muncul adalah mahasiswa yang sudah mengajukan sidang di portal student.</strong>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Akademik</h5></label>
                <select class="TahunID form-control" onchange="filter()" style="width: 100%">
                    @foreach ($dataTahun as $riw)
                        @php
                            $selected = ($riw->ProsesBuka == 1) ? 'selected' : '';
                            $label = ($riw->ProsesBuka == 1) ? '(Aktif)' : '';
                        @endphp
                        <option value="{{ $riw->ID }}" {{ $selected }}>{{ $riw->Nama }} {{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Program</h5></label>
                <select class="ProgramID form-control" onchange="filter()" style="width: 100%">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach(get_all('program') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID ?? '' }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Program Studi</h5></label>
                <select class="ProdiID form-control" onchange="filter();" style="width: 100%">
                    <option value=""> -- Pilih Semua -- </option>
                    @foreach(get_all('programstudi') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID,'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Angkatan</h5></label>
                <select class="TahunMasuk form-control" onchange="filter()" name="TahunMasuk" style="width: 100%">
                    <option value="">-- Semua Tahun --</option>
                    @foreach($angkatan as $thn)
                        <option value="{{ $thn->TahunMasuk }}">{{ $thn->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-12">
                <label class="col-form-label mt-2"><h5 class="m-0">Pencarian</h5></label>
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

    function excel() {
        var TahunMasuk  = $(".TahunMasuk").val();
        var TahunID     = $(".TahunID").val();
        var ProgramID   = $(".ProgramID").val();
        var ProdiID     = $(".ProdiID").val();
        var keyword     = $(".keyword").val();

        var link = "&TahunMasuk="+TahunMasuk+
                    "&TahunID="+TahunID+
                    "&ProgramID="+ProgramID+
                    "&ProdiID="+ProdiID+
                    "&keyword="+encodeURI(keyword);

        window.open("{{ url($moduleSegment . '/excel') }}?1"+link,"_Blank");
    }

    function pdf() {
        var TahunMasuk  = $(".TahunMasuk").val();
        var TahunID     = $(".TahunID").val();
        var ProgramID   = $(".ProgramID").val();
        var ProdiID     = $(".ProdiID").val();
        var keyword     = $(".keyword").val();

        var link = "&TahunMasuk="+TahunMasuk+
                    "&TahunID="+TahunID+
                    "&ProgramID="+ProgramID+
                    "&ProdiID="+ProdiID+
                    "&keyword="+encodeURI(keyword);

        window.open("{{ url($moduleSegment . '/pdf') }}?1"+link,"_Blank");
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
                TahunMasuk  : $(".TahunMasuk").val(),
                TahunID     : $(".TahunID").val(),
                ProgramID   : $(".ProgramID").val(),
                ProdiID     : $(".ProdiID").val(),
                keyword     : $(".keyword").val(),
                _token      : '{{ csrf_token() }}'
            },
            success: function(data) {
                $("#konten").html(data);
            }
        });
        return false;
    }

    filter();

    $('.keyword').keyup(fncDelay(function (e) {
        filter();
    }, 500));

</script>
@endpush
@endsection
