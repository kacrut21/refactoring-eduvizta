<h5><center>{{ strtoupper(__('program.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>{{ __('program.ProgramID') }}</th>
        <th colspan="6">{{ __('program.Nama') }}</th>
    </tr>
@php $no = 0; @endphp
@foreach($query as $row)
    <tr class="program_{{ $row->ID }}">
        <td class="no">{{ ++$no }}.</td>
        <td style="text-align:center">{{ $row->ProgramID ?? '' }}</td>
        <td colspan="6">{{ $row->Nama ?? '' }}</td>
    </tr>
@endforeach
</table>
