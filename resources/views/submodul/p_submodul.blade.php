<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}

<h5>DAFTAR DATA SUB MODUL</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:22%;" align="center">Modul</th>
        <th style="width:18%;" align="center">Nama</th>
        <th style="width:20%;" align="center">Script</th>
        <th style="width:8%;" align="center">Urut</th>
        <th style="width:12%;" align="center">Author</th>
        <th style="width:20%;" align="center">Keyword</th>
    </tr>
</table>
@php $no = 0; $a = 0; @endphp
@foreach($query as $row)
    @php $a++; @endphp
    @if($a >= 37)
        {!! cetak_header() !!}
        <table>
            <tr>
                <th class="no">No.</th>
                <th style="width:22%;">Modul</th>
                <th style="width:18%;">Nama</th>
                <th style="width:20%;">Script</th>
                <th style="width:8%;">Urut</th>
                <th style="width:12%;">Author</th>
                <th style="width:20%;">Keyword</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="submodul_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:22%;">{{ trim(($row->NamaMaster ?? '') . ' - ' . ($row->NamaGroup ?? '') . ' - ' . ($row->NamaModul ?? ''), ' -') }}</td>
            <td style="width:18%;">{{ $row->Nama ?? '' }}</td>
            <td style="width:20%;">{{ $row->Script ?? '' }}</td>
            <td style="width:8%;">{{ $row->Urut ?? '' }}</td>
            <td style="width:12%;">{{ $row->Author ?? '' }}</td>
            <td style="width:20%;">{{ $row->Keyword ?? '' }}</td>
        </tr>
    </table>
@endforeach
