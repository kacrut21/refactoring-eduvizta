<p>{!! $total_row ?? '' !!}</p>
<form id="f_delete_pembimbing" action="{{ url('pembimbing/delete') }}">
	<div class="table-responsive">
		<table class="table table-hover table-bordered tablesorter">
			<thead class="bg-primary text-white">
				<tr>
					<th colspan="7">Dosen Wali</th>
				</tr>
				<tr>
					<th class="text-center" width="2%">No.</th>
					<th width="15%">NIM</th>
					<th width="30%">Nama Lengkap</th>
					<th width="25%">Prodi</th>
					<th width="7%">Jenjang</th>
					<th width="7%">Tahun Masuk</th>
				</tr>
			</thead>
			<tbody>
            @php $i = 0; @endphp
            @foreach(($query ?? []) as $row)
				@php
					$row = (object) ((array) $row + [
						'ID' => '',
						'PembimbingID' => '',
						'Nama' => '',
					]);
					$cek_dosen = $list_cek_dosen[$row->PembimbingID] ?? (object) ['Title' => '', 'Nama' => '', 'Gelar' => ''];
					$querymahasiswa = $list_mhsw[$row->PembimbingID] ?? [];
				@endphp
				<tr id="pembimbing_{{ $row->PembimbingID }}">
					<td style="cursor:pointer;" colspan="7" onclick="lihatmahasiswa('{{ $row->PembimbingID }}','{{ count($querymahasiswa) }}')">{{ ++$i . '. ' . ($cek_dosen->Title ?? '') . ' ' . ($cek_dosen->Nama ?? '') . (($cek_dosen->Gelar ?? '') ? ', ' . $cek_dosen->Gelar : '') }}
					 <i class="panah{{ $row->PembimbingID }} mdi mdi-chevron-right float-right"></i>
					</td>
				</tr>
				@php $nomahasiswa = 0; @endphp
				@foreach($querymahasiswa as $riw)
					@php
						$riw = (object) ((array) $riw + [
							'IDMhsw' => '',
							'NPM' => '',
							'Nama' => '',
							'ProdiID' => '',
							'JenjangID' => '',
							'TahunMasuk' => '',
						]);
					@endphp
					<tr style="display:none;background:#FAFAD2;" id="mahasiswa_{{ $row->PembimbingID }}_{{ $nomahasiswa }}">
						<td class="text-center">{{ ++$nomahasiswa }}</td>
						<td class="text-center">{{ $riw->NPM }}</td>
						<td class="text-center">
							@if(($Update ?? '') == 'YA')
							<a href="{{ url('mahasiswa/view/' . $riw->IDMhsw) }}">{{ $riw->Nama }}</a>
							@else
							{{ $riw->Nama }}
							@endif
						</td>
						<td class="text-center">{{ $list_prodi[$riw->ProdiID] ?? '' }}</td>
						<td class="text-center">{{ $list_jenjang[$riw->JenjangID] ?? '' }}</td>
						<td class="text-center">{{ $riw->TahunMasuk }}</td>
					</tr>
				@endforeach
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
function lihatmahasiswa(id,jml){
	for(i=0;i<=jml;i++){
		$("#mahasiswa_"+id+"_"+i).slideToggle();
	}
	var cek = $('#pembimbing_'+id).attr('class');
	if(cek == 'table-danger')
	{
		$('#pembimbing_'+id).removeClass('table-danger');
		$('.panah'+id).removeClass('mdi-chevron-down');
		$('.panah'+id).addClass('mdi-chevron-right');
	}
	else
	{
		$('#pembimbing_'+id).addClass('table-danger');
		$('.panah'+id).removeClass('mdi-chevron-right');
		$('.panah'+id).addClass('mdi-chevron-down');
	}
}

if (typeof tablesorter === 'function') {
	tablesorter();
}
</script>

<script src="{{ asset('assets/theme/scripts/responsive-table.js') }}"></script>
