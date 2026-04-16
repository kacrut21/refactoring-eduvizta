@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <div class="btn-group">
                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                        <div class="dropdown-menu">
                            <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('dosen.pdf') }}</a>
                            <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('dosen.excel') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
                <select class="ProdiID form-control" onchange="filter()">
                    <option value=""> -- {{ __('dosen.view_all') }} -- </option>
                    @foreach(get_all('programstudi') as $row)
                        @php
                            $row = (object) ((array) $row + [
                                'ID' => '',
                                'ProdiID' => '',
                                'JenjangID' => '',
                                'Nama' => '',
                            ]);
                        @endphp
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">Jabatan</h5></label>
                <select class="JabatanID form-control" onchange="filter()">
                    <option value=""> -- {{ __('dosen.view_all') }} -- </option>
                    @foreach(get_all('jabatan') as $row)
                        @php
                            $row = (object) ((array) $row + [
                                'ID' => '',
                                'Nama' => '',
                                'singkatan' => '',
                            ]);
                        @endphp
                        <option value="{{ $row->ID }}">{{ $row->Nama }} || {{ $row->singkatan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="col-form-label"><h5 class="mb-0">Status Dosen</h5></label>
                <select class="Status form-control" onchange="filter()">
                    <option value=""> -- {{ __('dosen.view_all') }} -- </option>
                    <option value="Tetap">Tetap</option>
                    <option value="Tidak Tetap">Tidak Tetap</option>
                </select>
            </div>
        </div>
        <input type="hidden" class="keyword" value="" />
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
    function filter(url) {
        if (url == null) {
            url = "{{ url('rekap_pembimbingskripsi/filter') }}";
        }

        $.ajax({
            type: "POST",
            url: url,
            data: {
                prodi: $(".ProdiID").val(),
                jabatan: $(".JabatanID").val(),
                status: $(".Status").val(),
                cari: $(".keyword").val() || '',
                _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                $("#konten").html(data);
            }
        });
        return false;
    }

    function checkall(chkAll, checkid) {
        if (checkid != null) {
            if (checkid.length == null) {
                checkid.checked = chkAll.checked;
            } else {
                for (i = 0; i < checkid.length; i++) {
                    checkid[i].checked = chkAll.checked;
                }
            }

            $("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
            $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
        }
    }

    filter();

    function pdf() {
        if ($('.ProdiID').val() == '') {
            swal('', 'Karena banyak data yang akan terload diharapkan memilih filter prodi !', 'info');
        } else if ($('.JabatanID').val() == '') {
            swal('', 'Karena banyak data yang akan terload diharapkan memilih filter jabatan !', 'info');
        } else {
            window.open("{{ url('rekap_pembimbingskripsi/pdf') }}?ProdiID=" + $('.ProdiID').val() + '&JabatanID=' + $('.JabatanID').val() + '&Status=' + $('.Status').val() + '&keyword=' + ($('.keyword').val() || ''), '_Blank');
        }
    }

    function excel() {
        if ($('.ProdiID').val() == '') {
            alert('Karena banyak data yang akan terload diharapkan memilih filter prodi !');
        } else if ($('.JabatanID').val() == '') {
            alert('Karena banyak data yang akan terload diharapkan memilih filter jabatan !');
        } else {
            window.open("{{ url('rekap_pembimbingskripsi/excel') }}?ProdiID=" + $('.ProdiID').val() + '&JabatanID=' + $('.JabatanID').val() + '&Status=' + $('.Status').val() + '&keyword=' + ($('.keyword').val() || ''), '_Blank');
        }
    }
</script>
@endpush

@endsection
