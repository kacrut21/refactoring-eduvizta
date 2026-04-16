<h3>Daftar Mahasiswa Yang Dibimbing</h3>
<div class="table-responsive">
	<table class="table table-bordered" id="dataTable1">
	<thead class="bg-primary text-white">
			<th width="1%" class="text-center">No.</th>
			<th width="10%" class="text-center">NIM</th>
			<th width="27%" class="text-center">Nama</th>
			<th width="10%" class="text-center">Angkatan</th>
			<th width="5%" class="text-center">Keterangan</th>
		</thead>
	<tbody>
	@php $no = 0; @endphp
	@foreach(($query ?? []) as $row)
		@php
			$row = (object) ((array) $row + [
				'MhswID' => '',
				'NPM' => '',
				'Nama' => '',
				'TahunMasuk' => '',
			]);
			$tahunid = $TahunID ?? '';
			$app1 = \Illuminate\Support\Facades\DB::table('rencanastudi')
				->where('TahunID', $tahunid)
				->where('MhswID', $row->MhswID)
				->count();

			if ($app1 > 0) {
				$app2 = \Illuminate\Support\Facades\DB::table('rencanastudi')
					->where('TahunID', $tahunid)
					->where('MhswID', $row->MhswID)
					->where('approval', '!=', '2')
					->count();

				if ($app1 == $app2) {
					$ss = "<label class='badge badge-danger'>Belum disetujui.</label>";
				} else {
					$app3 = \Illuminate\Support\Facades\DB::table('rencanastudi')
						->where('TahunID', $tahunid)
						->where('MhswID', $row->MhswID)
						->where(function ($query) {
							$query->where('approval', '2')
								->orWhere('approval', '3');
						})
						->count();

					if ($app3 == $app1) {
						$ss = "<label class='badge badge-success'>Lengkap.</label>";
					} else {
						$ss = "<label class='badge badge-warning'>Belum lengkap.</label>";
					}
				}
			} else {
				$ss = "<label class='badge badge-secondary'>Belum isi.</label>";
			}
		@endphp
		<tr>
			<td class="text-center">{{ ++$no }}</td>
			<td class="text-center">{{ $row->NPM }}</td>
			<td>{{ $row->Nama }}</td>
			<td>{{ $row->TahunMasuk }}</td>
			<td class="text-center">{!! $ss !!}</td>
		</tr>
	@endforeach
	@if(count($query ?? []) == 0)
		<tr>
			<td colspan="9" class="text-center">Maaf anda tidak memiliki mahasiswa yang di bimbing</td>
		</tr>
	@endif
		</tbody>
	</table>
</div>
