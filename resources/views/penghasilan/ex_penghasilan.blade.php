<h5><center>{{ strtoupper(__('penghasilan.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th colspan="7">{{ __('penghasilan.Nama') }}</th>
    </tr>
@php $no = 0; @endphp
@foreach($query as $row)
    <tr class="penghasilan_{{ $row->ID }}">
        <td class="no">{{ ++$no }}.</td>
        <td colspan="7">{{ $row->Nama ?? '' }}</td>
    </tr>
@endforeach
</table>
