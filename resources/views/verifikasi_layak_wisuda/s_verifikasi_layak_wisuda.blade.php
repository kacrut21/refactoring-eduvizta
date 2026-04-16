<p class="mt-2"><b>Mahasiswa yang muncul adalah Mahasiswa Yang sudah Lulus Sidang dan Melunasi Semua Tagihan Di Sistem</b></p>
<table>
    <tr>
        <td style="border:none;">
            <span class="badge badge-success" style="background:#BCF5A9;border:1px solid #000;">&nbsp;&nbsp;&nbsp;</span>
            &nbsp; Sudah melakukan pendaftaran wisuda (Tidak Bisa Dibatalkan)<br>
        </td>
        <td style="border:none;">
            <span class="label" style="background:#fff;border:1px solid #000;">&nbsp;&nbsp;&nbsp;</span>
            &nbsp; Belum melakukan pendaftaran wisuda (Bisa Dibatalkan)
        </td>
    </tr>
</table>
<p class="mt-2">{!! $total_row !!}</p>
<form id="f_set_ta" action="{{ url(request()->segment(1)) }}">
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    @if(($Update ?? '') == 'YA')
                        <th width="2%">
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_set_ta')); show_btnDelete();">
                                <label for="checkAll"></label>
                            </div>
                        </th>
                    @endif
                    <th rowspan="2" class="text-center" width="2%">No.</th>
                    <th rowspan="2" style="width: 10%;" class="text-center">NIM</th>
                    <th rowspan="2" style="width: 15%;" class="text-center">Nama</th>
                    <th rowspan="2" style="width: 10%;" class="text-center">Program Kuliah</th>
                    <th rowspan="2" style="width: 10%;" class="text-center">Program Studi</th>
                    <th rowspan="2" style="width: 4%;" class="text-center">Status</th>
                    <th rowspan="2" style="width: 5%;" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @php $nomor = $offset; $i = 0; @endphp
                @if(count($query) > 0)
                    @foreach($query as $value)
                        @php
                            $bgcolor = '';
                            $disabled = '';
                            $cekwisuda = DB::table('wisudawan')->where('MhswID', $value->ID)->first();

                            if (!empty($cekwisuda?->ID)) {
                                $bgcolor = '#BCF5A9';
                                $disabled = 'hidden';
                            }
                        @endphp
                        <tr @if($bgcolor !== '') bgcolor="{{ $bgcolor }}" @endif>
                            @if(($Delete ?? '') == 'YA')
                                @if($disabled != 'hidden')
                                    <td class="align-middle">
                                        <div class="checkbox checkbox-info">
                                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $value->ID }}">
                                            <label for="checkID{{ $i }}"></label>
                                        </div>
                                    </td>
                                    @php $i++; @endphp
                                @else
                                    <td>-</td>
                                @endif
                            @endif

                            <td class="text-center">{{ ++$nomor }}.</td>
                            <td class="text-center">{{ $value->npm }}</td>
                            <td>{{ $value->namaMahasiswa }}</td>
                            <td class="text-center">{{ $value->namaProdi }}</td>
                            <td class="text-center">{{ $value->namaProgram }}</td>
                            <td class="text-center">
                                @if($value->Wisuda == 1)
                                    <label class="badge badge-success">Layak Wisuda</label>
                                @elseif($value->Wisuda == 0)
                                    <label class="badge badge-secondary">Tidak Layak Wisuda</label>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($disabled != 'hidden')
                                    @if($value->Wisuda == 0)
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i></button>
                                            <div class="dropdown-menu">
                                                <a onclick="wisuda('{{ $value->ID }}', 1);" href="javascript:void(0);" class="dropdown-item">Set Layak Wisuda</a>
                                            </div>
                                        </div>
                                    @elseif($value->Wisuda == 1)
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Lainnya <i class="mdi mdi-chevron-down"></i></button>
                                            <div class="dropdown-menu">
                                                <a onclick="wisuda('{{ $value->ID }}', 0);" href="javascript:void(0);" class="dropdown-item">Batalkan Layak Wisuda</a>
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
                        <td colspan="9" class="text-center">Maaf, Data Tidak Ditemukan !.</td>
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
    i = 0; hasil = false;
    while(document.getElementsByName('checkID[]').length > i)
    {
        var checkname = document.getElementById('checkID' + i).checked;

        if(checkname == true)
        {
            hasil = true;
        }
        i++;
    }
    if(hasil == true) {
        $('#btn_wisuda_all').removeAttr('disabled');
        $('#btn_wisuda_all').removeAttr('title');
        $('#btn_notwisuda_all').removeAttr('disabled');
        $('#btn_notwisuda_all').removeAttr('title');
        $('#btn_unwisuda_all').removeAttr('disabled');
        $('#btn_unwisuda_all').removeAttr('title');
    }
    else
    {
        $('#btn_wisuda_all').attr('disabled','disabled');
        $('#btn_wisuda_all').attr('title', 'Pilih dahulu data yang akan di setujui semua');
        $('#btn_notwisuda_all').attr('disabled','disabled');
        $('#btn_notwisuda_all').attr('title', 'Pilih dahulu data yang akan di tidak setujui semua');
        $('#btn_unwisuda_all').attr('disabled','disabled');
        $('#btn_unwisuda_all').attr('title', 'Pilih dahulu data yang akan di batalkan semua');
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
</script>
