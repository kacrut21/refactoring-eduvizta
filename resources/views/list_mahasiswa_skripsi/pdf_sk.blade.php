<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
<style type="text/css">
    table, td, th{border:none;}
    .datat th{
        border-top: 1px solid black;
        border-bottom: 1px solid black;
        border-left: 0.5px solid black;
        border-right: 0.5px solid black;
    }
    .datat td{
        border-top: 1px solid black;
        border-bottom: 1px solid black;
        border-left: 0.5px solid black;
        border-right: 0.5px solid black;
    }
</style>
@php
    $identitas = DB::table('identitas')->first();
    $prodi = get_id($ProdiID, 'programstudi');
    $jenjang = get_id($prodi->JenjangID, 'jenjang');
@endphp
<table style="margin-top:20px;">
    <tr>
        <td>Lampiran</td>
        <td>:&nbsp;Surat Keputusan Rektor {{ $identitas->SingkatanPT }}</td>
    </tr>
    <tr>
        <td>Nomor</td>
        <td>:&nbsp;{{ $NomorSK }}</td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td>:&nbsp;{{ tgl($TanggalSK,'02') }}</td>
    </tr>
    <tr>
        <td>Perihal</td>
        <td>:&nbsp;Pembimbing Penulisan Skripsi</td>
    </tr>
    <tr>
        <td>&nbsp;</td>
        <td>&nbsp;&nbsp;Program Studi {{ $jenjang->NamaPanjang2 }} ({{ $jenjang->Nama }}) {{ $prodi->Nama }}</td>
    </tr>
</table>
<h5 style="font-weight:thin; text-align:center;">
    JUDUL SKRIPSI DAN DOSEN PEMBIMBING<br>
    PROGRAM STUDI {{ strtoupper($jenjang->NamaPanjang2) }} ({{ strtoupper($jenjang->Nama) }}) {{ strtoupper($prodi->Nama) }}
</h5>

<table width="100%" class="table datat">
    <thead>
        <tr>
            <td style="text-align:center;width: 5%;border-left: 1px solid black;">No</td>
            <td style="text-align:center;width: 20%;">NAMA</td>
            <td style="text-align:center;width: 10%;">NPM</td>
            <td style="text-align:center;width: 45%;">JUDUL</td>
            <td style="text-align:center;width: 20%;">PEMBIMBING</td>
        </tr>
    </thead>
    <tbody>
        @foreach($query as $index => $row)
            @php
                $pembimbingIds = array_values(array_filter(explode(',', (string) $row->PembimbingSkripsi), fn ($value) => $value !== '' && $value !== '-'));
                $pembimbingId = $pembimbingIds[0] ?? null;
                $dos = $pembimbingId ? ($pembimbing[$pembimbingId] ?? null) : null;
            @endphp
        <tr>
            <td style="text-align:center;vertical-align:top;">{{ $index + 1 }}</td>
            <td style="width:20%;vertical-align:top;">{{ $row->Nama }}</td>
            <td style="width:10%;vertical-align:top;">{{ $row->NPM }}</td>
            <td style="width:45%;vertical-align:top;">{{ $row->Judul }}</td>
            <td style="width:20%;vertical-align:top;">{{ $dos ? trim(($dos->Title ? $dos->Title . ' ' : '') . $dos->Nama . ($dos->Gelar ? ' ' . $dos->Gelar : '')) : '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
