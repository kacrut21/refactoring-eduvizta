<h5><center>{{ strtoupper(__('fakultas.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>{{ __('fakultas.FakultasID') }}</th>
        <th>{{ __('fakultas.Nama') }}</th>
        <th>{{ __('fakultas.Dekan') }}</th>
        <th>Ketua</th>
    </tr>
@foreach($query as $row)
    <tr class="fakultas_{{ $row->ID }}">
        <td class="no">{{ $loop->iteration }}.</td>
        <td style="text-align:center">{{ $row->FakultasID ?? '' }}</td>
        <td>{{ $row->Nama ?? '' }}</td>
        <td>{{ $row->DekanLabel ?? '' }}</td>
        <td></td>
    </tr>
@endforeach
</table>
