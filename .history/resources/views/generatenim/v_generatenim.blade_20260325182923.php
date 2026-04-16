@extends('layouts.template1')

@section('content')
@php
    $trans = static function ($key, $default = '') {
        $value = __('mahasiswa.' . $key);
        return $value === 'mahasiswa.' . $key ? $default : $value;
    };

    $baseUrl = rtrim(url('/'), '/') . '/';
@endphp

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <div class="btn-group">
                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                        <div class="dropdown-menu">
                            <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ $trans('pdf', 'PDF') }}</a>
                            <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ $trans('excel', 'Excel') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label"><h5 class="mb-0">{{ $trans('ProgramID', 'Program') }}</h5></label>
                <select class="ProgramID form-control" onchange="filter()">
                    <option value=""> -- {{ $trans('view_all', 'Lihat Semua') }} -- </option>
                    @foreach(get_all('program') as $row)
                        <option value="{{ $row->ID ?? '' }}">{{ $row->ID ?? '' }} || {{ $row->Nama ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h5 class="mb-0">{{ $trans('ProdiID', 'Prodi') }}</h5></label>
                <select class="ProdiID form-control" onchange="filter(); changekelas();">
                    <option value="">-- {{ $trans('view_all', 'Lihat Semua') }} --</option>
                    @foreach(get_all('programstudi') as $row)
                        <option value="{{ $row->ID ?? '' }}">{{ $row->ProdiID ?? '' }} || {{ get_field($row->JenjangID ?? '', 'jenjang') }} || {{ $row->Nama ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h5 class="mb-0">{{ $trans('TahunMasuk', 'Tahun Masuk') }}</h5></label>
                <select class="TahunMasuk form-control" onchange="filter()">
                    <option value=""> -- {{ $trans('view_all', 'Lihat Semua') }} -- </option>
                    @foreach(($tahunList ?? []) as $row)
                        <option value="{{ $row->TahunMasuk ?? '' }}">{{ $row->TahunMasuk ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h5 class="mb-0">Jenis Mahasiswa</h5></label>
                <select class="jenis_mhsw form-control" onchange="filter()">
                    <option value=""> -- {{ $trans('view_all', 'Lihat Semua') }} -- </option>
                    @foreach(($jenisMhswList ?? []) as $row)
                        <option value="{{ $row->jenis_mhsw ?? '' }}">{{ ucwords($row->jenis_mhsw ?? '') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">Urutkan dengan</h5></label>
                <div class="row">
                    <div class="col-md-6">
                        <select name="orderby" class="form-control orderby" id="orderby" onchange="filter()">
                            <option value="mahasiswa.Nama">Nama</option>
                            <option value="mahasiswa.noujian_pmb">No Ujian</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select name="descasc" class="form-control descasc" id="descasc form-control" onchange="filter()">
                            <option value="ASC">A-Z</option>
                            <option value="DESC">Z-A</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group col-md-8">
                <label class="col-form-label"><h5 class="mb-0">{{ $trans('keyword_legend', 'Kata Kunci') }}</h5></label>
                <input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ $trans('keyword', 'Kata Kunci') }} .." />
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

<input type="hidden" id="offset" value="0">
@endsection

@push('scripts')
<script type="text/javascript">
function checkall(chkAll,checkid) {
    if (checkid != null)
    {
        if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}

function filter(url) {
    if(url == null)
    url = "{{ encrypt_url('c_generatenim/search') }}";

    $.ajax({
        type: "POST",
        url: url,
        beforeSend: function() {
            $('#konten').html('<center><i class = "fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
        },
        data: {
            programID: $(".ProgramID").val(),
            prodiID: $(".ProdiID").val(),
            tahunMasuk: $(".TahunMasuk").val(),
            jenis_mhsw: $(".jenis_mhsw").val(),
            keyword: $(".keyword").val(),
            orderby: $(".orderby").val(),
            descasc: $(".descasc").val(),
            _token: "{{ csrf_token() }}"
        },
        success: function(data) {
            $("#konten").html(data);
        }
    });
    return false;
}
filter();

function pdf(){
    var programID = $(".ProgramID").val();
    var prodiID = $(".ProdiID").val();
    var tahunMasuk = $(".TahunMasuk").val();
    var jenis_mhsw = $(".jenis_mhsw").val();
    var keyword = $(".keyword").val();

    var link = 'programID=' + programID
                + '&prodiID=' + prodiID
                + '&tahunMasuk=' + tahunMasuk
                + '&jenis_mhsw=' + jenis_mhsw
                + '&keyword=' + keyword;

    window.open('{{ url('c_generatenim/pdf') }}?' + link, "_Blank");
}

function excel()
{
    var programID = $(".ProgramID").val();
    var prodiID = $(".ProdiID").val();
    var tahunMasuk = $(".TahunMasuk").val();
    var jenis_mhsw = $(".jenis_mhsw").val();
    var keyword = $(".keyword").val();

    var link = 'programID=' + programID
                + '&prodiID=' + prodiID
                + '&tahunMasuk=' + tahunMasuk
                + '&jenis_mhsw=' + jenis_mhsw
                + '&keyword=' + keyword;

    window.open('{{ url('c_generatenim/excel') }}?' + link, "_Blank");
}
</script>
@endpush
