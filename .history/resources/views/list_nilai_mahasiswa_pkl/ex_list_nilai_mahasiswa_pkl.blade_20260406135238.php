<style>
td {
    mso-number-format: "\@";
}
</style>
<h5><center>List Nilai Mahasiswa PKL<br /></center></h5>

@php
    $no = $offset ?? 0;
    $jumlah = count($query);
    $prodi = [];
    $program = [];
    $jenjang = [];
    $dos = [];
@endphp

<table border="1" cellspacing="0" cellpadding="0" style="width: 100%;">
    <thead>
        <tr>
            <th class="center" width="2%">No.</th>
            <th class="center" width="13%">NPM</th>
            <th class="center" width="20%">Nama</th>
            <th class="center" width="20%">Tempat PKL</th>
            <th class="center" width="20%">Pembimbing</th>
            <th class="center" width="10%">Program</th>
            <th class="center" width="15%">Prodi</th>
            <th style="width:15%">Nilai Akhir</th>
            <th style="width:15%">Nilai Huruf</th>
            <th class="center" width="10%">Status Validasi</th>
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
                    <td class="center">{{ ++$no }}.</td>
                    <td class="center">{{ $row->NIM }}</td>
                    <td>{{ $row->NamaLengkap }}</td>
                    <td>{{ $row->NamaIndustri }}</td>
                    <td class="left">{{ $dos[$row->PembimbingPKL] ?? '' }}</td>
                    <td class="left">{{ $program[$row->ProgramID] ?? '' }}</td>
                    <td class="left">{{ $jenjang[$row->JenjangID] ?? '' }} | {{ $prodi[$row->ProdiID] ?? '' }}</td>
                    <td style="text-align:center;">{{ $row->NilaiPKLID ? $row->NilaiAkhir : '-' }}</td>
                    <td style="text-align:center;">{{ $row->NilaiPKLID ? $row->NilaiHuruf : '-' }}</td>
                    <td style="text-align:center;">
                        @if($row->Validasi == 1)
                            <label class="label" style="background:green;">Sudah Divalidasi</label>
                        @else
                            <label class="label label-default">Belum</label>
                        @endif
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="10" class="center"><strong>Maaf Data Tidak Ditemukan !</strong></td>
            </tr>
        @endif
    </tbody>
</table>