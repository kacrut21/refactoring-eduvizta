<h5><center>{{ strtoupper(__('jenissekolah.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>{{ __('jenissekolah.KdJenSekolah') }}</th>
        <th colspan="7">{{ __('jenissekolah.Nama') }}</th>
    </tr>
    @php $no = 0; @endphp
    @foreach($query as $row)
        <tr class="jenissekolah_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td>{{ $row->KdJenSekolah ?? '' }}</td>
            <td colspan="7">{{ $row->Nama ?? '' }}</td>
        </tr>
    @endforeach
</table>
