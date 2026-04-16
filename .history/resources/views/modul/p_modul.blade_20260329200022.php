<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}

<h5>DAFTAR DATA MODUL</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:18%;" align="center">Icon</th>
        <th style="width:18%;" align="center">Grup Modul</th>
        <th style="width:16%;" align="center">Nama</th>
        <th style="width:18%;" align="center">Script</th>
        <th style="width:8%;" align="center">Urut</th>
        <th style="width:12%;" align="center">Author</th>
        <th style="width:10%;" align="center">Keyword</th>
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
                <th style="width:18%;">Icon</th>
                <th style="width:18%;">Grup Modul</th>
                <th style="width:16%;">Nama</th>
                <th style="width:18%;">Script</th>
                <th style="width:8%;">Urut</th>
                <th style="width:12%;">Author</th>
                <th style="width:10%;">Keyword</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="modul_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:18%;">{{ $row->Icon ?? '' }}</td>
            <td style="width:18%;">{{ trim(($row->NamaMaster ?? '') . ' - ' . ($row->NamaGroup ?? ''), ' -') }}</td>
            <td style="width:16%;">{{ $row->Nama ?? '' }}</td>
            <td style="width:18%;">{{ $row->Script ?? '' }}</td>
            <td style="width:8%;">{{ $row->Urut ?? '' }}</td>
            <td style="width:12%;">{{ $row->Author ?? '' }}</td>
            <td style="width:10%;">{{ $row->Keyword ?? '' }}</td>
        </tr>
    </table>
@endforeach
