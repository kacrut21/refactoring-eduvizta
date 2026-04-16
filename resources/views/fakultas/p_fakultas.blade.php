<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
</head>
<body>
{!! cetak_header() !!}
<h5>{{ strtoupper(__('fakultas.slog')) }}</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:10%;text-align:center">{{ __('fakultas.FakultasID') }}</th>
        <th style="width:52%;text-align:center">{{ __('fakultas.Nama') }}</th>
        <th class="text-center" style="width:30%;text-align:center">Ketua</th>
    </tr>
    @foreach($query as $row)
        <tr class="fakultas_{{ $row->ID }}">
            <td class="no">{{ $loop->iteration }}.</td>
            <td style="width:10%;text-align:center">{{ $row->FakultasID ?? '' }}</td>
            <td style="width:52%;">{{ $row->Nama ?? '' }}</td>
            <td class="text-center">{{ $row->DekanLabel ?? '' }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
