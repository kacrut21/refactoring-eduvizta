<p>{!! $total_row ?? '' !!}</p>
<form id="f_delete_pembimbing" action="{{ url('pembimbing/delete') }}">
	@csrf
	<div class="table-responsive">
		<table  class="table table-hover table-bordered">
			<thead class="bg-primary text-white">
				<tr>
				@if(($Delete ?? '') == 'YA')
					<th width="2%">
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_pembimbing')); show_btnDelete();">
							<label for="checkAll"></label>
						</div>
					</th>
				@endif
					<th class="text-center" width="2%">No.</th>
					<th width="39%">{{ __('pembimbing.Nama') }}</th>
					<th width="20%" class="text-center">{{ __('pembimbing.nip_nidn') }}</th>
					<th width="10%">{{ __('pembimbing.Jml') }}</th>
					<th width="7%">{{ __('pembimbing.set_dosen_wali') }}</th>
					<th width="7%">{{ __('pembimbing.status_bimbingan') }}</th>
				</tr>
			</thead>
			<tbody>
			@php $no = $offset ?? 0; $i = 0; $ss = 0; @endphp
			@foreach(($query ?? []) as $row)
				@php
					$row = (object) ([
						'ID' => '',
						'PembimbingID' => '',
						'Nama' => '',
						'nama_dosen' => '',
						'nip_dosen' => '',
						'nidn_dosen' => '',
					] + (array) $row);
				@endphp
				@php
					$dos = $row->PembimbingID ?? '';
					$namaDosen = $row->nama_dosen ?: ($row->Nama ?: '-');
					$identitasDosen = implode(' / ', array_filter([
						$row->nip_dosen ?? '',
						$row->nidn_dosen ?? '',
					], function ($value) {
						return $value !== null && $value !== '';
					}));

					$sa = count(\Illuminate\Support\Facades\DB::select("SELECT a.ID FROM setpembimbing a, mahasiswa b WHERE a.MhswID=b.ID AND b.StatusMhswID NOT IN ('1','4','6','7') AND a.DosenID=? group by a.MhswID order by a.NPM", [$dos]));
					$ss = $sa + $ss;
				@endphp

				<tr class="pembimbing_{{ $row->ID ?? '' }}">
				@if(($Delete ?? '') == 'YA')
					@if($sa > 0)
						<td></td>
					@else
					<td>
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID ?? '' }}" >
							<label for="checkID{{ $i }}"></label>
						</div>
					</td>
					@php $i++; @endphp
					@endif
				@endif
					<td class="text-center">{{ ++$no }}.</td>
					<td>
						@if(($Update ?? '') == 'YA')
						<a href="{{ url('pembimbing/view/' . ($row->ID ?? '')) }}">{{ $namaDosen }}</a>
						@else
						{{ $namaDosen }}
						@endif
					</td>
					<td class="text-center">{{ $identitasDosen !== '' ? $identitasDosen : '-' }}</td>
					<td class="text-center">
						{{ $sa }}
					</td>
					<td>
					<a class="btn btn-primary btn-block btn-xs" href="{{ url('pembimbing/add_student/' . ($row->ID ?? '')) }}">{{ __('pembimbing.set') }}</a>
					</td>
					<td>
					<a class="btn btn-success btn-block btn-xs" href="{{ url('pembimbing/statusbimbingan/' . ($row->ID ?? '')) }}">{{ __('pembimbing.lihat') }}</a>
					</td>

				</tr>
			@endforeach
				<tr>
					<td class="text-center" colspan="4"><b>{{ __('pembimbing.Jml') }}</b></td>
					<td class="text-center"><b>{{ $ss }}</b> {{ __('pembimbing.orang') }}</td>
					<td colspan="2"></td>
				</tr>
			</tbody>
		</table>
		<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="hapus">{{ __('pembimbing.confirm_header') }}</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">
						<p>{{ __('pembimbing.confirm_message') }}</p>
						<p class="data_name"></p>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-danger waves-effect" >{{ __('pembimbing.delete') }}</button>
						<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('pembimbing.close') }}</button>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			{!! $link ?? '' !!}
		</div>
	</div>
</form>

<script>
tablesorter();
$("#f_delete_pembimbing").submit(function(e){
		e.preventDefault();
		$.ajax({
		type: "POST",
		url: $("#f_delete_pembimbing").attr('action'),
		data: $("#f_delete_pembimbing").serialize(),
		success:function(data){
			$("#hapus").modal("hide");
			$('body').removeClass('modal-open');
			$('.modal-backdrop').remove();

			alertsuccess("{{ __('pembimbing.alert_success_delete') }}");

			filter();
		},
		error: function(data){
			$("#hapus").modal("hide");
			$('body').removeClass('modal-open');
			$('.modal-backdrop').remove();

			alertfail("{{ __('pembimbing.alert_error_delete') }}");
		}
		});
		return false;
	});

function show_btnDelete(){
	i=0; hasil = false;
	while(document.getElementsByName('checkID[]').length > i)
	{
		var checkname = document.getElementById('checkID'+i).checked;

		if(checkname == true)
		{
			hasil = true;
		}
		i++;
	}
	if(hasil == true) {
		$('#btnDelete').removeAttr('disabled');
		$('#btnDelete').removeAttr('href');
		$('#btnDelete').removeAttr('title');
		$('#btnDelete').attr('href', '#hapus');
	}
	else
	{
		$('#btnDelete').attr('disabled','disabled');
		$('#btnDelete').attr('href','#');
		$('#btnDelete').attr('title', "{{ __('pembimbing.select_data_first') }}");
	}
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function(){
	if(this.checked == true){
		$(this).parents('tr').addClass('table-danger');
	}
	else
	{
		$(this).parents('tr').removeClass('table-danger');
	}
});

$('#btnDelete').click(function(){
	$.ajax({
		success:function(){
			var names = [];
			$("input:checkbox[name='checkID[]']:checked").each(function(){
				names.push($(this).parents('tr').find('td:eq(2)').text().trim());
			});
			$(".data_name").html(names.join(', '));
		}
	});
});
</script>
