<!DOCTYPE html>
<html>
<head>
	<title>Data Alumni</title>
	<style>
		body { font-family: sans-serif; font-size: 10px; }
		table { width: 100%; border-collapse: collapse; }
		th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
		th { background-color: #f2f2f2; }
		.text-center { text-align: center; }
	</style>
</head>
<body>
	<h2 class="text-center">DATA ALUMNI</h2>
	<table>
		<thead>
			<tr>
				<th width="5%" class="text-center">No.</th>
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
					<td class="text-center">{{ $no++ }}.</td>
					<td>{{ $row->Nama ?? '' }}</td>
					<td>{{ $row->NPM ?? '' }}</td>
					<td class="text-center">{{ $row->TahunMasuk ?? '' }}</td>
					<td>{{ get_field($row->ProgramID ?? '', 'program') }}</td>
					<td>{{ get_field($row->ProdiID ?? '', 'programstudi') }}</td>
					<td>{{ get_field($row->JenjangID ?? '', 'jenjang') }}</td>
					<td>{{ get_field($row->StatusMhswID ?? '', 'statusmahasiswa') }}</td>
				</tr>
			@endforeach
		</tbody>
	</table>
</body>
</html>
