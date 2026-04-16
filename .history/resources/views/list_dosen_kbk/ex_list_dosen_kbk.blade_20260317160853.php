<h5><center>{{ strtoupper('DATA DOSEN KBK') }}</center></h5>
<table border="1">
	<thead>
        <tr>
		<th class="no">No.</th>
		<th class="text-center" style="width:50%;">Nama</th>
		<th class="text-center" style="width:25%;">NIP</th>
		<th class="text-center" style="width:20%;">Jenis Kelamin</th>
	</tr>
    </thead>
<tbody>
@php $no = 0; @endphp
@foreach(($query ?? []) as $row)
	@php
		$row = (object) ((array) $row + [
			'ID' => '',
			'Title' => '',
			'Nama' => '',
			'Gelar' => '',
			'NIP' => '',
			'Kelamin' => '',
		]);
	@endphp
	<tr class="kbk_{{ $row->ID }}">
		<td class="no">{{ ++$no }}.</td>
        <td>{{ $row->Title }} {{ $row->Nama }}{{ $row->Gelar ? ', ' . $row->Gelar : '' }}</td>
		<td>{{ $row->NIP }}</td>
		<td>{{ $row->Kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
	</tr>
@endforeach
</tbody>
</table>
