<h5><center>{{ strtoupper(__('pengumuman.slog')) }}</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>{{ __('pengumuman.perihal') }}</th>
        <th>{{ __('pengumuman.keterangan') }}</th>
        <th>{{ __('pengumuman.Tanggal') }}</th>
        <th>{{ __('pengumuman.TanggalExpire') }}</th>
        <th>{{ __('pengumuman.File') }}</th>
        <th>{{ __('pengumuman.TabelUserID') }}</th>
        <th>{{ __('pengumuman.EntityID') }}</th>
        <th>{{ __('pengumuman.Nama') }}</th>
    </tr>
@foreach($query as $row)
    <tr class="pengumuman_{{ $row->ID }}">
        <td class="no">{{ $loop->iteration }}.</td>
        <td>{{ $row->perihal ?? '' }}</td>
        <td>{{ $row->keterangan ?? '' }}</td>
        <td>{{ $row->Tanggal ?? '' }}</td>
        <td>{{ $row->TanggalExpire ?? '' }}</td>
        <td>{{ $row->File ?? '' }}</td>
        <td>{{ $row->TabelUserID ?? '' }}</td>
        <td>{{ $row->EntityID ?? '' }}</td>
        <td>{{ $row->Nama ?? '' }}</td>
    </tr>
@endforeach
</table>
