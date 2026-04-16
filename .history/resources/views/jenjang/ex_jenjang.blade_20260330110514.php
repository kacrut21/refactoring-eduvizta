<h5><center>{{ strtoupper(__('jenjang.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>{{ __('jenjang.JenjangID') }}</th>
        <th colspan="6">{{ __('jenjang.Nama') }}</th>
    </tr>
@foreach($query as $row)
    <tr class="jenjang_{{ $row->ID }}">
        <td class="no">{{ $loop->iteration }}.</td>
        <td style="text-align:center">{{ $row->JenjangID ?? '' }}</td>
        <td colspan="6">{{ $row->Nama ?? '' }}</td>
    </tr>
@endforeach
</table>
