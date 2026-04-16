@extends('layouts.template1')
@section('content')

<div id="verifikasi-layak-wisuda-config"
    data-base-url="{{ url(request()->segment(1)) }}"
    data-search-url="{{ url(request()->segment(1) . '/search') }}"
    data-change-kurikulum-url="{{ url(request()->segment(1) . '/changeKurikulum') }}"
    data-change-tahun-masuk-url="{{ url(request()->segment(1) . '/changeTahunMasuk') }}"
    data-change-kelas-url="{{ url(request()->segment(1) . '/changeKelas') }}"
    data-wisuda-url="{{ url(request()->segment(1) . '/wisuda') }}"
    data-wisuda-all-url="{{ url(request()->segment(1) . '/wisuda_all') }}"
    data-token="{{ csrf_token() }}"></div>

<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label class="col-form-label">Tahun Semester</label>
                <select class="tahunID form-control" id="tahunID" onchange="filter(); changeKelas(); filter();">
                    <option value=""> -- Lihat Semua -- </option>
                    @foreach(get_all('tahun', 'TahunID', 'DESC') as $row)
                        <option value="{{ $row->ID }}" @selected($row->ProsesBuka == 1)>{{ $row->Nama }} {{ $row->ProsesBuka == 1 ? '(Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label">Program Kuliah</label>
                <select class="programID form-control" id="programID" onchange="changeKurikulum(); changeKelas(); filter();">
                    <option value=""> -- Lihat Semua -- </option>
                    @foreach(get_all('program') as $row)
                        <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label">Program Studi</label>
                <select class="prodiID form-control" id="prodiID" onchange="changeKurikulum(); changeKelas(); filter();">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach(get_all('programstudi') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label">Kurikulum</label>
                <select class="kurikulumID form-control" id="kurikulumID" onchange="filter()">
                    <option value=""> -- Lihat Semua -- </option>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label">Tahun Masuk</label>
                <select class="tahunMasuk form-control" id="tahunMasuk" onchange="filter()">
                    <option value=""> -- Lihat Semua -- </option>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label class="col-form-label">Status Pindahan</label>
                <select class="statusPindahan form-control" id="statusPindahan" onchange="filter()">
                    <option value=""> -- Lihat Semua -- </option>
                    <option value="B">Baru</option>
                    <option value="P">Pindahan</option>
                </select>
            </div>
            <div class="form-group col-md-12">
                <label class="col-form-label">Kata Kunci</label>
                <input type="text" id="keyword" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} .." />
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <input type="hidden" id="akses" class="span1" value="{{ $akses }}" />
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <button class="btn btn-bordered-info waves-effect waves-light" onclick="wisuda_all(1)" id="btn_wisuda_all">Set Layak Wisuda Semua</button>&nbsp;
                    <button class="btn btn-bordered-danger waves-effect waves-light" onclick="wisuda_all(0)" id="btn_unwisuda_all">Batalkan Semua</button>&nbsp;
                </div>
            </div>
        </div>
        <div id="konten"></div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var verifikasiLayakWisudaConfig = document.getElementById('verifikasi-layak-wisuda-config');

changeKurikulum();
changeTahunMasuk();
changeKelas();
filter();

function changeKurikulum()
{
    $.ajax({
        type: 'POST',
        url: verifikasiLayakWisudaConfig.dataset.changeKurikulumUrl,
        data: {
            _token: verifikasiLayakWisudaConfig.dataset.token,
            programID: $('#programID').val(),
            prodiID: $('#prodiID').val()
        },
        success: function(data) {
            $('#kurikulumID').html(data);
        }
    });
    return false;
}

function changeTahunMasuk()
{
    $.ajax({
        type: 'POST',
        url: verifikasiLayakWisudaConfig.dataset.changeTahunMasukUrl,
        data: {
            _token: verifikasiLayakWisudaConfig.dataset.token,
            programID: $('#programID').val(),
            prodiID: $('#prodiID').val()
        },
        success: function(data) {
            $('#tahunMasuk').html(data);
        }
    });
    return false;
}

function changeKelas()
{
    $.ajax({
        type: 'POST',
        url: verifikasiLayakWisudaConfig.dataset.changeKelasUrl,
        data: {
            _token: verifikasiLayakWisudaConfig.dataset.token,
            prodiID: $('#prodiID').val()
        },
        success: function(data) {
            $('#kelasID').html(data);
        }
    });
    return false;
}

function filter(url)
{
    if (url == null) {
        url = verifikasiLayakWisudaConfig.dataset.searchUrl;
    }

    $.ajax({
        type: 'POST',
        url: url,
        beforeSend: function() {
            $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
        },
        data: {
            _token: verifikasiLayakWisudaConfig.dataset.token,
            programID: $('#programID').val(),
            prodiID: $('#prodiID').val(),
            kurikulumID: $('#kurikulumID').val(),
            tahunMasuk: $('#tahunMasuk').val(),
            kelasID: $('#kelasID').val(),
            statusPindahan: $('#statusPindahan').val(),
            tahunID: $('#tahunID').val(),
            keyword: $('#keyword').val()
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });
    return false;
}

function wisuda(id, wisuda)
{
    var text;
    if (wisuda == 1) {
        text = 'Untuk Set Layak Wisuda yang dipilih';
    } else if (wisuda == 2) {
        text = 'Untuk Tidak Set Layak Wisuda  yang dipilih';
    } else if (wisuda == 0) {
        text = 'Untuk Membatalkan Layak Wisuda yang dipilih';
    }

    swal({
        title: 'Apakah Anda Yakin ?',
        text: text,
        type: 'warning',
        showCloseButton: true,
        showCancelButton: true,
        focusConfirm: false
    }).then(function(isConfirm) {
        if (isConfirm) {
            $.ajax({
                type: 'POST',
                dataType: 'JSON',
                url: verifikasiLayakWisudaConfig.dataset.wisudaUrl,
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: {
                    _token: verifikasiLayakWisudaConfig.dataset.token,
                    id: id,
                    wisuda: wisuda,
                    akses: $('#akses').val()
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter();
                    } else {
                        swal('Pemberitahuan', data.message, 'error');
                    }
                },
                error: function() {
                    swal('Pemberitahuan', 'Maaf, data gagal diproses !.', 'error');
                }
            });
        }
    });

    return false;
}

function wisuda_all(wisuda)
{
    var selected = [];
    $('input:checkbox[name="checkID[]"]:checked').each(function() {
        selected.push($(this).val());
    });

    var text;
    if (wisuda == 1) {
        text = 'Untuk Set Layak Wisuda yang dipilih';
    } else if (wisuda == 2) {
        text = 'Untuk Tidak Set Layak Wisuda  yang dipilih';
    } else if (wisuda == 0) {
        text = 'Untuk Membatalkan Layak Wisuda yang dipilih';
    }

    swal({
        title: 'Apakah Anda Yakin ?',
        text: text,
        type: 'warning',
        showCloseButton: true,
        showCancelButton: true,
        focusConfirm: false
    }).then(function(isConfirm) {
        if (isConfirm) {
            $.ajax({
                type: 'POST',
                dataType: 'JSON',
                url: verifikasiLayakWisudaConfig.dataset.wisudaAllUrl,
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: {
                    _token: verifikasiLayakWisudaConfig.dataset.token,
                    selected: selected,
                    wisuda: wisuda,
                    akses: $('#akses').val()
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter();
                    } else {
                        swal('Pemberitahuan', data.message, 'error');
                    }
                },
                error: function() {
                    swal('Pemberitahuan', 'Maaf, data gagal diproses !.', 'error');
                }
            });
        }
    });
    return false;
}

function checkall(chkAll,checkid) {
    if (checkid != null)
    {
        if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}
</script>
@endpush

@endsection
