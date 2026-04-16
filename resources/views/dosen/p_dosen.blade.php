<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />

<style>
    body {
        font-family: Arial, sans-serif;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid #000;
        padding: 5px;
        font-size: 10pt;
    }
    th {
        background-color: #f2f2f2;
    }
    .text-center {
        text-align: center;
    }
    .text-left {
        text-align: left;
    }
    .header {
        text-align: center;
        margin-bottom: 20px;
    }
</style>

<div class="header">
    {!! cetak_header() !!}
    <h4 style="text-align:center;">
        {{ strtoupper(__('dosen.slog')) }}<br>
        @if($ProdiID ?? '')
            PROGRAM STUDI {{ ucwords(strtoupper(get_field($ProdiID ?? '','programstudi'))) }}
        @endif
    </h4>
</div>

<table>
    <thead>
        <tr>
            <th style="width:3%;" class="text-center">No.</th>
            <th style="width:8%;" class="text-center">{{ __('dosen.NIP') }}</th>
            <th style="width:11%;" class="text-center">{{ __('dosen.NIDN') }}</th>
            <th style="width:11%;" class="text-center">NUPTK</th>
            <th style="width:20%;" class="text-center">{{ __('dosen.Nama') }}</th>
            <th style="width:3%;" class="text-center">L/P</th>
            <th style="width:8%;" class="text-center">{{ __('dosen.Jabatan') }}</th>
            <th style="width:10%;" class="text-center">{{ __('dosen.HP') }}</th>
            <th style="width:14%;" class="text-center">{{ __('dosen.Email') }}</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @forelse($query as $row)
            <tr>
                <td class="text-center">{{ ++$no }}.</td>
                <td class="text-center">{{ $row->NIP ?? '' }}</td>
                <td class="text-center">{{ $row->NIDN ?? '' }}</td>
                <td class="text-center">{{ $row->NUPTK ?? '' }}</td>
                <td>{{ $row->Title ?? '' }} {{ $row->Nama ?? '' }} {{ $row->Gelar ?? '' }}</td>
                <td class="text-center">{{ $row->Kelamin ?? '' }}</td>
                <td class="text-left">{{ get_field($row->JabatanID ?? '', 'jabatan') }}</td>
                <td class="text-center">{{ $row->HP ?? '' }}</td>
                <td class="text-center">{{ $row->Email ?? '' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">Belum ada data</td>
            </tr>
        @endforelse
    </tbody>
</table>
