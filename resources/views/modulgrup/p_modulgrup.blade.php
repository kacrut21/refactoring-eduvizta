<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}
<h5>DAFTAR DATA MODUL GRUP</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:31%;">Nama</th>
        <th style="width:31%;">Ikon</th>
        <th style="width:33%;">Urut</th>
    </tr>
</table>
@php $no = 0; $a = 0; @endphp
@foreach($query as $row)
    @php $a++; @endphp
    @if($a >= 37)
        {!! cetak_header() !!}
        <h5>DAFTAR DATA MODUL GRUP</h5>
        <table>
            <tr>
                <th class="no">No.</th>
                <th style="width:31%;">Nama</th>
                <th style="width:31%;">Ikon</th>
                <th style="width:33%;">Urut</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="modulgrup_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:31%;">{{ $row->Nama ?? '' }}</td>
            <td style="width:31%;">{{ $row->Ikon ?? '' }}</td>
            <td style="width:33%;">{{ $row->Urut ?? '' }}</td>
        </tr>
    </table>
@endforeach
