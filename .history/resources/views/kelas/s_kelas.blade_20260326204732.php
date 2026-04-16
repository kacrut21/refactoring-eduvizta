<p>{!! $total_row !!}</p>
<form id="f_delete_kelas" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
	<table class="table table-bordered mb-0 table-hover tablesorter">
		<thead class="bg-primary text-white">
			<tr>
				@if($Delete == 'YA')
				<th>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_kelas')); show_btnDelete();">
						<label for="checkAll"></label>
					</div>
				</th>
				@endif
				<th class="text-center" width="2%">No.</th>
				<th class="text-center" width="15%">{{ __('kelas.KodeDikti') }}</th>
				<th width="30%">{{ __('kelas.Nama') }}</th>
				<th width="30%">{{ __('kelas.programstudi') }}</th>
				<th width="20%">Program</th>
			</tr>
		</thead>
		<tbody>
		@php $no = $offset; $i = 0; @endphp
		@foreach($query as $row)
			<tr class="kelas_{{ $row->ID }}">
				@if($Delete == 'YA')
				<td>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
						<label for="checkID{{ $i }}"></label>
					</div>
					@php $i++; @endphp
				</td>
				@endif
				<td class="text-center">{{ ++$no }}.</td>
				<td class="text-center">{{ $row->KodeDikti ?? '' }}</td>
				<td>
					@if($Update == 'YA')
						<a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->Nama ?? '' }}</a>
					@else
						{{ $row->Nama ?? '' }}
					@endif
				</td>
				<td>{{ get_field($row->ProdiID, 'programstudi') }}</td>
				<td>{{ get_field($row->ProgramID, 'program') }}</td>
			</tr>
		@endforeach
		</tbody>
	</table>

	<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="hapus">Konfirmasi Penghapusan</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">
					<p>Apakah Anda yakin ingin menghapus data yang dipilih?</p>
					<p class="data_name"></p>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-danger waves-effect">Ya, Hapus!</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">Tutup</button>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		{!! $link !!}
	</div>
</div>
</form>
