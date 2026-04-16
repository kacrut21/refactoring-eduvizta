<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />
{!! cetak_header() !!}
<h5>{{ strtoupper('data draft pembimbing') }}</h5>
<table>
	<tr>
		<th class="no">No.</th>
		<th style="width:45%;text-align:center">Nama</th>
        <th style="width:25%;text-align:center">NIP / NIDN</th>
        <th style="width:20%;text-align:center">Approve</th>
	</tr>
</table>
@php $no = 0; $a = 0; @endphp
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
		$a++;
	@endphp
	@if($a >= 37)
		{!! cetak_header() !!}
		<table>
			<tr>
				<th class="no">No.</th>
				<th style="width:45%;text-align:center">Nama</th>
				<th style="width:25%;text-align:center">NIP / NIDN</th>
				<th style="width:20%;text-align:center">Approve</th>
			</tr>
		</table>
		@php $a = 0; @endphp
	@endif
	<table>
		<tr class="statusdosen_{{ $row->ID }}">
			<td class="no">{{ ++$no }}.</td>
			<td style="width:45%;">{{ $row->nama_dosen !== '' ? $row->nama_dosen : $row->Nama }}</td>
			<td style="width:25%;text-align:center">{{ $row->nip_dosen }} / {{ $row->nidn_dosen }}</td>
			<td style="width:20%;text-align:center">{{ ($row->approval ?? 0) == 1 ? 'Approved' : 'Belum Approved' }}</td>
		</tr>
	</table>
@endforeach
