<h5><center>{{ strtoupper(__('agama.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th colspan="7">{{ __('agama.Nama') }}</th>
    </tr>
    @php $no = 0; @endphp
    @foreach($query as $row)
        <tr class="agama_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td colspan="7">{{ $row->Nama ?? '' }}</td>
        </tr>
    @endforeach
</table>