@php
    $moduleSegment = request()->segment(1) ?: 'approval_pengajuan_proposal_perpustakaan';
@endphp

<p>{!! $total_row !!}</p>
<form id="f_set_rpr">
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    @if($Update == 'YA')
                        <th width="2%">
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_set_rpr')); show_btnDelete();">
                                <label for="checkAll"></label>
                            </div>
                        </th>
                    @endif
                    <th rowspan="1" class="text-center" width="2%">No.</th>
                    <th rowspan="1" style="width: 2%;" class="text-center">NPM</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Nama</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Program Kuliah</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Program Studi</th>
                    <th rowspan="1" style="width: 5%;" class="text-center">Judul</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">File Proposal</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Approve Perpustakaan</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Approve Pembimbing</th>
                    <th rowspan="1" style="width: 3%;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
            @php
                $nomor = $offset;
                $i = 0;    
            @endphp
            
            @if (count($query) > 0)
                @foreach ($query as $row)
                    <tr>
                        @if($Update == 'YA')
                            @if($row->ApprovalPembimbing == 0)
                                <td class="align-top">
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
                          
                        <td class="text-center">{{ ++$nomor }}.</td>
                        <td class="text-center"><b>{{ $row->npm }}</b></td>
                        <td>{{ $row->namaMahasiswa }}</td>
                        <td class="text-center">{{ $row->namaProgram }}</td>
                        <td class="text-center">{{ $row->namaProdi }}</td>
                        <td class="text-center">{{ $row->Judul }}</td>
                        <td class="text-center">
                            Cover : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $row->npm }}/document/proposal/{{ $row->FileCover }}">{{ $row->FileCover }}</a>
                            <br><br>
                            BAB I : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $row->npm }}/document/proposal/{{ $row->FileBAB1 }}">{{ $row->FileBAB1 }}</a>
                            <br><br>
                            BAB II : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $row->npm }}/document/proposal/{{ $row->FileBAB2 }}">{{ $row->FileBAB2 }}</a>
                            <br><br>
                            BAB III : <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $row->npm }}/document/proposal/{{ $row->FileBAB3 }}">{{ $row->FileBAB3 }}</a>
                        </td>
                        
                        <td>
                            @if($row->ApprovalPerpus == 1)
                                <span class="badge badge-success">Sudah Disetujui</span>
                            @elseif($row->ApprovalPerpus == 2)
                                <span class="badge badge-danger">Tidak Disetujui</span>
                            @else
                                <span class="badge badge-secondary">Belum Disetujui</span>
                            @endif
                        </td>
                        <td>
                            @if($row->ApprovalPembimbing == 1)
                                <span class="badge badge-success">Sudah Disetujui</span>
                            @elseif($row->ApprovalPembimbing == 2)
                                <span class="badge badge-danger">Tidak Disetujui</span>
                            @else
                                <span class="badge badge-secondary">Belum Disetujui</span>
                            @endif
                        </td>
                        
                        <td class="text-center">
                            @if($row->ApprovalPembimbing == 0)
                                @if($row->ApprovalPerpus == 0)
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light btn-sm" data-toggle="dropdown" aria-expanded="false"> Action <i class="mdi mdi-chevron-down"></i></button>
                                        <div class="dropdown-menu">
                                            <a onclick="pengajuan_proposal('{{ $row->ID }}', 1);" href="javascript:void(0);" class="dropdown-item">Setujui</a>
                                            <a onclick="pengajuan_proposal('{{ $row->ID }}', 2);" href="javascript:void(0);" class="dropdown-item">Tidak Setujui</a>
                                        </div>
                                    </div>
                                @elseif($row->ApprovalPerpus == 1 || $row->ApprovalPerpus == 2)
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light btn-sm" data-toggle="dropdown" aria-expanded="false"> Lainnya <i class="mdi mdi-chevron-down"></i></button>
                                        <div class="dropdown-menu">
                                            <a onclick="pengajuan_proposal('{{ $row->ID }}', 0);" href="javascript:void(0);" class="dropdown-item">Batal Persetujuan</a>
                                        </div>
                                    </div>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data Sesuai Filter diatas</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</form>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

<script type="text/javascript">
    function show_btnDelete(){
        var i=0; var hasil = false;
        while(document.getElementsByName('checkID[]').length > i)
        {
            var checkname = document.getElementById('checkID'+i).checked;
            
            if(checkname == true)
            {
                hasil = true;
            }
            i++;
        }
        if(hasil == true) {
            $('#btn_pengajuan_proposal_all').removeAttr('disabled');
            $('#btn_pengajuan_proposal_all').removeAttr('title');
            $('#btn_notpengajuan_proposal_all').removeAttr('disabled');
            $('#btn_notpengajuan_proposal_all').removeAttr('title');
            $('#btn_unpengajuan_proposal_all').removeAttr('disabled');
            $('#btn_unpengajuan_proposal_all').removeAttr('title');
        }
        else
        {
            $('#btn_pengajuan_proposal_all').attr('disabled','disabled');
            $('#btn_pengajuan_proposal_all').attr('title', 'Pilih dahulu data yang akan di setujui semua');
            $('#btn_notpengajuan_proposal_all').attr('disabled','disabled');
            $('#btn_notpengajuan_proposal_all').attr('title', 'Pilih dahulu data yang akan di tidak setujui semua');
            $('#btn_unpengajuan_proposal_all').attr('disabled','disabled');
            $('#btn_unpengajuan_proposal_all').attr('title', 'Pilih dahulu data yang akan di batalkan semua');
        }
    }
    show_btnDelete();

    $("input:checkbox[name='checkID[]']").click(function(){
        if(this.checked == true){
            $(this).parents('tr').addClass('table-danger');
        }
        else
        {
            $(this).parents('tr').removeClass('table-danger');
        }
    });
    
    function checkall(chkAll,checkid) {
        if (checkid != null) 
        {
            if (checkid.length == null) checkid.checked = chkAll.checked;
            else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
            
            $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
            $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
        }
    }
</script>
