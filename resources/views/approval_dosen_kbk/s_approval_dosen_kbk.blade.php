<p>{!! $total_row !!}</p>
<div class="row">
    <!-- Categories Table -->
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
                    <th class="text-center" width="10%">Tahun Akademik</th>
                    <th class="text-center" width="10%">NPM</th>
                    <th class="text-center" width="15%">Nama</th>
                    <th class="text-center" width="10%">Program</th>
                    <th class="text-center" width="10%">Prodi</th>
                    <th class="text-center" width="10%">Judul</th>
                    <th class="text-center" width="10%">Judul Alternatif</th>
                    <th class="text-center" width="10%">Dosen KBK</th>
                    <th class="text-center" width="10%">Status</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $no = $offset; 
                    $i = 0; 
                @endphp
                @if(count($query) > 0)
                    @foreach ($query as $key => $row)
                        <tr class="list_mahasiswa_skripsi_{{ $row->ID }}">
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
                            <td>{{ $row->NamaTahun }}</td>
                            <td>{{ $row->NPM }}</td>
                            <td>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>
                            <td>{{ $row->NamaProdi }}</td>
                            <td>
                                <a class="btn btn-primary" href="javascript:void(0);" onclick="load_modal('Lihat Judul {{ $row->NPM }}','c_list_mahasiswa_skripsi/detail_judul/{{ $row->SkripsiID }}')">
                                    Lihat
                                </a>
                            </td>
                            <td>
                                <a class="btn btn-secondary" href="javascript:void(0);" onclick="load_modal('Lihat Judul Alternatif {{ $row->NPM }}','c_list_mahasiswa_skripsi/detail_judul_alt/{{ $row->SkripsiID }}')">
                                    Lihat
                                </a>
                            </td>
                            <td style="width: 5%;">
                                @php 
                                    $dos = $arrListDosenKBK[$row->DosenKBK] ?? null;
                                @endphp
                                @if($dos)
                                    {{ $dos->Title }} {{ $dos->Nama }} {{ $dos->Gelar }}
                                @endif
                            </td>
                            <td style="width: 5%;">
                                @if($row->ApprovalDosenKBK == 1)
                                    <label class="badge badge-success">Sudah Disetujui</label>
                                @else
                                    <label class="badge badge-secondary">Belum Disetujui</label>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="11" style="text-align: center;"><h5>======== Data Kosong ==========</h5></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <!-- End Categories Table -->
</div>

<div class="row-fluid">
    <div class="span2">
    </div>
    <div class="span10">
        {!! $link !!}
    </div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<script type="text/javascript">
function show_btnDelete(){
    i=0; hasil = false;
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
        $('#btn_approve_ke_mahasiswa').removeAttr('disabled');
        $('#btn_approve_ke_mahasiswa').removeAttr('title');
        $('#btn_unapprove_ke_mahasiswa').removeAttr('disabled');
        $('#btn_unapprove_ke_mahasiswa').removeAttr('title');
    }
    else
    {
        $('#btn_approve_ke_mahasiswa').attr('disabled','disabled');
        $('#btn_approve_ke_mahasiswa').attr('title', 'Pilih dahulu data yang akan di setujui semua');
        $('#btn_unapprove_ke_mahasiswa').attr('disabled','disabled');
        $('#btn_unapprove_ke_mahasiswa').attr('title', 'Pilih dahulu data yang akan di batalkan semua');
    }
}
show_btnDelete();
</script>
