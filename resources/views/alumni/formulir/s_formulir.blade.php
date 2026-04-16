<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
		<thead class="bg-primary text-white">
			<tr>
			@if(($Delete ?? 'Tidak') == 'YA')
				<th width="2%">
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkAll" id="checkAll" onclick="checkall(this,document.forms.namedItem('checkID[]')); show_btnDelete();">
						<label for="checkAll"></label>
					</div>
				</th>
			@endif
			  	<th class="text-center" width="2%">No.</th>
				<th class="text-center" width="10%">Tahun</th>
				<th class="text-center" width="50%">Judul Formulir</th>
				<th class="text-center" width="10%">Status</th>
				<th class="text-center" width="10%">Excel</th>
			</tr>
		</thead>
		<tbody>
        @if(($query ?? []))
            @php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
				<tr class="formulir_{{ $row['id'] }}">
				@if(($Delete ?? 'Tidak') == 'YA')
					<td>
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row['id'] }}" >
							<label for="checkID{{ $i }}"></label>
						</div>
					</td>	
				@endif
					<td class="text-center">{{ ++$no }}.</td>
					<td class="text-center">{{ $row['tahun'] ?? '' }}</td>
					<td>
						@if(($Update ?? 'Tidak') == 'YA')
							<a href="{{ url('alumni_formulir/view/'.$row['id']) }}" >{{ $row['judulform'] ?? '' }}</a>
						@else
							{{ $row['judulform'] ?? '' }}
						@endif
                        <br>
                        <a href="{{ url('alumni_formulir/detail_formulir/'.$row['id']) }}" class="btn btn-xs btn-primary">Lihat Pengisi</a>
					</td>
					<td class="text-center">
						<div class="checkbox checkbox-success">
							<input id="checkbox_{{ $row['id'] }}" type="checkbox" onclick="updateStatus('{{ $row['id'] }}')" {{ ($row['status'] ?? 0) == 1 ? 'checked' : '' }}>
							<label for="checkbox_{{ $row['id'] }}"> Aktif </label>
						</div>
					</td>
					<td class="text-center">
						<a href="{{ url('alumni_formulir/excel?ID='.$row['id']) }}" class="btn btn-xs btn-success"><i class="mdi mdi-file-excel"></i> Excel</a>
					</td>
				</tr>
				@php $i++; @endphp
            @endforeach
        @endif
		</tbody>
	</table>
	<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="hapus">{{ __('header.confirm_header') }}</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<p>{{ __('header.confirm_message') }}</p>
					<p class="data_name"></p>
				</div>
				<div class="modal-footer">
					<button type="button" onclick="hapusformulir()" class="btn btn-danger waves-effect" >{{ __('header.delete') }}</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header.close') }}</button>
				</div>
			</div>
		</div>
	</div>     
</div>

<div class="row mt-2">
	<div class="col-md-12">
		{!! $link ?? '' !!}
	</div>
</div>

<script type="text/javascript">
function updateStatus(id){
	var status = $('#checkbox_'+id).is(':checked') ? 1 : 0;
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_formulir/updateStatus') }}",
		data: {
            _token: "{{ csrf_token() }}",
			ID: id,
			status: status
		},
		success: function(data){
			alertsuccess("Status Berhasil Diupdate");
			filter();
		}
	});
}

function show_btnDelete(){
	var i=0; var hasil = false;
    var checkboxes = document.getElementsByName('checkID[]');
	while(checkboxes.length > i)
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

$("input:checkbox[name='checkID[]']").off('click').on('click', function(){
	if(this.checked == true){
		$(this).parents('tr').addClass('table-danger');
	}
	else
	{
		$(this).parents('tr').removeClass('table-danger');
	}
});

$('#btnDelete').off('click').on('click', function(){
    if($(this).attr('disabled')) return;
	$.ajax({
		url : "{{ url('alumni_formulir/getJudul') }}",
		type: "POST",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get()
        },
		success: function(data){
			$('.data_name').html(data);
		}
	});
});

function hapusformulir(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_formulir/delete') }}",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get()
        },
		success: function(data){
			$('#hapus').modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
			filter();
		}
	});
}
</script>
