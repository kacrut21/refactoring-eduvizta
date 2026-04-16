<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}
<h5>{{ strtoupper(__('program.slog')) }}</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:5%;text-align:center">{{ __('program.ProgramID') }}</th>
        <th style="width:90%;text-align:center">{{ __('program.Nama') }}</th>
    </tr>
</table>
@php $no = 0; $a = 0; @endphp
@foreach($query as $row)
    @php $a++; @endphp
    @if($a >= 37)
        {!! cetak_header() !!}
        <table>
            <tr>
                <th class="no">No.</th>
                <th style="width:5%;text-align:center">{{ __('program.ProgramID') }}</th>
                <th style="width:90%;text-align:center">{{ __('program.Nama') }}</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="program_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:5%;text-align:center">{{ $row->ProgramID ?? '' }}</td>
            <td style="width:90%;">{{ $row->Nama ?? '' }}</td>
        </tr>
    </table>
@endforeach
