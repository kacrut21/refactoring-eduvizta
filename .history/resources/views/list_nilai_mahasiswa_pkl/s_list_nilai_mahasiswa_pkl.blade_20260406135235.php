@php
    $moduleSegment = request()->segment(1) ?: 'c_list_nilai_mahasiswa_pkl';
    $no = $offset;
    $i = 0;
    $jumlah = count($query);
    $prodi = [];
    $program = [];
    $jenjang = [];
    $dos = [];
    $colspan = $Update == 'YA' ? 11 : 10;
@endphp

<p>{!! $total_row !!}</p>

<div class="row">
    <input type="hidden" id="offset" name="offset" class="offset" value="{{ $offset }}">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered tablesorter">
            <thead class="bg-info text-white">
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
                    <th class="text-center" width="13%">NPM</th>
                    <th class="text-center" width="20%">Nama</th>
                    <th class="text-center" width="20%">Tempat PKL</th>
                    <th class="text-center" width="20%">Pembimbing</th>
                    <th class="text-center" width="10%">Program</th>
                    <th class="text-center" width="15%">Prodi</th>
                    <th style="width:15%">Nilai Akhir</th>
                    <th style="width:15%">Nilai Huruf</th>
                    <th class="text-center" width="10%">Validasi Dosen</th>
                    <th class="text-center" width="10%">Publish Ke Mahasiswa</th>
                </tr>
            </thead>
            <tbody>
                @if($jumlah > 0)
                    @foreach($query as $row)
                        @php
                            if (!isset($prodi[$row->ProdiID])) {
                                $prodi[$row->ProdiID] = get_field($row->ProdiID, 'programstudi');
                            }
                            if (!isset($program[$row->ProgramID])) {
                                $program[$row->ProgramID] = get_field($row->ProgramID, 'program');
                            }
                            if (!isset($jenjang[$row->JenjangID])) {
                                $jenjang[$row->JenjangID] = get_field($row->JenjangID, 'jenjang');
                            }
                            if (!isset($dos[$row->PembimbingPKL])) {
                                $dos[$row->PembimbingPKL] = get_field($row->PembimbingPKL, 'dosen');
                            }
                        @endphp
                        <tr class="mahasiswa_{{ $row->ID }}">
                            @if($Update == 'YA')
                                @if($row->Validasi == 1)
                                    <td>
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
                            <td class="text-center">{{ ++$no }}.</td>
                            <td class="text-center">{{ $row->NIM }}</td>
                            <td>{{ $row->NamaLengkap }}</td>
                            <td>{{ $row->NamaIndustri }}</td>
                            <td class="left">{{ $dos[$row->PembimbingPKL] ?? '' }}</td>
                            <td class="left">{{ $program[$row->ProgramID] ?? '' }}</td>
                            <td class="left">{{ $jenjang[$row->JenjangID] ?? '' }} | {{ $prodi[$row->ProdiID] ?? '' }}</td>
                            <td style="text-align:center;">{{ $row->NilaiPKLID ? $row->NilaiAkhir : '-' }}</td>
                            <td style="text-align:center;">{{ $row->NilaiPKLID ? $row->NilaiHuruf : '-' }}</td>
                            <td style="text-align:center;">
                                @if($row->Validasi == 1)
                                    <label class="badge badge-success">Sudah Divalidasi</label>
                                @else
                                    <label class="badge badge-secondary">Belum</label>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                @if($row->Publish == 1)
                                    <label class="badge badge-success">Sudah</label>
                                @else
                                    <label class="badge badge-secondary">Belum</label>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ $colspan }}" class="text-center"><strong>Maaf Data Tidak Ditemukan !</strong></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>

    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<script>
tablesorter();

function show_btnDelete() {
    i = 0;
    hasil = false;
    while (document.getElementsByName('checkID[]').length > i) {
        var checkname = document.getElementById('checkID' + i).checked;

        if (checkname == true) {
            hasil = true;
        }
        i++;
    }
    if (hasil == true) {
        $('#btn_publish_ke_mahasiswa').removeAttr('disabled');
        $('#btn_publish_ke_mahasiswa').removeAttr('title');
        $('#btn_unpublish_ke_mahasiswa').removeAttr('disabled');
        $('#btn_unpublish_ke_mahasiswa').removeAttr('title');
    } else {
        $('#btn_publish_ke_mahasiswa').attr('disabled', 'disabled');
        $('#btn_publish_ke_mahasiswa').attr('title', 'Pilih dahulu data yang akan di setujui semua');
        $('#btn_unpublish_ke_mahasiswa').attr('disabled', 'disabled');
        $('#btn_unpublish_ke_mahasiswa').attr('title', 'Pilih dahulu data yang akan di batalkan semua');
    }
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function() {
    if (this.checked == true) {
        $(this).parents('tr').addClass('table-danger');
    } else {
        $(this).parents('tr').removeClass('table-danger');
    }
});
</script>