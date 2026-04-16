<h5><center>{{ strtoupper('data draft pembimbing') }}</center></h5>
<table border="1">
	<tr>
		<th class="no">No.</th>
		<th>Nama</th>
        <th>NIP / NIDN</th>
        <th>Approve</th>
	</tr>
@php $no = 0; @endphp
@foreach(($query ?? []) as $row)
	@php
		$row = (object) ((array) $row + [
			'ID' => '',
			'Nama' => '',
			'nama_dosen' => '',
			'nip_dosen' => '',
			'nidn_dosen' => '',
			'approval' => 0,
		]);
	@endphp
	<tr class="statusdosen_{{ $row->ID }}">
		<td class="no">{{ ++$no }}.</td>
		<td>{{ $row->nama_dosen !== '' ? $row->nama_dosen : $row->Nama }}</td>
        <td style="text-align:center">{{ $row->nip_dosen }} / {{ $row->nidn_dosen }}</td>
        <td style="text-align:center">{{ ($row->approval ?? 0) == 1 ? 'Approved' : 'Belum Approved' }}</td>
	</tr>
@endforeach
</table>
