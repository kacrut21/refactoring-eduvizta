@php
    $moduleSegment = request()->segment(1) ?: 'c_list_pendaftaran_kkn';
@endphp

<p> {!! $total_row !!}</p>

<form id="f_delete_mahasiswa" action="{{ url($moduleSegment . '/delete') }}">
    <input type="hidden" id="offset" name="offset" class="offset" value="{{ $offset }}">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered tablesorter">
            <thead class="bg-info text-white">
                <tr>
                    @if ($Delete == 'YA')
                        <th width="2%">
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_mahasiswa')); show_btnDelete();">
                                <label for="checkAll"></label>
                            </div>
                        </th>
                    @endif
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="13%">Nama Industri <br>Tempat KKN</th>
                    <th class="text-center" width="23%">Alamat Industri<br>Tempat KKN</th>
                    <th class="text-center" width="25%">Diajukan Oleh</th>
                    <th class="text-center" width="9%">Daftar Mahasiswa</th>
                    <th style="width:15%">Pembimbing KKN</th>
                    <th style="width:15%">Status Approval</th>
                    <th class="text-center" width="10%">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = $offset;
                    $i = 0;
                    $jumlah = count($query);
                @endphp
                @if ($jumlah > 0)
                    @foreach ($query as $row)
                        @php $hasNilaiKkn = $service->hasNilaiKkn($row->MhswIDKelompok ?? '', $row->PeriodeKKNID ?? ''); @endphp
                        <tr class="mahasiswa_{{ $row->ID }}" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodeKKNID }}">
                            @if ($Delete == 'YA')
                                @if ($row->Approve == 0)
                                    <td class="align-middle">
                                        <div class="checkbox checkbox-info">
                                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                            <label for="checkID{{ $i }}"></label>
                                        </div>
                                    </td>
                                    @php $i++; @endphp
                                @else
                                    <td>-</td>
                                @endif
                            @endif
                            <td class="text-center">{{ ++$no }}.</td>
                            <td class="text-center">{{ $row->NamaTempatKKN }}</td>
                            <td><textarea class="form-control" disabled>{{ trim($row->AlamatTempatKKN) }}</textarea></td>
                            <td class="left">{!! $service->getUserDisplay($row->user_id) !!}</td>
                            <td class="text-center"><a href="javascript:void(0);" class="btn btn-info" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodeKKNID }}" onclick="detailKKN(Number(this.dataset.userId), Number(this.dataset.periodeId))">List</a></td>
                            <td>{{ $service->getPembimbingDisplay($row->PembimbingKKN) }}</td>
                            <td>
                                @if ($row->Approve == 1)
                                    <label class="badge badge-success">Disetujui</label>
                                @elseif ($row->Approve == 2)
                                    <label class="badge badge-danger">Tidak Disetujui</label>
                                @else
                                    <label class="badge badge-secondary">Belum</label>
                                @endif
                            </td>
                            <td class="text-center" style="text-align:left">
                                @if (!$hasNilaiKkn)
                                    <div class="btn-group dropleft">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                            Aksi <span class="mdi mdi-chevron-down"></span>
                                        </button>
                                        <div class="dropdown-menu" role="menu" style="top: 0%;">
                                            @if ($row->Approve == 0)
                                                <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodeKKNID }}" onclick="ApprovalKKN(Number(this.dataset.userId), Number(this.dataset.periodeId), 1)"><i class="fa fa-thumbs-up"></i> &nbsp; Setujui KKN</a>
                                                <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodeKKNID }}" onclick="ApprovalKKN(Number(this.dataset.userId), Number(this.dataset.periodeId), 2)"><i class="fa fa-thumbs-down"></i> &nbsp; Tidak Setujui KKN</a>
                                            @else
                                                <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodeKKNID }}" onclick="ApprovalKKN(Number(this.dataset.userId), Number(this.dataset.periodeId), 0)"><i class="fa fa-minus"></i> &nbsp; Batalkan Persetujuan KKN</a>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="11" class="text-center"><strong>Maaf Data Tidak Ditemukan !</strong></td>
                    </tr>
                @endif
            </tbody>
        </table>
        <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="hapus">{{ __('header_lang.confirm_header') }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('header_lang.confirm_message') }}</p>
                        <p class="data_name"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger waves-effect">{{ __('header_lang.delete') }}</button>
                        <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

<script>
tablesorter();
$('#f_delete_mahasiswa').submit(function() {
    $.ajax({
        type: 'POST',
        url: $('#f_delete_mahasiswa').attr('action'),
        data: $('#f_delete_mahasiswa').serialize() + '&_token={{ csrf_token() }}',
        success: function(data) {
            $('#isi_load').html(data);
            $('#hapus').modal('hide');

            $('.alert-success').animate({ backgroundColor: '#dff0d8' }, 1000);
            $('.alert-success').animate({ backgroundColor: '#b6ef9e' }, 1000);
            $('.alert-success').animate({ backgroundColor: '#dff0d8' }, 1000);
            $('.alert-success').animate({ backgroundColor: '#b6ef9e' }, 1000);

            $('.alert-success').show();
            $('.alert-success-content').html("{{ __('header_lang.alert-success-delete') }}");
            window.setTimeout(function() {
                $('.alert-success').slideUp();
            }, 10000);
        },
        error: function() {
            $('.alert-error').animate({ backgroundColor: '#ec9b9b' }, 1000);
            $('.alert-error').animate({ backgroundColor: '#df3d3d' }, 1000);
            $('.alert-error').animate({ backgroundColor: '#ec9b9b' }, 1000);
            $('.alert-error').animate({ backgroundColor: '#df3d3d' }, 1000);

            $('.alert-error').show();
            $('.alert-error-content').html("{{ __('header_lang.alert-error-delete') }}");
            window.setTimeout(function() {
                $('.alert-error').slideUp('slow');
            }, 6000);
        }
    });
    return false;
});

function show_btnDelete() {
    i = 0;
    hasil = false;
    while (document.getElementsByName('checkID[]').length > i) {
        var checkname = document.getElementById('checkID' + i).checked;

        if (checkname == true) {
            hasil = true;
        }
        i++;
    }
    if (hasil == true) {
        $('#btnDelete').removeAttr('disabled');
        $('#btnDelete').removeAttr('href');
        $('#btnDelete').removeAttr('title');
        $('#btnDelete').attr('href', '#hapus');
    } else {
        $('#btnDelete').attr('disabled', 'disabled');
        $('#btnDelete').attr('href', '#');
        $('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
    }
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function() {
    if (this.checked == true) {
        $(this).parents('tr').addClass('table-danger');
    } else {
        $(this).parents('tr').removeClass('table-danger');
    }
});
$('#btnDelete').click(function() {
    $.ajax({
        url: "{{ url('welcome/test') }}?table={{ $moduleSegment }}&field=Nama",
        type: 'POST',
        data: $("input:checkbox[name='checkID[]']:checked").serialize() + '&_token={{ csrf_token() }}',
        success: function(data) {
            $('.data_name').html(data);
        }
    });
});
function detailKKN(user_id, PeriodeKKNID) {
    $.ajax({
        url: "{{ url($moduleSegment . '/detailKknMhsw') }}",
        type: 'POST',
        data: {
            user_id: user_id,
            PeriodeKKNID: PeriodeKKNID,
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            $('#datadetailkkn').html(data);
            $('#detailkkn').modal('show');
        }
    });
}

function ApprovalKKN(user_id, PeriodeKKNID, approve) {
    var text;
    if (approve == 1) {
        text = 'Untuk Menyetujui Pengajuan KKN ';
    } else if (approve == 2) {
        text = 'Untuk Tidak Menyetujui Pengajuan KKN ';
    } else if (approve == 0) {
        text = 'Untuk Membatalkan Persetujuan Pengajuan KKN ';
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
                url: "{{ url($moduleSegment . '/approve') }}",
                beforeSend: function() {
                    $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                },
                data: {
                    user_id: user_id,
                    PeriodeKKNID: PeriodeKKNID,
                    approve: approve,
                    akses: '',
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    if (data.status == 1) {
                        alertsuccess(data.message);
                        filter("{{ url($moduleSegment . '/search/' . $offset) }}");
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
</script>
