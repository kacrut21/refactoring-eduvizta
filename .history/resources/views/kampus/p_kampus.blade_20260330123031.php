@php $no = 0; $a = 0; @endphp
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
</head>
<body>
{!! cetak_header() !!}
<h5>{{ strtoupper(__('kampus.slog')) }}</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:20%;text-align:center">{{ __('kampus.Nama') }}</th>
        <th style="width:35%;text-align:center">{{ __('kampus.Alamat') }}</th>
        <th style="width:13%;text-align:center">{{ __('kampus.Kota') }}</th>
        <th style="width:13%;text-align:center">{{ __('kampus.Telepon') }}</th>
        <th style="width:14%;text-align:center">{{ __('kampus.Fax') }}</th>
    </tr>
</table>
@foreach($query as $row)
    @php $a++; @endphp
    @if($a >= 37)
        {!! cetak_header() !!}
        <table>
            <tr>
                <th class="no">No.</th>
                <th style="width:20%;text-align:center">{{ __('kampus.Nama') }}</th>
                <th style="width:35%;text-align:center">{{ __('kampus.Alamat') }}</th>
                <th style="width:13%;text-align:center">{{ __('kampus.Kota') }}</th>
                <th style="width:13%;text-align:center">{{ __('kampus.Telepon') }}</th>
                <th style="width:14%;text-align:center">{{ __('kampus.Fax') }}</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="kampus_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:20%;">{{ $row->Nama ?? '' }}</td>
            <td style="width:35%;">{{ $row->Alamat ?? '' }}</td>
            <td style="width:13%;">{{ $row->Kota ?? '' }}</td>
            <td style="width:13%;">{{ $row->Telepon ?? '' }}</td>
            <td style="width:14%;">{{ $row->Fax ?? '' }}</td>
        </tr>
    </table>
@endforeach
</body>
</html>
