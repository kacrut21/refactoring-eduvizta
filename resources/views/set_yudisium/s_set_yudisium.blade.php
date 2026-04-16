@php
    $moduleSegment = request()->segment(1) ?: 'set_yudisium';
@endphp

<p>{!! $total_row !!}</p>
<div class="row">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    @if($Update == 'YA')
                    <th width="2%">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.getElementsByName('checkID[]')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                    @endif
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="10%">NPM</th>
                    <th class="text-center" width="15%">Nama</th>
                    <th class="text-center" width="10%">Program</th>
                    <th class="text-center" width="10%">Program Studi</th>
                    <th class="text-center" width="10%">Nilai Akhir</th>
                    <th class="text-center" width="10%">Nilai Huruf</th>
                    <th class="text-center" width="10%">Tanggal Yudisium</th>
                    <th class="text-center" width="10%">Status Lulus</th>
                    <th class="text-center" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; $i = 0; @endphp
                @if(count($query) > 0)
                    @foreach ($query as $key => $row)
                        <tr class="set_yudisium_{{ $row->SkripsiID }}">
                            @if($Update == 'YA')
                                <td>
                                    <div class="checkbox checkbox-info">
                                        <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->SkripsiID }}">
                                        <label for="checkID{{ $i }}"></label>
                                    </div>
                                </td>
                                @php $i++; @endphp
                            @endif
                            <td>{{ ++$no }}</td>
                            <td>{{ $row->NPM }}</td>
                            <td>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>
                            <td>{{ $row->NamaProdi }}</td>
                            <td style="width: 15%;">{{ $row->NilaiAkhir }}</td>
                            <td style="width: 15%;">{{ $row->NilaiHuruf }}</td>
                            <td style="width: 15%;">{{ tgl($row->TanggalYudisium,'02') }}</td>
                            <td style="width: 15%;">
                                @if($row->LulusSidang == 1)
                                    <label class="badge badge-success">Lulus</label>
                                @elseif($row->LulusSidang == 2)
                                    <label class="badge badge-danger">Tidak Lulus</label>
                                @else
                                    <label class="badge badge-secondary">Belum Diset</label>
                                @endif
                            </td>
                            <td>
                                @if($row->LulusSidang == 1)
                                    <div class="btn-group dropleft">
                                        <button class="btn btn-info dropdown-toggle" data-toggle="dropdown">
                                            <span class="mdi mdi-chevron-left"></span> Action &nbsp;
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="javascript:void(0);" onclick="cetak_skl({{ $row->SkripsiID }})"><i class="fa fa-print"></i> Surat Keterangan Lulus</a>
                                        </div>
                                    </div>

                                    <div class="modal" id="modalcetak_{{ $row->SkripsiID }}" role="dialog">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    Cetak SKL
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-row">
                                                        <div class="form-group col-md-12">
                                                            <label class="col-form-label">Tanggal Surat</label>
                                                            <input type="date" class="Tanggals form-control" id="TanggalSurat_{{ $row->SkripsiID }}" value="{{ $row->TanggalYudisium }}">
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label class="col-form-label">Nomor Surat</label>
                                                            <input type="text" class="form-control" id="NoSurat_{{ $row->SkripsiID }}" value="{{ $row->NoSKYudisium }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                                                    <button type="button" class="btn btn-primary btn-sm" onclick="run_simpan({{ $row->SkripsiID }});">Simpan</button>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="run_cetak({{ $row->SkripsiID }});">Cetak</button>
                                                </div>
                                            </div>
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
                        <td colspan="11" style="text-align: center;"><h5>======== Tidak Ada Data Sesuai Filter ==========</h5></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="row-fluid">
    <div class="span2"></div>
    <div class="span10">{!! $link !!}</div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<script type="text/javascript">
$('#offset').val({{ $offset }});

function show_btnDelete(){
    i=0; hasil = false;
    while(document.getElementsByName('checkID[]').length > i) {
        var checkname = document.getElementById('checkID'+i).checked;
        if(checkname == true) { hasil = true; }
        i++;
    }
    if(hasil == true) {
        $('#btn_set_lulus_sidang').removeAttr('disabled');
        $('#btn_notset_lulus_sidang').removeAttr('disabled');
        $('#btn_unset_lulus_sidang').removeAttr('disabled');
    } else {
        $('#btn_set_lulus_sidang').attr('disabled','disabled');
        $('#btn_notset_lulus_sidang').attr('disabled','disabled');
        $('#btn_unset_lulus_sidang').attr('disabled','disabled');
    }
}
show_btnDelete();

function cetak_skl(id) {
    $('#modalcetak_'+id).modal('show');
}

function run_cetak(id) {
    var NoSurat = $('#NoSurat_'+id).val();
    var TanggalSurat = $('#TanggalSurat_'+id).val();
    window.open("{{ url($moduleSegment . '/cetak_skl') }}?ID="+id+"&NoSurat="+NoSurat+"&TanggalSurat="+TanggalSurat,"_blank");
}

function run_simpan(id) {
    var NoSurat = $('#NoSurat_'+id).val();
    var TanggalSurat = $('#TanggalSurat_'+id).val();

    $.ajax({
        type: "POST",
        url: "{{ url($moduleSegment . '/simpan_skl') }}",
        data: {
            ID          : id,
            NoSurat     : NoSurat,
            TanggalSurat: TanggalSurat,
            _token      : '{{ csrf_token() }}'
        },
        success: function(data) {
            swal('Info','Data Berhasil Diupdate!','success');
        },
        error: function(data){
            alert('Terjadi Kesalahan!');
        }
    });
    return false;
}
</script>
