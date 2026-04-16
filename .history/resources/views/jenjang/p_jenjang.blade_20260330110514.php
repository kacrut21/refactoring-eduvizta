@php $no = 0; $a = 0; @endphp
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
</head>
<body>
{!! cetak_header() !!}
<h5>{{ strtoupper(__('jenjang.slog')) }}</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:10%;text-align:center">{{ __('jenjang.JenjangID') }}</th>
        <th style="width:85%;text-align:center">{{ __('jenjang.Nama') }}</th>
    </tr>
</table>
@foreach($query as $row)
    @php $a++; @endphp
    @if($a >= 37)
        {!! cetak_header() !!}
        <table>
            <tr>
                <th class="no">No.</th>
                <th style="width:10%;text-align:center">{{ __('jenjang.JenjangID') }}</th>
                <th style="width:85%;text-align:center">{{ __('jenjang.Nama') }}</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="jenjang_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:10%;text-align:center">{{ $row->JenjangID ?? '' }}</td>
            <td style="width:85%;">{{ $row->Nama ?? '' }}</td>
        </tr>
    </table>
@endforeach
</body>
</html>
