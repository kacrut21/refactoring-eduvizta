<table>
	<thead>
		<tr>
			<th width="5%">No.</th>
			<th>Nama</th>
			<th>NPM</th>
			<th>Tahun Masuk</th>
			<th>Program</th>
			<th>Prodi</th>
			<th>Jenjang</th>
			<th>Status</th>
		</tr>
	</thead>
	<tbody>
		@php $no = 1; @endphp
		@foreach ($query as $row)
            @php $row = (object) $row; @endphp
			<tr>
				<td>{{ $no++ }}.</td>
				<td>{{ $row->Nama ?? '' }}</td>
				<td>{{ $row->NPM ?? '' }}</td>
				<td>{{ $row->TahunMasuk ?? '' }}</td>
				<td>{{ get_field($row->ProgramID ?? '', 'program') }}</td>
				<td>{{ get_field($row->ProdiID ?? '', 'programstudi') }}</td>
				<td>{{ get_field($row->JenjangID ?? '', 'jenjang') }}</td>
				<td>{{ get_field($row->StatusMhswID ?? '', 'statusmahasiswa') }}</td>
			</tr>
		@endforeach
	</tbody>
</table>
