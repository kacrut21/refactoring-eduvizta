<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}
<h5>{{ strtoupper(__('jenissekolah.slog')) }}</h5>
<table>
    <tr>
        <th class="no">No.</th>
        <th style="width:10%;text-align:center">{{ __('jenissekolah.KdJenSekolah') }}</th>
        <th style="width:85%;text-align:center">{{ __('jenissekolah.Nama') }}</th>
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
                <th style="width:10%;text-align:center">{{ __('jenissekolah.KdJenSekolah') }}</th>
                <th style="width:85%;">{{ __('jenissekolah.Nama') }}</th>
            </tr>
        </table>
        @php $a = 0; @endphp
    @endif
    <table>
        <tr class="jenissekolah_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:10%;text-align:center">{{ $row->KdJenSekolah ?? '' }}</td>
            <td style="width:85%;">{{ $row->Nama ?? '' }}</td>
        </tr>
    </table>
@endforeach
