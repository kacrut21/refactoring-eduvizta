@php
    $moduleSegment = request()->segment(1) ?: 'list_pengajuan_sidang';
    
    $all_dosen = \Illuminate\Support\Facades\DB::table('dosen')->get();
    $arr_dosen = [];
    foreach($all_dosen as $row_dosen){
        $arr_dosen[$row_dosen->ID] = $row_dosen;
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
                    <th class="text-center" width="15%">Judul</th>
                    <th class="text-center" width="15%">Berkas Skripsi</th>
                    <th class="text-center" width="10%">Tanggal Pendaftaran</th>
                    <th class="text-center" width="10%">Pembimbing Skripsi</th>
                    <th class="text-center" width="10%">Pembimbing Proposal</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; @endphp
                @if(count($query) > 0)
                    @foreach ($query as $key => $row)
                        <tr class="list_pengajuan_sidang_{{ $row->ID }}">
                            <td>{{ ++$no }}</td>
                            <td>{{ $row->NamaTahun }}</td>
                            <td>{{ $row->NPM }}</td>
                            <td>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>
                            <td>{{ $row->NamaProdi }}</td>
                            <td>{{ $row->Judul }}</td>
                            <td>
                                @if(!empty($row->BerkasSkripsi))
                                    <a target="_blank" href="{{ CLIENT_HOST }}/mahasiswa/{{ $row->NPM }}/document/sidang/{{ $row->BerkasSkripsi }}">{{ $row->BerkasSkripsi }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ tgl($row->TanggalMengajukanSidang,'02') }}</td>

                            <td style="width: 15%;">
                                @php
                                    $dos = $arr_dosen[$row->PembimbingSkripsi] ?? null;
                                @endphp
                                @if($dos)
                                    {{ $dos->Title }} {{ $dos->Nama }} {{ $dos->Gelar }}
                                @else
                                    -
                                @endif
                            </td>

                            <td style="width: 15%;">
                                @php
                                    $dos2 = $arr_dosen[$row->PembimbingProposal] ?? null;
                                @endphp
                                @if($dos2)
                                    {{ $dos2->Title }} {{ $dos2->Nama }} {{ $dos2->Gelar }}
                                @else
                                    -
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
autocompletebyclass('PembimbingSkripsi');
autocompletebyclass('PembimbingProposal');

function ePembSkripsi(id,tipe){
    $(".btn-a-skripsi"+id).toggle();
    $(".btn-b-skripsi"+id).toggle();
    if(tipe == 'c'){
        $('#PembimbingSkripsi_'+id).attr('disabled',true);
    }
    if(tipe == 'e'){
        $('#PembimbingSkripsi_'+id).removeAttr('disabled');
    }
}
function sPembSkripsi(id){
    $.ajax({
        url : "{{ url($moduleSegment . '/edit_pembimbing_skripsi') }}",
        type : 'POST',
        data : {
            ID : id,
            PembimbingID : $('#PembimbingSkripsi_'+id).val(),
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
                toastr["success"]("", "Pembimbing Berhasil Diterapkan. !");
                ePembSkripsi(id,'c');
            }else{
                toastr["error"]("", "Skripsi Tidak Ditemukan");
            }
        }
    });
}

function ePembProposal(id,tipe){
    $(".btn-a-proposal"+id).toggle();
    $(".btn-b-proposal"+id).toggle();
    if(tipe == 'c'){
        $('#PembimbingProposal_'+id).attr('disabled',true);
    }
    if(tipe == 'e'){
        $('#PembimbingProposal_'+id).removeAttr('disabled');
    }
}
function sPembProposal(id){
    $.ajax({
        url : "{{ url($moduleSegment . '/edit_pembimbing_proposal') }}",
        type : 'POST',
        data : {
            ID : id,
            PembimbingID : $('#PembimbingProposal_'+id).val(),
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
                toastr["success"]("", "Pembimbing Berhasil Diterapkan. !");
                ePembProposal(id,'c');
            }else{
                toastr["error"]("", "Skripsi Tidak Ditemukan");
            }
        }
    });
}
</script>
