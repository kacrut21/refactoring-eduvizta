
<h5>Rekap Data Dosen<br>Program Studi @if($ProdiID ?? ''){{ ucwords(strtoupper(get_field($ProdiID ?? '','programstudi'))) }}@else.........................@endif / Semua Prodi</h5>
<table border="1">
	<tr>
		<th class="no">No.</th>
		<th>{{ __('dosen.NIP') }}</th>
		<th>{{ __('dosen.NIDN') }}</th>
		<th>NUPTK</th>
        <th>{{ __('dosen.KTP') }}</th>
		<th>{{ __('dosen.Nama') }}</th>
		<th>{{ __('dosen.Agama') }}</th>
		<th>{{ __('dosen.JK') }}</th>
		<th>{{ __('dosen.Prodi') }}</th>
		<th>{{ __('dosen.Jabatan') }}</th>
        <th>{{ __('dosen.Golongan') }}</th>
		<th>{{ __('dosen.TMPL') }}</th>
        <th>{{ __('dosen.TGLL') }}</th>
        <th>{{ __('dosen.HP') }}</th>
        <th>{{ __('dosen.Email') }}</th>
    </tr>
    @php $no = 0; @endphp
    @foreach($query as $row)
	<tr class="dosen_{{ $row->ID }}" > 
		<td class="no">{{ ++$no }}.</td>
		<td>{{ $row->NIP ?? '' }}</td>
		<td>{{ $row->NIDN ?? '' }}</td>
		<td>{{ $row->NUPTK ?? '' }}</td>
        <td>{{ $row->KTP ?? '' }}</td>
		<td>{{ $row->Title ?? '' }} {{ $row->Nama ?? '' }} {{ $row->Gelar ?? '' }}</td>
        <td>{{ get_field($row->AgamaID ?? '','agama') }}</td>
        <td>{{ $row->Kelamin ?? '' }}</td>
        <td>{{ get_field($row->ProdiID ?? '','programstudi') }}</td>
        <td>{{ get_field($row->JabatanID ?? '','jabatan') }}</td>
        <td>{{ get_field($row->GolonganID ?? '','golongan') }}</td>
        <td>{{ $row->TempatLahir ?? '' }}</td>
        <td>{{ $row->TanggalLahir ?? '' }}</td>
        <td>{{ $row->HP ?? '' }}</td>
        <td>{{ $row->Email ?? '' }}</td>
    </tr>
    @endforeach
</table>
