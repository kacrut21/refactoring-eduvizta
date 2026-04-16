@php
    $moduleSegment = request()->segment(1) ?: 'c_list_pendaftaran_pkl';
@endphp

<p> {!! $total_row !!}</p>

<input type="hidden" id="offset" name="offset" class="offset" value="{{ $offset }}">
<form id="f_delete_mahasiswa" action="{{ url($moduleSegment . '/delete') }}">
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
                    <th class="text-center" width="13%">Nama Industri <br>Tempat PKL</th>
                    <th class="text-center" width="23%">Alamat Industri<br>Tempat PKL</th>
                    <th class="text-center" width="25%">Diajukan Oleh</th>
                    <th class="text-center" width="9%">Daftar Mahasiswa</th>
                    <th style="width:15%">Dokumen Proposal</th>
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
                        @php $hasNilaiPkl = $service->hasNilaiPkl($row->MhswIDKelompok ?? '', $row->PeriodePKLID ?? ''); @endphp
                        <tr class="mahasiswa_{{ $row->ID }}">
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
                            <td class="text-center">{{ $row->NamaIndustri }}</td>
                            <td><textarea class="form-control" disabled>{{ trim($row->AlamatIndustri) }}</textarea></td>
                            <td class="left">{!! $service->getUserDisplay($row->user_id) !!}</td>
                            <td class="text-center"><a href="javascript:void(0);" class="btn btn-info" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodePKLID }}" onclick="detailpkl(Number(this.dataset.userId), Number(this.dataset.periodeId))">List</a></td>
                            <td>
                                @if (!empty($row->ProposalPKL) && !empty($row->NIM))
                                    <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $row->NIM }}/document/pkl/{{ $row->ProposalPKL }}">{{ $row->ProposalPKL }}</a>
                                @endif
                            </td>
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
                                @if (!$hasNilaiPkl)
                                    <div class="btn-group dropleft">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                            Aksi <span class="mdi mdi-chevron-down"></span>
                                        </button>
                                        <div class="dropdown-menu" role="menu" style="top: 0%;">
                                            @if (empty($row->PembimbingPKL))
                                                @if ($row->Approve == 0)
                                                    <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodePKLID }}" onclick="ApprovalPKL(Number(this.dataset.userId), Number(this.dataset.periodeId), 1)"><i class="fa fa-thumbs-up"></i> &nbsp; Setujui PKL</a>
                                                    <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodePKLID }}" onclick="ApprovalPKL(Number(this.dataset.userId), Number(this.dataset.periodeId), 2)"><i class="fa fa-thumbs-down"></i> &nbsp; Tidak Setujui PKL</a>
                                                @else
                                                    <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodePKLID }}" onclick="ApprovalPKL(Number(this.dataset.userId), Number(this.dataset.periodeId), 0)"><i class="fa fa-minus"></i> &nbsp; Batalkan Persetujuan PKL</a>
                                                @endif
                                            @endif
                                            <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodePKLID }}" onclick="setPembimbingPKL(Number(this.dataset.userId), Number(this.dataset.periodeId))"><i class="fa fa-user"></i> &nbsp; Set Pembimbing PKL</a>
                                            <a href="javascript:void(0);" class="dropdown-item" data-user-id="{{ $row->user_id }}" data-periode-id="{{ $row->PeriodePKLID }}" onclick="uploadSuratIzinPengantarPKL(Number(this.dataset.userId), Number(this.dataset.periodeId))"><i class="fa fa-upload"></i> &nbsp; Upload Surat Pengantar PKL</a>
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

function detailpkl(user_id, PeriodePKLID) {
    $.ajax({
        url: "{{ url($moduleSegment . '/detailPklMhsw') }}",
        type: 'POST',
        data: {
            user_id: user_id,
            PeriodePKLID: PeriodePKLID,
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            $('#datadetailpkl').html(data);
            $('#detailpkl').modal('show');
        }
    });
}

function setPembimbingPKL(user_id, PeriodePKLID) {
    $.ajax({
        url: "{{ url($moduleSegment . '/pembimbingpkl') }}",
        type: 'POST',
        data: {
            user_id: user_id,
            PeriodePKLID: PeriodePKLID,
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            $('#datamodalpembimbingpkl').html(data);
            $('#modalpembimbingpkl').modal('show');
        }
    });
}

function uploadSuratIzinPengantarPKL(user_id, PeriodePKLID) {
    $.ajax({
        url: "{{ url($moduleSegment . '/uploadfilesurat') }}",
        type: 'POST',
        data: {
            user_id: user_id,
            PeriodePKLID: PeriodePKLID,
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            $('#datamodalsuratpkl').html(data);
            $('#modalsuratpkl').modal('show');
        }
    });
}

function ApprovalPKL(user_id, PeriodePKLID, approve) {
    var text;
    if (approve == 1) {
        text = 'Untuk Menyetujui Pengajuan PKL ';
    } else if (approve == 2) {
        text = 'Untuk Tidak Menyetujui Pengajuan PKL ';
    } else if (approve == 0) {
        text = 'Untuk Membatalkan Persetujuan Pengajuan PKL ';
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
                    PeriodePKLID: PeriodePKLID,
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

function sPemb(user_id, PeriodePKLID) {
    $.ajax({
        url: "{{ url($moduleSegment . '/save_pemb') }}",
        type: 'POST',
        data: {
            user_id: user_id,
            PeriodePKLID: PeriodePKLID,
            PembimbingPKL: $('#PembimbingPKL').val(),
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(data) {
            $('#modalpembimbingpkl').modal('hide');

            toastr.options = {
                closeButton: false,
                debug: false,
                newestOnTop: false,
                progressBar: false,
                positionClass: 'toast-top-left',
                preventDuplicates: false,
                onclick: null,
                showDuration: '300',
                hideDuration: '1000',
                timeOut: '5000',
                extendedTimeOut: '1000',
                showEasing: 'swing',
                hideEasing: 'linear',
                showMethod: 'fadeIn',
                hideMethod: 'fadeOut'
            };
            toastr[data.type]('', data.message);
            filter("{{ url($moduleSegment . '/search/' . $offset) }}");
        }
    });
}

function run_upload_file_surat(formz) {
    var formData = new FormData(formz);
    $.ajax({
        type: 'POST',
        url: $(formz).attr('action'),
        data: formData,
        dataType: 'json',
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            $('#modalsuratpkl').modal('hide');

            toastr.options = {
                closeButton: false,
                debug: false,
                newestOnTop: false,
                progressBar: false,
                positionClass: 'toast-top-left',
                preventDuplicates: false,
                onclick: null,
                showDuration: '300',
                hideDuration: '1000',
                timeOut: '5000',
                extendedTimeOut: '1000',
                showEasing: 'swing',
                hideEasing: 'linear',
                showMethod: 'fadeIn',
                hideMethod: 'fadeOut'
            };

            if (data.status == 'success') {
                toastr['success']('Data Berhasil Terupload');
            } else if (data.status == 'error') {
                toastr['info']('' + data.msg + '');
            }
            filter("{{ url($moduleSegment . '/search/' . $offset) }}");
        }
    });
}
</script>