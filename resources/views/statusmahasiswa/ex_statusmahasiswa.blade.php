<h5><center>{{ strtoupper(__('statusmahasiswa.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>{{ __('statusmahasiswa.KodeDikti') }}</th>
        <th colspan="6">{{ __('statusmahasiswa.Nama') }}</th>
    </tr>
@php $no = 0; @endphp
@foreach($query as $row)
    <tr class="statusmahasiswa_{{ $row->ID }}">
        <td class="no">{{ ++$no }}.</td>
        <td style="text-align:center">{{ $row->KodeDikti ?? '' }}</td>
        <td colspan="6">{{ $row->Nama ?? '' }}</td>
    </tr>
@endforeach
</table>
