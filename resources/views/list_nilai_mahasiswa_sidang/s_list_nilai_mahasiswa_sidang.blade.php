@php
    $moduleSegment = request()->segment(1) ?: 'list_nilai_mahasiswa_sidang';

    $all_dosen = \Illuminate\Support\Facades\DB::table('dosen')->get();
    $arr_dosen = [];
    foreach($all_dosen as $row_dosen){
        $arr_dosen[$row_dosen->ID] = $row_dosen;
    }

    $setup_jumlah_penguji = \Illuminate\Support\Facades\DB::table('setup_jumlah_penguji')->get();
    $arr_setup_jumlah_penguji = [];
    foreach($setup_jumlah_penguji as $row_setup){
        $arr_setup_jumlah_penguji[$row_setup->JenjangID] = $row_setup;
    }

    $penguji_sidang = \Illuminate\Support\Facades\DB::table('penguji_sidang')->where('TahunID', $TahunID)->get();
    $arr_penguji = [];
    foreach($penguji_sidang as $row_penguji_sidang){
        $arr_penguji[$row_penguji_sidang->SkripsiID][$row_penguji_sidang->Urut] = $row_penguji_sidang;
    }

    $jumlah_penguji_jenjang = ($arr_setup_jumlah_penguji[$JenjangID] ?? null)?->JumlahPenguji ?? 1;

    $arr_skripsiID = [];
    foreach($query as $row){
        $arr_skripsiID[] = $row->SkripsiID;
    }

    $list_nilai_sidang = [];
    if(count($arr_skripsiID) > 0){
        $query_nilai_sidang = \Illuminate\Support\Facades\DB::table('nilai_sidang')->whereIn('SkripsiID', $arr_skripsiID)->get();
        foreach($query_nilai_sidang as $row_nilai_sidang){
            $list_nilai_sidang[$row_nilai_sidang->SkripsiID][$row_nilai_sidang->DosenID] = $row_nilai_sidang;
        }
    }
@endphp

<p>{!! $total_row !!}</p>
<div class="row">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    @if($Update == 'YA')
                    <th width="2%" rowspan="2">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.getElementsByName('checkID[]')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                    @endif
                    <th class="text-center" width="2%" rowspan="2">No.</th>
                    <th class="text-center" width="10%" rowspan="2">NPM</th>
                    <th class="text-center" width="15%" rowspan="2">Nama</th>
                    <th class="text-center" width="10%" rowspan="2">Program</th>
                    <th class="text-center" width="10%" rowspan="2">Detail Pembimbing & Penguji</th>
                    <th class="text-center" width="10%" colspan="{{ $jumlah_penguji_jenjang * 3 }}">Nilai Penguji</th>
                    <th class="text-center" width="10%" rowspan="2">Nilai Akhir</th>
                    <th class="text-center" width="10%" rowspan="2">Nilai Huruf</th>
                    <th class="text-center" width="10%" rowspan="2">Status Publish Mahasiswa</th>
                </tr>
                <tr>
                    @for ($ite = 1; $ite <= $jumlah_penguji_jenjang; $ite++)
                        <th class="text-center" colspan="3">Penguji {{ $ite }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; $i = 0; @endphp
                @if(count($query) > 0)
                    @foreach ($query as $key => $row)
                        @php
                            $Penguji = [];
                            if(isset($arr_penguji[$row->SkripsiID])){
                                foreach($arr_penguji[$row->SkripsiID] as $row_penguji){
                                    $Penguji[$row_penguji->Urut] = $row_penguji->DosenID;
                                }
                            }

                            $jumlah_sudah_validasi = 0;
                            for ($ite = 1; $ite <= $jumlah_penguji_jenjang; $ite++) {
                                $peng = $Penguji[$ite] ?? null;
                                $nilai_sidang_item = null;
                                if($peng && isset($list_nilai_sidang[$row->SkripsiID][$peng])){
                                    $nilai_sidang_item = $list_nilai_sidang[$row->SkripsiID][$peng];
                                }
                                if($nilai_sidang_item && $nilai_sidang_item->Validasi == 1){
                                    $jumlah_sudah_validasi++;
                                }
                            }
                        @endphp
                        <tr class="list_nilai_mahasiswa_sidang_{{ $row->SkripsiID }}">
                            @if($Update == 'YA')
                                @if($jumlah_sudah_validasi == $jumlah_penguji_jenjang && $row->LulusSidang != 1)
                                    <td>
                                        <div class="checkbox checkbox-info">
                                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->SkripsiID }}">
                                            <label for="checkID{{ $i }}"></label>
                                        </div>
                                    </td>
                                    @php $i++; @endphp
                                @else
                                    <td>-</td>
                                @endif
                            @endif
                            <td>{{ ++$no }}</td>
                            <td>{{ $row->NPM }}</td>
                            <td>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>

                            <td class="text-center"><a href="javascript:void(0);" class="btn btn-info" onclick="modal_penguji({{ $row->SkripsiID }})">List</a></td>

                            @for ($ite = 1; $ite <= $jumlah_penguji_jenjang; $ite++)
                                @php
                                    $peng = $Penguji[$ite] ?? null;
                                    $nilai_sidang = null;
                                    if($peng && isset($list_nilai_sidang[$row->SkripsiID][$peng])){
                                        $nilai_sidang = $list_nilai_sidang[$row->SkripsiID][$peng];
                                    }
                                @endphp
                                @if($nilai_sidang)
                                    <td style="width: 15%;">{{ $nilai_sidang->NilaiAkhir }}</td>
                                    <td style="width: 15%;">{{ $nilai_sidang->NilaiHuruf }}</td>
                                    <td style="width: 15%;">
                                        @if($nilai_sidang->Validasi == 1)
                                            <label class="badge badge-success">Sudah <br>Divalidasi<br> Dosen</label>
                                        @else
                                            <label class="badge badge-secondary">Belum <br>Divalidasi<br> Dosen</label>
                                        @endif
                                    </td>
                                @else
                                    <td></td>
                                    <td></td>
                                    <td><label class="badge badge-dark">Belum <br>Diisi</label></td>
                                @endif
                            @endfor

                            <td style="width: 15%;">
                                @if($jumlah_sudah_validasi == $jumlah_penguji_jenjang)
                                    {{ $row->NilaiAkhir }}
                                @endif
                            </td>
                            <td style="width: 15%;">
                                @if($jumlah_sudah_validasi == $jumlah_penguji_jenjang)
                                    {{ $row->NilaiHuruf }}
                                @endif
                            </td>
                            <td style="width: 15%;">
                                @if($jumlah_sudah_validasi == $jumlah_penguji_jenjang)
                                    @if($row->PublishNilaiMahasiswa == 1)
                                        <label class="badge badge-success">Publish</label>
                                    @else
                                        <label class="badge badge-secondary">Belum</label>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ ($jumlah_penguji_jenjang * 3) + 9 }}" style="text-align: center;"><h5>======== Tidak Ada Data Sesuai Filter ==========</h5></td>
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

{{-- Modals for each row --}}
@if(count($query) > 0)
@foreach ($query as $key => $row)
    @php
        $Penguji = [];
        if(isset($arr_penguji[$row->SkripsiID])){
            foreach($arr_penguji[$row->SkripsiID] as $row_penguji){
                $Penguji[$row_penguji->Urut] = $row_penguji->DosenID;
            }
        }
    @endphp
    <div class="modal" id="modal_penguji_{{ $row->SkripsiID }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Data Pembimbing & Penguji</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <td>Pembimbing Skripsi</td>
                                    @for ($ite = 1; $ite <= $jumlah_penguji_jenjang; $ite++)
                                        <th class="text-center">Penguji {{ $ite }}</th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        @php $dos = $arr_dosen[$row->PembimbingSkripsi] ?? null; @endphp
                                        @if($dos) {{ $dos->Title }} {{ $dos->Nama }} {{ $dos->Gelar }} @else - @endif
                                    </td>
                                    @for ($ite = 1; $ite <= $jumlah_penguji_jenjang; $ite++)
                                        <td>
                                            @php $dos2 = $arr_dosen[$Penguji[$ite] ?? 0] ?? null; @endphp
                                            @if($dos2) {{ $dos2->Title }} {{ $dos2->Nama }} {{ $dos2->Gelar }} @else - @endif
                                        </td>
                                    @endfor
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:void(0);" class="btn btn-danger" data-dismiss="modal"><icon class="mdi mdi-close"></icon> {{ __('header_lang.close') }}</a>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endif

<script type="text/javascript">
function show_btnDelete(){
    i=0; hasil = false;
    while(document.getElementsByName('checkID[]').length > i) {
        var checkname = document.getElementById('checkID'+i).checked;
        if(checkname == true) { hasil = true; }
        i++;
    }
    if(hasil == true) {
        $('#btn_publish_ke_mahasiswa').removeAttr('disabled');
        $('#btn_unpublish_ke_mahasiswa').removeAttr('disabled');
    } else {
        $('#btn_publish_ke_mahasiswa').attr('disabled','disabled');
        $('#btn_unpublish_ke_mahasiswa').attr('disabled','disabled');
    }
}
show_btnDelete();

function modal_penguji(SkripsiID){
    $('#modal_penguji_'+SkripsiID).modal('show');
}
</script>
