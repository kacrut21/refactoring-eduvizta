@php
    $moduleSegment = request()->segment(1) ?: 'set_yudisium';
    $bobot = \Illuminate\Support\Facades\DB::table('bobot')->orderBy('Bobot','DESC')->groupBy('Nilai')->get();
@endphp

@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <strong>List Mahasiswa yang Muncul adalah mahasiswa yang sudah dipublish nilai sidangnya.</strong>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <a href="javascript:void(0);" class="btn btn-outline-success" onclick="excel()"><icon class="icon-download-alt"></icon> Cetak Excel Format 1</a>
                    <a href="javascript:void(0);" class="btn btn-outline-info" onclick="excel_format2()"><icon class="icon-download-alt"></icon> Cetak Excel Format 2</a>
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

            <div class="form-group col-md-2">
                <label class="col-form-label mt-2"><h5 class="m-0">Tanggal Yudisium</h5></label>
                <input type="date" class="form-control TanggalYudisium" style="width: 100%" onchange="filter();">
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Nilai Huruf</h5></label>
                <select class="NilaiHuruf form-control" onchange="filter()" style="width: 100%">
                    <option value="">-- Pilih Nilai Huruf --</option>
                    @foreach($bobot as $bbt)
                        <option value="{{ $bbt->Nilai }}">{{ $bbt->Nilai }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-2">
                <label class="col-form-label mt-2"><h5 class="m-0">Limit</h5></label>
                <select class="limit form-control" onchange="filter()" style="width: 100%">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="250">250</option>
                </select>
            </div>

            <div class="form-group col-md-5">
                <label class="col-form-label mt-2"><h5 class="m-0">Pencarian</h5></label>
                <input type="text" id="keyword" class="keyword form-control" onkeyup="filter()" style="width: 100%;">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <button class="btn btn-bordered-info waves-effect width-md waves-light" onclick="set_lulus_sidang(1)" id="btn_set_lulus_sidang">Set Lulus</button>&nbsp;
                    <button class="btn btn-bordered-danger waves-effect width-md waves-light" onclick="set_lulus_sidang(2)" id="btn_notset_lulus_sidang">Set Tidak Lulus</button>&nbsp;
                    <button class="btn btn-bordered-secondary waves-effect width-md waves-light" onclick="set_lulus_sidang(0)" id="btn_unset_lulus_sidang">Batalkan Status Lulus/Tidak Lulus</button>&nbsp;
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

<input type="hidden" id="offset" value="">

@push('scripts')
<script type="text/javascript">

    function excel() {
        var link = "&TahunMasuk="+$(".TahunMasuk").val()+"&TahunID="+$(".TahunID").val()+"&ProgramID="+$(".ProgramID").val()+"&ProdiID="+$(".ProdiID").val()+"&TanggalYudisium="+$(".TanggalYudisium").val()+"&NilaiHuruf="+$(".NilaiHuruf").val()+"&keyword="+encodeURI($(".keyword").val());
        window.open("{{ url($moduleSegment . '/excel') }}?1"+link,"_Blank");
    }

    function excel_format2() {
        var link = "&TahunMasuk="+$(".TahunMasuk").val()+"&TahunID="+$(".TahunID").val()+"&ProgramID="+$(".ProgramID").val()+"&ProdiID="+$(".ProdiID").val()+"&TanggalYudisium="+$(".TanggalYudisium").val()+"&NilaiHuruf="+$(".NilaiHuruf").val()+"&keyword="+encodeURI($(".keyword").val());
        window.open("{{ url($moduleSegment . '/excel_format2') }}?1"+link,"_Blank");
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
                TahunMasuk      : $(".TahunMasuk").val(),
                TahunID         : $(".TahunID").val(),
                ProgramID       : $(".ProgramID").val(),
                ProdiID         : $(".ProdiID").val(),
                TanggalYudisium : $(".TanggalYudisium").val(),
                NilaiHuruf      : $(".NilaiHuruf").val(),
                limit           : $(".limit").val(),
                keyword         : $(".keyword").val(),
                _token          : '{{ csrf_token() }}'
            },
            success: function(data) {
                $("#konten").html(data);
            }
        });
        return false;
    }

    filter();

    function set_lulus_sidang(status_lulus) {
        var selected = [];
        $('input:checkbox[name="checkID[]"]:checked').each(function() {
            selected.push($(this).val());
        });

        var text, title;
        if(status_lulus == 1){
            text = "Isi Terlebih Dahulu dibawah ini: <br>"+
            '<div style="display: block;" class="swal2-radio">'+
            '<label>Tanggal Yudisium &nbsp;&nbsp;</label>'+
            '<input type="date" data-gen_post="true" name="tanggal_yudisium" class="form-control" id="tanggal_yudisium" />' +
            '</div>';
            title = 'Set Mahasiswa Lulus';
        } else if(status_lulus == 2){
            text = "Untuk Set Mahasiswa Tidak Lulus yang dipilih";
            title = 'Apakah Anda Yakin';
        } else if(status_lulus == 0){
            text = "Untuk Membatalkan Status Kelulusan yang dipilih";
            title = 'Apakah Anda Yakin';
        }

        swal({
            title: title,
            html: text,
            type: "warning",
            showCloseButton: true,
            showCancelButton: true,
            focusConfirm: false,
            preConfirm: function(result) {
                return new Promise(function(resolve) {
                    if (result) {
                        resolve($('[data-gen_post="true"]').serializeArray());
                    } else {
                        reject('Harus Diisi!');
                    }
                });
            },
        }).then(function(result) {
            if(status_lulus == 1){
                var tanggal_yudisium = result[0].value;
                if(!tanggal_yudisium){
                    swal('Pemberitahuan','Isi Terlebih Dahulu Tanggal Yudisium');
                    return;
                }
            } else {
                var tanggal_yudisium = '';
            }
            $.ajax({
                type: "POST",
                dataType: 'JSON',
                url: "{{ url($moduleSegment . '/set_lulus') }}",
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: {
                    selected : selected,
                    status_lulus : status_lulus,
                    tanggal_yudisium : tanggal_yudisium,
                    _token : '{{ csrf_token() }}'
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter("{{ url($moduleSegment . '/search') }}/"+$('#offset').val());
                    } else {
                        swal('Pemberitahuan', data.message, 'error');
                        filter("{{ url($moduleSegment . '/search') }}/"+$('#offset').val());
                    }
                },
                error: function (data) {
                    swal('Pemberitahuan', 'Maaf, data gagal diproses !.', 'error');
                    filter("{{ url($moduleSegment . '/search') }}/"+$('#offset').val());
                }
            });
        });
        return false;
    }

    function checkall(chkAll,checkid) {
        if (checkid != null) {
            if (checkid.length == null) checkid.checked = chkAll.checked;
            else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
            $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
            $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
        }
    }
</script>
@endpush
@endsection
