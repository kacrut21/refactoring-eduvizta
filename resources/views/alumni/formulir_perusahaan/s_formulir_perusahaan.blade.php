<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
		<thead class="bg-primary text-white">
			<tr>
			@if($Delete == 'YA')
				<th width="2%">
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkAll" id="checkAll" onclick="checkall(this,document.forms.namedItem('checkID[]')); show_btnDelete();">
						<label for="checkAll"></label>
					</div>
				</th>
			@endif
			  	<th class="text-center" width="2%">No.</th>
				<th class="text-center" width="8%">Tahun</th>
				<th class="text-center" width="35%">Judul Formulir</th>
				<th class="text-center" width="5%">Publish</th>
				<th class="text-center" width="5%">Action</th>
			</tr>
		</thead>
		<tbody>
		@php $no = $offset; @endphp
		@foreach($query as $i => $row)
			<tr class="formulir_perusahaan_{{ $row->id }}">
			@if($Delete == 'YA')
				<td>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->id }}" >
						<label for="checkID{{ $i }}"></label>
					</div>
				</td>
			@endif
				<td class="text-center">{{ ++$no }}.</td>
				<td class="text-center">{{ $row->tahun }}</td>
				<td class="left">{{ $row->judulform }}</td>
				<td class="text-center">
				@if(($row->status ?? 0) == 0)
					<a href="javascript:void(0)" onclick="updateStatus({{ $row->id }},1)" class="badge badge-danger">Tidak Publish</a>
				@else
					<a href="javascript:void(0)" onclick="updateStatus({{ $row->id }},0)" class="badge badge-success">Publish</a>
				@endif
				</td>
				<td class="text-center">
					<div class="btn-group">
						<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i></button>
						<div class="dropdown-menu">
							<a onclick="excel({{ $row->id }})" href="javascript:void(0);" class="dropdown-item">Download</a>
							<a href="{{ url('alumni_formulir_perusahaan/detail_formulir_perusahaan/' . $row->id) }}" class="dropdown-item">View Responden</a>
						</div>
					</div>
				</td>
			</tr>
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
					<button type="button" onclick="hapusformulir_perusahaan()" class="btn btn-danger waves-effect" >{{ __('header_lang.delete') }}</button>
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

<script type="text/javascript">
function show_btnDelete(){
	i=0; hasil = false;
    var checkIDs = document.getElementsByName('checkID[]');
	while(checkIDs.length > i)
	{
		if($('#checkID'+i).is(':checked'))
		{
			hasil = true;
		}
		i++;
	}
	if(hasil == true) {
		$('#btnDelete').removeAttr('disabled');
		$('#btnDelete').removeAttr('title');
		$('#btnDelete').attr('href','#hapus');
	}
	else
	{
		$('#btnDelete').attr('disabled','disabled');
		$('#btnDelete').removeAttr('href');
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
		url : "{{ url('alumni_formulir_perusahaan/getJudul') }}",
		type: "POST",
		data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
		success: function(data){
			$('.data_name').html(data);
		}
	});
});

function hapusformulir_perusahaan(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_formulir_perusahaan/delete') }}",
		data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
		success: function(data){
			$('#hapus').modal('hide');
			filter();
		}
	});
}
</script>
