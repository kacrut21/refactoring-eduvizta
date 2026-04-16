<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
</head>
<body>
{!! cetak_header() !!}
<h5>{{ strtoupper(__('pengumuman.slog')) }}</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th>{{ __('pengumuman.perihal') }}</th>
        <th>{{ __('pengumuman.Nama') }}</th>
        <th>{{ __('pengumuman.keterangan') }}</th>
        <th>{{ __('pengumuman.TabelUserID') }}</th>
        <th>{{ __('pengumuman.Tanggal') }}</th>
        <th>{{ __('pengumuman.TanggalExpire') }}</th>
        <th>{{ __('pengumuman.File') }}</th>
    </tr>
    @foreach($query as $row)
        <tr class="pengumuman_{{ $row->ID }}">
            <td class="no">{{ $loop->iteration }}.</td>
            <td>{{ $row->perihal ?? '' }}</td>
            <td>{{ $row->Nama ?? '' }}</td>
            <td>{{ $row->keterangan ?? '' }}</td>
            <td>{{ get_field($row->TabelUserID, 'tipeuser') }}</td>
            <td>{{ $row->Tanggal ?? '' }}</td>
            <td>{{ $row->TanggalExpire ?? '' }}</td>
            <td>{{ $row->File ?? '' }}</td>
        </tr>
    @endforeach
</table>
</body>
</html>
