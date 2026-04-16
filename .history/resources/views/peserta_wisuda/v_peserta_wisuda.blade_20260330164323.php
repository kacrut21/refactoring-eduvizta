@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <a href="javascript:void(0);" onclick="$('#cetak_dh').modal('show');" class="btn btn-bordered-danger waves-effect waves-light mt-0"><i class="mdi mdi-print"></i> Cetak Daftar Hadir Wisuda</a>
                    <button type="button" onclick="$('#modal_archieve').modal('show');" class="btn btn-outline-success waves-effect waves-light mt-0"><i class="mdi mdi-print"></i> Download Archieve</button>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">Periode Wisuda</h5></label>
                <select class="PeriodeWisuda form-control" name="PeriodeWisuda" onchange="filter()">
                    @if(count($wisudaList) > 0)
                        @foreach($wisudaList as $row)
                            <option value="{{ $row->ID }}">{{ $row->NamaPeriode }}</option>
                        @endforeach
                    @else
                        <option value="">Tidak Ada Periode Wisuda</option>
                    @endif
                </select>
            </div>
            <div class="form-group col-md-8">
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

<div id="cetak_dh" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cetak_dh" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="cetak_dh">Cetak Daftar Hadir Wisuda</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NIP">Periode Wisuda</label>
                        <div class="controls">
                            <select class="PeriodeID2 form-control" name="PeriodeID2">
                                @if(count($wisudaList) > 0)
                                    @foreach($wisudaList as $row)
                                        <option value="{{ $row->ID }}">{{ $row->NamaPeriode }}</option>
                                    @endforeach
                                @else
                                    <option value="">Tidak Ada Periode Wisuda</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NIP">Program Studi</label>
                        <div class="controls">
                            <select class="ProdiID2 form-control" name="ProdiID2">
                                <option value="">-- Pilih Semua --</option>
                                @if(count($prodi) > 0)
                                    @foreach($prodi as $rew)
                                        <option value="{{ $rew->ID }}">{{ get_field($rew->JenjangID, 'jenjang') }} || {{ $rew->Nama }}</option>
                                    @endforeach
                                @else
                                    <option>Maaf Data Tidak Ditemukan</option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="cetakDaftarHadir" class="btn btn-primary waves-effect">Cetak</button>
                <button type="button" class="btn btn-danger waves-effect waves-light" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div id="modal_archieve" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal_archieve" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal_archieve_title">Download Archieve Peserta Wisuda</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NIP">Periode Wisuda</label>
                        <div class="controls">
                            <select class="PeriodeID3 form-control" name="PeriodeID3">
                                @if(count($wisudaList) > 0)
                                    @foreach($wisudaList as $row)
                                        <option value="{{ $row->ID }}">{{ $row->NamaPeriode }}</option>
                                    @endforeach
                                @else
                                    <option value="">Tidak Ada Periode Wisuda</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NIP">Program Studi</label>
                        <div class="controls">
                            <select class="ProdiID3 form-control" name="ProdiID3">
                                <option value="">-- Pilih Semua --</option>
                                @if(count($prodi) > 0)
                                    @foreach($prodi as $rew)
                                        <option value="{{ $rew->ID }}">{{ get_field($rew->JenjangID, 'jenjang') }} || {{ $rew->Nama }}</option>
                                    @endforeach
                                @else
                                    <option>Maaf Data Tidak Ditemukan</option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="downloaddatazip" class="btn btn-primary waves-effect">Download</button>
                <button type="button" class="btn btn-danger waves-effect waves-light" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="offset" value="0" />

@push('scripts')
<script type="text/javascript">
filter();

$('#cetakBuku').click(function() {
    window.open("{{ url(request()->segment(1) . '/cetakBuku') }}?prodi=" + $('.ProdiID').val() + '&periode=' + $('.PeriodeID').val(), '_blank');
});

$('#cetakDaftarHadir').click(function() {
    window.open("{{ url(request()->segment(1) . '/cetakDaftarHadir') }}?prodi=" + $('.ProdiID2').val() + '&periode=' + $('.PeriodeID2').val(), '_blank');
});

$('#downloaddatazip').click(function() {
    window.open("{{ url(request()->segment(1) . '/downloaddatazip') }}?prodi=" + $('.ProdiID3').val() + '&periode=' + $('.PeriodeID3').val(), '_blank');
});

function filter(url) {
    if (url == null) {
        url = "{{ url(request()->segment(1) . '/search') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: "{{ csrf_token() }}",
            PeriodeWisuda: $('.PeriodeWisuda').val(),
            keyword: $('.keyword').val(),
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

function checkall(chkAll, checkid) {
    if (checkid != null) {
        if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
    }
}

function bayar_all(bayar)
{
    var selected = [];
    $('input:checkbox[name="checkID[]"]:checked').each(function() {
        selected.push($(this).val());
    });

    var text;
    if (bayar == 1) {
        text = 'Untuk Set Sudah Bayar yang dipilih';
    } else if (bayar == 2) {
        text = 'Untuk Set Tidak Bayar  yang dipilih';
    } else if (bayar == 0) {
        text = 'Untuk Membatalkan Bayar yang dipilih';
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
                url: "{{ url(request()->segment(1) . '/bayar_all') }}",
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: {
                    _token: "{{ csrf_token() }}",
                    selected: selected,
                    bayar: bayar,
                    akses: $('#akses').val()
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter("{{ url(request()->segment(1) . '/search') }}/" + $('#offset').val());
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

function editwisuda(MhswID)
{
    swal({
        title: 'Apakah Anda Yakin ?',
        text: 'Untuk Mengedit Data Pendaftaran Wisuda Mahasiswa ini .',
        type: 'warning',
        showCloseButton: true,
        showCancelButton: true,
        focusConfirm: false
    }).then(function(isConfirm) {
        $('#detailDaftar').modal('hide');
        if (isConfirm) {
            $.ajax({
                type: 'POST',
                dataType: 'JSON',
                url: "{{ url(request()->segment(1) . '/editdaftar') }}",
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: $('#f_mahasiswa').serializeArray(),
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter("{{ url(request()->segment(1) . '/search') }}/" + $('#offset').val());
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

function bayar(id, bayar)
{
    var text;
    if (bayar == 1) {
        text = 'Untuk Set Sudah Bayar yang dipilih';
    } else if (bayar == 2) {
        text = 'Untuk Set Tidak Bayar  yang dipilih';
    } else if (bayar == 0) {
        text = 'Untuk Membatalkan Bayar yang dipilih';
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
                url: "{{ url(request()->segment(1) . '/bayar') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    bayar: bayar
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter("{{ url(request()->segment(1) . '/search') }}/" + $('#offset').val());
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
}
</script>
@endpush

@endsection