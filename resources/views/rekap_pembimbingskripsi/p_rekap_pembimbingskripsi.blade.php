<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />
<page backtop="33mm" backbottom="0mm" backleft="0mm" backright="0mm">
    <page_header>
        {!! cetak_header() !!}
    </page_header>

<h5>Rekap Pembimbing Skripsi</h5>
<table>
    <tr>
        <th colspan="7" align="center">Pembimbing Skripsi</th>
    </tr>
    <tr>
        <th class="no">No.</th>
        <th style="width:15%;">NIM</th>
        <th style="width:26%">Nama Lengkap</th>
        <th style="width:20%">Prodi</th>
        <th style="width:7%">Jenjang</th>
        <th style="width:7%">Tahun Masuk</th>
        <th style="width:20%">Judul Proposal</th>
    </tr>
</table>
@php $a = 0; @endphp
@foreach(($query ?? []) as $row)
    @php
        $row = (object) ((array) $row + [
            'ID' => '',
            'Title' => '',
            'Nama' => '',
            'Gelar' => '',
        ]);
        ++$a;
        $sqlmahasiswa = $list_mahasiswa[$row->ID] ?? [];
    @endphp
    @if($a >= 37)
        {!! cetak_header() !!}
        <table>
            <tr>
                <th colspan="7" align="center">Pembimbing Skripsi</th>
            </tr>
            <tr>
                <th class="no">No.</th>
                <th style="width:15%;">NIM</th>
                <th style="width:26%">Nama Lengkap</th>
                <th style="width:20%">Prodi</th>
                <th style="width:7%">Jenjang</th>
                <th style="width:7%">Tahun Masuk</th>
                <th style="width:20%">Judul Proposal</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="pembimbing_{{ $row->ID }}">
            <td class="center" colspan="7" align="center">{{ ($row->Title ? $row->Title . ' ' : '') . $row->Nama . ($row->Gelar ? ', ' . $row->Gelar : '') }}</td>
        </tr>
        @if(count($sqlmahasiswa) <= 0)
            <tr>
                <td align="center" colspan="7" style="width:99%;"><b>Tidak ada mahasiswa yang dibimbing</b></td>
            </tr>
        @endif
        @php $nomahasiswa = 0; @endphp
        @foreach($sqlmahasiswa as $riw)
            @php
                $riw = (object) ((array) $riw + [
                    'IDMhsw' => '',
                    'NPM' => '',
                    'Nama' => '',
                    'ProdiID' => '',
                    'JenjangID' => '',
                    'TahunMasuk' => '',
                    'Judul' => '',
                ]);
            @endphp
            <tr class="mahasiswa_{{ $riw->IDMhsw }}">
                <td class="no">{{ ++$nomahasiswa }}.</td>
                <td style="width:15%;">{{ $riw->NPM }}</td>
                <td style="width:26%;">
                    @if(($Update ?? '') == 'YA')
                        <a href="{{ url('mahasiswa/view/' . $riw->IDMhsw) }}">{{ $riw->Nama }}</a>
                    @else
                        {{ $riw->Nama }}
                    @endif
                </td>
                <td style="width:20%;">{{ get_field($riw->ProdiID, 'programstudi') }}</td>
                <td style="width:7%;">{{ get_field($riw->JenjangID, 'jenjang') }}</td>
                <td style="width:7%;">{{ $riw->TahunMasuk }}</td>
                <td style="width:20%;">{{ $riw->Judul }}</td>
            </tr>
        @endforeach
    </table>
@endforeach
</page>
