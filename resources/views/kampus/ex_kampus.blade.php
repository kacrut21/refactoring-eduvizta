<h5><center>{{ strtoupper(__('kampus.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th style="text-align:center" colspan="2">{{ __('kampus.Nama') }}</th>
        <th style="text-align:center" colspan="2">{{ __('kampus.Alamat') }}</th>
        <th style="text-align:center">{{ __('kampus.Kota') }}</th>
        <th style="text-align:center">{{ __('kampus.Telepon') }}</th>
        <th style="text-align:center">{{ __('kampus.Fax') }}</th>
    </tr>
@foreach($query as $row)
    <tr class="kampus_{{ $row->ID }}">
        <td class="no">{{ $loop->iteration }}.</td>
        <td colspan="2">{{ $row->Nama ?? '' }}</td>
        <td colspan="2">{{ $row->Alamat ?? '' }}</td>
        <td>{{ $row->Kota ?? '' }}</td>
        <td>{{ $row->Telepon ?? '' }}</td>
        <td>{{ $row->Fax ?? '' }}</td>
    </tr>
@endforeach
</table>
