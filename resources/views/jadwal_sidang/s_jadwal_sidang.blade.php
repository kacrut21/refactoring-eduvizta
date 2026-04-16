@php
    $moduleSegment = request()->segment(1) ?: 'jadwal_sidang';
    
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
@endphp

<p>{!! $total_row !!}</p>
<div class="row">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="10%">Tahun Akademik</th>
                    <th class="text-center" width="10%">NPM</th>
                    <th class="text-center" width="15%">Nama</th>
                    <th class="text-center" width="10%">Program</th>
                    <th class="text-center" width="10%">Prodi</th>
                    <th class="text-center" width="10%">Pembimbing Skripsi</th>
                    <th class="text-center" width="10%">Penguji</th>
                    <th class="text-center" width="10%">Tanggal Sidang</th>
                    <th class="text-center" width="10%">Jam Mulai Sidang</th>
                    <th class="text-center" width="10%">Jam Selesai Sidang</th>
                    <th class="text-center" width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; @endphp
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
                        <tr class="jadwal_sidang_{{ $row->SkripsiID }}">
                            <td>{{ ++$no }}</td>
                            <td>{{ $row->NamaTahun }}</td>
                            <td>{{ $row->NPM }}</td>
                            <td>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>
                            <td>{{ $row->NamaProdi }}</td>

                            <td style="width: 15%;">
                                @php $dos = $arr_dosen[$row->PembimbingSkripsi] ?? null; @endphp
                                @if($dos)
                                    {{ $dos->Title }} {{ $dos->Nama }} {{ $dos->Gelar }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @php
                                    $jumlah = ($arr_setup_jumlah_penguji[$row->JenjangID] ?? null)?->JumlahPenguji ?? 1;
                                @endphp
                                @for ($i = 1; $i <= $jumlah; $i++)
                                    Penguji {{ $i }} <br>
                                    <select id="Penguji{{ $i }}_{{ $row->SkripsiID }}" name="Penguji[{{ $row->SkripsiID }}][]" class="Penguji Penguji_{{ $row->SkripsiID }} Milik_{{ $row->SkripsiID }} form-control" disabled>
                                        <option value="" {{ empty($Penguji[$i]) ? 'selected' : '' }}>-- Pilih Peng. {{ $i }} --</option>
                                        @foreach($all_dosen as $LD)
                                            @php $sel = (isset($Penguji[$i]) && $Penguji[$i] == $LD->ID) ? 'selected' : ''; @endphp
                                            <option value="{{ $LD->ID }}" {{ $sel }}>{{ $LD->Title }} {{ $LD->Nama }}, {{ $LD->Gelar }}</option>
                                        @endforeach
                                    </select><br>
                                @endfor
                            </td>
                            <td>
                                <input type="date" id="TanggalSidang_{{ $row->SkripsiID }}" class="form-control TanggalSidang w-150px Milik_{{ $row->SkripsiID }}" value="{{ $row->TanggalSidang }}" disabled>
                            </td>
                            <td>
                                <input type="text" id="JamMulaiSidang_{{ $row->SkripsiID }}" class="form-control JamMulaiSidang w-auto Milik_{{ $row->SkripsiID }}" value="{{ $row->JamMulaiSidang }}" disabled>
                            </td>
                            <td>
                                <input type="text" id="JamSelesaiSidang_{{ $row->SkripsiID }}" class="form-control JamSelesaiSidang w-auto Milik_{{ $row->SkripsiID }}" value="{{ $row->JamSelesaiSidang }}" disabled>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-success btn-b-skripsi{{ $row->SkripsiID }}" style="margin-top:10px" onclick="edit({{ $row->SkripsiID }},'e')"><i class="fa fa-edit"></i></button>
                                <button type="button" class="btn btn-sm btn-info btn-a-skripsi{{ $row->SkripsiID }}" onclick="save({{ $row->SkripsiID }})" style="margin-top:10px;display:none"><i class="fa fa-save"></i></button>
                                <button type="button" class="btn btn-sm btn-danger btn-a-skripsi{{ $row->SkripsiID }}" style="margin-top:10px;display:none" onclick="edit({{ $row->SkripsiID }},'c')"><i class="fa fa-times"></i></button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" style="text-align: center;"><h5>======== Data Kosong ==========</h5></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="row-fluid">
    <div class="span2"></div>
    <div class="span10">
        {!! $link !!}
    </div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<script type="text/javascript">
autocompletebyclass('Penguji');

$(".JamMulaiSidang").timepicker({
    showMeridian: !1,
    icons: {
        up: "mdi mdi-chevron-up",
        down: "mdi mdi-chevron-down"
    },
    defaultTime: '',
});

$(".JamSelesaiSidang").timepicker({
    showMeridian: !1,
    icons: {
        up: "mdi mdi-chevron-up",
        down: "mdi mdi-chevron-down"
    },
    defaultTime: '',
});

function edit(id,tipe){
    $(".btn-a-skripsi"+id).toggle();
    $(".btn-b-skripsi"+id).toggle();
    if(tipe == 'c'){
        $('.Milik_'+id).attr('disabled',true);
    }
    if(tipe == 'e'){
        $('.Milik_'+id).removeAttr('disabled');
    }
}

function save(id){
    var penguji = [];
    $('.Penguji_'+id).each(function() {
        var val = $( this ).val();
        penguji.push(val);
    });

    $.ajax({
        url : "{{ url($moduleSegment . '/edit_jadwal_sidang') }}",
        type : 'POST',
        data : {
            ID : id,
            PengujiList : penguji,
            TanggalSidang : $('#TanggalSidang_'+id).val(),
            JamMulaiSidang : $('#JamMulaiSidang_'+id).val(),
            JamSelesaiSidang : $('#JamSelesaiSidang_'+id).val(),
            TahunID : '{{ $TahunID }}',
            _token : '{{ csrf_token() }}'
        },
        success : function(data){
            toastr.options = {
              "closeButton": false,
              "debug": false,
              "newestOnTop": false,
              "progressBar": false,
              "positionClass": "toast-top-left",
              "preventDuplicates": false,
              "onclick": null,
              "showDuration": "300",
              "hideDuration": "1000",
              "timeOut": "5000",
              "extendedTimeOut": "1000",
              "showEasing": "swing",
              "hideEasing": "linear",
              "showMethod": "fadeIn",
              "hideMethod": "fadeOut"
            }
            if(data){
                toastr["success"]("", "Set Jadwal Sidang Berhasil Diterapkan. !");
                edit(id,'c');
            }else{
                toastr["error"]("", "Skripsi Tidak Ditemukan");
            }
        }
    });
}
</script>
