@php
    $moduleSegment = request()->segment(1) ?: ' approval_dosen_kbk';
@endphp

@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Tahun Akademik</h5></label>
                <select class="TahunID form-control" onchange="filter()" style="width: 100%">
                    @foreach($dataTahun as $riw)
                        <option value="{{ $riw->ID }}" {{ $riw->ProsesBuka == 1 ? 'selected' : '' }}>
                            {{ $riw->Nama }}{{ $riw->ProsesBuka == 1 ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label class="col-form-label mt-2"><h5 class="m-0">Program</h5></label>
                <select class="ProgramID form-control" onchange="filter()" style="width: 100%">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach(get_all('program') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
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

            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="m-0">Dosen KBK</h5></label>
                <select class="DosenKBK form-control" onchange="filter()" name="DosenKBK" style="width: 100%">
                    @if($khusus == 0)
                        <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @endif
                    @foreach($ListDosenDosenKBK as $dos)
                        <option value="{{ $dos->ID }}">{{ $dos->Title }} {{ $dos->Nama }} {{ $dos->Gelar }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h5 class="m-0">Pencarian</h5></label>
                <input type="text" class="form-control keyword" placeholder="{{ __('header_lang.keyword') }} ..">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <button class="btn btn-bordered-info waves-effect width-md waves-light" onclick="approve_ke_mahasiswa(1)" id="btn_approve_ke_mahasiswa">Setujui</button>&nbsp;
                    <button class="btn btn-bordered-danger waves-effect width-md waves-light" onclick="approve_ke_mahasiswa(0)" id="btn_unapprove_ke_mahasiswa">Batal Persetujuan</button>&nbsp;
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

{{-- Pass data attribute securely for javascript usage --}}
<input type="hidden" id="akses" value="">

@push('scripts')
<script type="text/javascript">
    function filter(url) {
        if(url == null) url = "{{ url($moduleSegment . '/search') }}";
        
        $.ajax({
            type: "POST",
            url: url,
            beforeSend: function() {
                $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
            },
            data: {
                TahunMasuk: $(".TahunMasuk").val(),
                TahunID: $(".TahunID").val(),
                ProgramID: $(".ProgramID").val(),
                ProdiID: $(".ProdiID").val(),
                keyword: $(".keyword").val(),
                DosenKBK: $(".DosenKBK").val(),
                _token: '{{ csrf_token() }}'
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

    function approve_ke_mahasiswa(status_approve) {
        var selected = [];
        $('input:checkbox[name="checkID[]"]:checked').each(function() {
            selected.push($(this).val());
        });

        var text;
        if(status_approve == 1){
            text = "Untuk Menyetujui Mahasiswa Bimbingan KBK yang dipilih";
        }else if(status_approve == 2){
            text = "Untuk Tidak Menyetujui Mahasiswa Bimbingan KBK yang dipilih";
        }else if(status_approve == 0){
            text = "Untuk Membatalkan Persetujuan Mahasiswa Bimbingan KBK yang dipilih";
        }
        swal({
            title: "Apakah Anda Yakin ?",
            text: text,
            type: "warning",
            showCloseButton: true,
            showCancelButton: true,
            focusConfirm: false
        }).then(function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "POST",
                    dataType: 'JSON',
                    url: "{{ url($moduleSegment . '/approve') }}",
                    beforeSend: function() {
                        $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu...</center>');
                    },
                    data: {
                        selected: selected,
                        status_approve: status_approve,
                        akses: $('#akses').val(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        if (data.status == 1) {
                            alertsuccess(data.message);
                            filter();
                        } else {
                            swal('Pemberitahuan', data.message, 'error');
                            filter();
                        }
                    },
                    error: function (data) {
                        swal('Pemberitahuan', 'Maaf, data gagal diproses !.', 'error');
                        filter();
                    }
                });
            } else {
                
            }
        });
        return false;
    }

    function checkall(chkAll, checkid) {
        if (checkid != null) {
            if (checkid.length == null) checkid.checked = chkAll.checked;
            else for (i=0; i<checkid.length; i++) checkid[i].checked = chkAll.checked;
            
            $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
            $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
        }
    }
</script>
@endpush
@endsection
