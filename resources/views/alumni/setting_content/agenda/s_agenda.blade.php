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
				<th class="text-center" width="8%">Gambar</th>
				<th class="text-center" width="45%">Judul</th>
				<th class="text-center" width="15%">Waktu & Tempat</th>
				<th class="text-center" width="10%">Tanggal</th>
				<th class="text-center" width="10%">Status</th>
			</tr>
		</thead>
		<tbody>
		@php $no = $offset; $i = 0; @endphp
        @foreach($query as $row)
			<tr class="agenda_{{ $row->id }}">
			@if(($Delete ?? 'Tidak') == 'YA')
				<td>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->id }}" >
						<label for="checkID{{ $i }}"></label>
					</div>
				</td>	
			@endif
				<td class="text-center">{{ ++$no }}.</td>
				<td class="text-center">
                    @if(($row->gambar ?? '') == '')
                        No Image
                    @else
                        <img width='100px' src='{{ CLIENT_HOST }}/alumni/agenda/{{ $row->gambar }}'>
                    @endif
                </td>
				<td>
				@if(($Update ?? 'Tidak') == 'YA')
				    <a href="{{ url('alumni_agenda/view/'.$row->id) }}" >{{ $row->judul ?? '' }}</a>
				@else
					{{ $row->judul ?? '' }}
				@endif
				</td>
				<td>
                    <i class="mdi mdi-clock"></i> {{ $row->waktu ?? '' }}<br>
                    <i class="mdi mdi-map-marker"></i> {{ $row->tempat ?? '' }}
                </td>
				<td class="text-center">{{ date('d/m/Y', strtotime($row->tanggal)) }}</td>
				<td class="text-center">
					@if(($row->publish ?? 0) == 0)
						<span class="badge badge-danger">Draft</span>
					@else
						<span class="badge badge-success">Published</span>
					@endif
				</td>
			</tr>
			@php $i++; @endphp
        @endforeach
		</tbody>
	</table>
	<div id="hapus" class="modal" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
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
					<button type="button" onclick="hapusagenda()" class="btn btn-danger waves-effect" >{{ __('header_lang.delete') }}</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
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

<script type="text/javascript">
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
		url : "{{ url('alumni_agenda/getJudul') }}",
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

function hapusagenda(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_agenda/delete') }}",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get()
        },
		success: function(data){
			$('#hapus').modal('hide');
            
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            
            alertsuccess(data.message || "Data Berhasil Dihapus!");
			filter();
		},
        error: function(data){
            $('#hapus').modal('hide');
            alertfail("Terjadi kesalahan, gagal menghapus data!");
        }
	});
}
</script>
