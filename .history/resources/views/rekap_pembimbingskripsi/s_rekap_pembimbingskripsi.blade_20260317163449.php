<p>{!! $total_row ?? '' !!}</p>
<form id="f_hapus_dosen" action="{{ url('dosen/hapus') }}">
    <div class="table-responsive">
        <table class="table table-hover table-bordered tablesorter">
            <thead class="bg-primary text-white">
                <tr>
                    <th colspan="7">Pembimbing Skripsi</th>
                </tr>
                <tr>
                    <th class="text-center" width="1%">No.</th>
                    <th width="12%">NIM</th>
                    <th width="30%">Nama Lengkap</th>
                    <th width="18%">Prodi</th>
                    <th width="7%">Jenjang</th>
                    <th width="7%">Tahun Masuk</th>
                    <th width="25%">Judul Proposal</th>
                </tr>
            </thead>
            <tbody>
            @php $i = 0; @endphp
            @foreach(($query ?? []) as $row)
                @php
                    $row = (object) ((array) $row + [
                        'ID' => '',
                        'Title' => '',
                        'Nama' => '',
                        'Gelar' => '',
                    ]);
                    $get = $preview_mahasiswa[$row->ID] ?? [];
                @endphp
                <tr id="dosen_{{ $row->ID }}">
                    <td colspan="7" onclick="lihatmahasiswa('{{ $row->ID }}','{{ count($get) }}')">{{ ++$i . '. ' . ($row->Title ? $row->Title . ' ' : '') . $row->Nama . ($row->Gelar ? ', ' . $row->Gelar : '') }}
                        <i class="panah{{ $row->ID }} mdi mdi-chevron-right float-right"></i>
                    </td>
                </tr>
                @php $nomahasiswa = 0; @endphp
                @foreach($get as $riw)
                    @php
                        $riw = (object) ((array) $riw + [
                            'ID' => '',
                            'IDMhsw' => '',
                            'NPM' => '',
                            'Nama' => '',
                            'ProdiID' => '',
                            'JenjangID' => '',
                            'TahunMasuk' => '',
                            'Judul' => '',
                        ]);
                    @endphp
                    <tr style="display:none;" id="mahasiswa_{{ $row->ID }}_{{ $nomahasiswa }}">
                        <td class="text-center">{{ ++$nomahasiswa }}.</td>
                        <td>{{ $riw->NPM }}</td>
                        <td>
                            @if(($Update ?? '') == 'YA')
                                <a href="{{ url('mahasiswa/view/' . $riw->IDMhsw) }}">{{ $riw->Nama }}</a>
                            @else
                                {{ $riw->Nama }}
                            @endif
                        </td>
                        <td>{{ get_field($riw->ProdiID, 'programstudi') }}</td>
                        <td>{{ get_field($riw->JenjangID, 'jenjang') }}</td>
                        <td>{{ $riw->TahunMasuk }}</td>
                        <td>{{ $riw->Judul }}</td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-md-12">
            {!! $link ?? '' !!}
        </div>
    </div>
</form>

<script>
function lihatmahasiswa(id,jml){
    for(i=0;i<=jml;i++){
        $("#mahasiswa_"+id+"_"+i).slideToggle();
    }
    var cek = $('#dosen_'+id).attr('class');
    if(cek == 'table-danger')
    {
        $('#dosen_'+id).removeClass('table-danger');
        $('.panah'+id).removeClass('mdi-chevron-down');
        $('.panah'+id).addClass('mdi-chevron-right');
    }
    else
    {
        $('#dosen_'+id).addClass('table-danger');
        $('.panah'+id).removeClass('mdi-chevron-right');
        $('.panah'+id).addClass('mdi-chevron-down');
    }
}

if (typeof tablesorter === 'function') {
    tablesorter();
}
</script>

<script src="{{ asset('assets/theme/scripts/responsive-table.js') }}"></script>
