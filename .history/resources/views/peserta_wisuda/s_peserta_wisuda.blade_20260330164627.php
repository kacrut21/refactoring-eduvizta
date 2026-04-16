<p>{!! $total_row !!}</p>
<form id="f_delete_wisudawan" action="{{ url(request()->segment(1) . '/delete') }}">
    @csrf
    <div class="table-responsive">
        <table class="table table-hover table-bordered tablesorter">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="text-center" width="2%">No.</th>
                    <th>NPM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Status Bayar</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
            @php $no = $offset; @endphp
            @foreach($query as $row)
                @php
                    $mhsw = get_id($row->MhswID, 'mahasiswa');
                    $prodi = $mhsw ? get_id($mhsw->ProdiID, 'programstudi') : null;
                @endphp
                <tr class="wisudawan_{{ $row->ID }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>{{ $mhsw->NPM ?? '' }}</td>
                    <td>{{ $mhsw->Nama ?? '' }}</td>
                    <td>{{ $prodi ? get_field($prodi->JenjangID, 'jenjang') . ' | ' . $prodi->Nama : '' }}</td>
                    <td>{!! ((string) ($row->StatusBayar ?? 0) === '1') ? '<label class="badge badge-success">Sudah Bayar</label>' : '<label class="badge badge-danger">Belum Bayar</label>' !!}</td>
                    <td>
                        <input data-kwitansi-{{ $row->ID }}="true" type="hidden" name="npm" value="{{ $mhsw->NPM ?? '' }}" />
                        <div class="btn-group">
                            <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Aksi <i class="mdi mdi-chevron-down"></i></button>
                            <div class="dropdown-menu">
                                <a onclick="detailDaftar('{{ $row->ID }}');" href="javascript:void(0);" class="dropdown-item">Lihat Detail Data Pendaftaran</a>
                                <a href="{{ url(request()->segment(1) . '/blanko') . '/?ID=' . ($mhsw->ID ?? '') }}" target="_blank" class="dropdown-item blanko">Cetak Formulir Pendaftaran Wisuda</a>
                                @if((string) ($row->StatusBayar ?? 0) === '1')
                                    <a onclick="kwitansi('{{ $row->ID }}');" href="javascript:void(0);" class="dropdown-item">Cetak Kwitansi</a>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
   </div>

    <div class="row">
        <div class="col-md-12">
            {!! $link !!}
        </div>
    </div>
</form>

<div class="modal fade" id="detailDaftar" tabindex="-1" role="dialog" aria-labelledby="detailDaftar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="detailDaftarLabel">Data Pendaftaran Wisuda</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="listDetailDaftar"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">{{ __('header_lang.close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="hide modal fade in" id="buktiBayar" tabindex="-1" role="dialog" aria-labelledby="buktiBayarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <p>
                    <span class="modal_header" id="buktiBayarLabel">Bukti Bayar Wisuda</span>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </p>
            </div>
            <div class="modal-body" style="overflow-x:hidden;" id="listBuktiBayar"></div>
            <div class="modal-footer" style="border-top: 2px #007cc3 solid;">
                <a class="btn btn-danger" data-dismiss="modal">{{ __('header_lang.close') }}</a>
            </div>
        </div>
    </div>
</div>

<script>
$('#offset').val('{{ $offset }}');
tablesorter();

function detailDaftar(WisudawanID){
    $.ajax({
        url: "{{ url(request()->segment(1) . '/detailDaftar') }}",
        type: 'post',
        data: {
            _token: "{{ csrf_token() }}",
            WisudawanID: WisudawanID,
        },
        success: function(jdata){
            $('#listDetailDaftar').html(jdata);
            $('#detailDaftar').modal('show');
        },
        error: function (){
            alert('Terjadi kesalahan !');
        }
    });
}

function buktiBayar(WisudawanID){
    $.ajax({
        url: "{{ url(request()->segment(1) . '/buktiBayar') }}",
        type: 'post',
        data: {
            _token: "{{ csrf_token() }}",
            WisudawanID: WisudawanID,
        },
        success: function(jdata){
            $('#listBuktiBayar').html(jdata);
            $('#buktiBayar').modal('show');
        },
        error: function (){
            alert('Terjadi kesalahan !');
        }
    });
}

function update(id) {
    $.ajax({
        type: 'POST',
        url: "{{ url(request()->segment(1) . '/update_status') }}",
        data: {
            _token: "{{ csrf_token() }}",
            id: id
        },
        success: function() {
            $('#buktiBayar').modal('hide');
            filter();
        }
    });
    return false;
}

function kwitansi(ID){
    var data = $('[data-kwitansi-' + ID + '="true"]').serialize();
    window.open("{{ url('c_student_record/kwitansi') }}?" + data, '_blank');
}
</script>