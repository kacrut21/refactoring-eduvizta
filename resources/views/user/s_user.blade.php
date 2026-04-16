@php
$query_leveluser = DB::table('leveluser')->get();
$query_level = DB::table('level')->get();

$arr_leveluser = [];
$arr_level = [];

foreach($query_leveluser as $levus){
	$arr_leveluser[$levus->UserID][] = $levus->LevelID;
}
foreach($query_level as $lev){
	$arr_level[$lev->ID] = $lev->Nama;
}
@endphp

<p>{!! $total_row !!}</p>
<form id="f_delete_user" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
	<table class="table table-bordered mb-0 table-hover tablesorter">
		<thead class="bg-primary text-white">
			<tr>
				<!-- <th>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_user')); show_btnDelete();">
						<label for="checkAll"></label>
					</div>
				</th> -->
				<th class="center" width="2%">No.</th>
				<th width="38%">NamaEntity</th>
				<th width="19%">{{ __('user_lang.Nama') }}</th>
				<th width="24%">{{ __('user_lang.TabelUserID') }}</th>
				<th width="12%">Level</th>
			</tr>
		</thead>
		<tbody>
		@php $no = $offset; $i = 0; @endphp
		@foreach($query as $row)
			<tr class="user_{{ $row->ID ?? '' }}">
				<!-- <td>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID ?? '' }}" >
						<label for="checkID{{ $i }}"></label>
					</div>
				</td> -->
				<td class="center">{{ ++$no }}.</td>
				<td><a href="{{ url(request()->segment(1) . '/view/' . ($row->ID ?? '')) }}">{{ $row->NamaEntity ?? '' }}</a></td>
				<td><a href="{{ url(request()->segment(1) . '/view/' . ($row->ID ?? '')) }}">{{ $row->Nama ?? '' }}</a></td>
				<td>{{ ucwords(get_field($row->TabelUserID ?? '', 'tipeuser')) }}</td>
				<td>
					@if(isset($arr_leveluser[$row->ID]) && count($arr_leveluser[$row->ID]) > 0)
						@foreach($arr_leveluser[$row->ID] as $level)
							-{{ $arr_level[$level] ?? '' }}<br>
						@endforeach
					@endif
				</td>
			</tr>
		@php $i++; @endphp
		@endforeach
		</tbody>
	</table>
    <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="hapus">{{ __('header_lang.confirm_header') }}</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<p>{{ __('header_lang.confirm_message') }}</p>
					<p class="data_name"></p>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-danger waves-effect">{{ __('header_lang.delete') }}</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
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
<!--  Modal Hapus Semua -->

<!--  End Modal Hapus Semua -->


<script>
tablesorter();
$("#f_delete_user").submit(function(e){
		e.preventDefault();
		$.ajax({
		type: "POST",
		url: $("#f_delete_user").attr('action'),
		data: $("#f_delete_user").serialize(),
		success:function(data){
			$("#hapus").modal("hide");
			$('body').removeClass('modal-open');
			$('.modal-backdrop').remove();

			alertsuccess("{{ __('header_lang.alert-success-delete') }}");

			filter();
		},
		error: function(data){
			$("#hapus").modal("hide");
			$('body').removeClass('modal-open');
			$('.modal-backdrop').remove();

			alertfail("{{ __('header_lang.alert-error-delete') }}");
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
		$('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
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
		url : "{{ url('welcome/test') }}?table={{ request()->segment(1) }}&field=Nama",
		type: "POST",
		data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
		success: function(data){
			$('.data_name').html(data);
		}
	});
});
</script>
