<p>{!! $total_row ?? '' !!}</p>
<form id="f_delete_dosen_kbk" action="{{ url('list_dosen_kbk/delete') }}">
	<div class="table-responsive">
		<table class="table table-hover table-bordered">
			<thead class="bg-primary text-white">
				<tr>
					<th class="text-center" width="2%">No.</th>
					<th class="text-center" width="30%">Nama</th>
					<th class="text-center" width="15%">NIP</th>
					<th class="text-center" width="10%">Jenis Kelamin</th>
				</tr>
			</thead>
			<tbody>
			@php $no = $offset ?? 0; @endphp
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
				<tr class="dosen_kbk_{{ $row->ID }}">
					<td class="text-center">{{ ++$no }}.</td>
					<td>
						<div class="media">
						<div class="media-body align-self-center ml-2">
							{{ $row->Title }} {{ $row->Nama }}{{ $row->Gelar ? ', ' . $row->Gelar : '' }}
						</div>
						</div>
					</td>
					<td>{{ $row->NIP }}</td>
					<td>{{ $row->Kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
				</tr>
			@endforeach
			</tbody>
		</table>
	</div>

	<div class="row">
		<div class="col-md-12">
			{!! $link ?? '' !!}
		</div>
	</div>
</form>

<script>
if (typeof tablesorter === 'function') {
	tablesorter();
}
</script>
