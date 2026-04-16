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
				<th class="text-center" width="12%">Perusahaan</th>
				<th class="text-center" width="12%">Posisi</th>
				<th class="text-center" width="25%">Alamat</th>
				<th class="text-center" width="8%">Tipe</th>
				<th class="text-center" width="16%">Tanggal Expired</th>
				<th class="text-center" width="5%">Status</th>
				<th class="text-center" width="8%">Pelamar</th>
			</tr>
		</thead>
		<tbody>
		@if(($jml ?? 0) > 0)
			@php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
				<tr class="lowongan_{{ $row['id'] }}">
				@if(($Delete ?? 'Tidak') == 'YA')
					<td>
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row['id'] }}" >
							<label for="checkID{{ $i }}"></label>
						</div>
					</td>	
				@endif
					<td class="text-center">{{ ++$no }}.</td>
					<td>
						@if(($Update ?? 'Tidak') == 'YA')
							<a href="{{ url('alumni_lowongan/view/'.$row['id']) }}" >
								{{ get_field($row['idperusahaan'], 'alumni_tbl_perusahaan') }}
							</a>
						@else
							{{ get_field($row['idperusahaan'], 'alumni_tbl_perusahaan') }}
						@endif
					</td>
					<td>{{ $row['posisi'] ?? '' }}</td>
					<td>{{ $row['alamat'] ?? '' }}</td>
					<td class="text-center">
						@if(($row['tipe'] ?? '') == '1')
							Tetap
						@elseif(($row['tipe'] ?? '') == '2')
							Kontrak
						@elseif(($row['tipe'] ?? '') == '3')
							Harian
						@else
							-
						@endif
					</td>
					<td class="text-center">{{ tgl($row['tgl_expired'], '02') }}</td>
					<td class="text-center">
						@if(($row['status'] ?? 0) == 0)
							<span class="badge badge-danger badge">Unpublish</span>
						@else
							<span class="badge badge-success badge">Publish</span>
						@endif
					</td>
					<td class="text-center">
						<span class="badge badge-warning badge">{{ $pelamar[$row['id']] ?? 0 }}</span> <a href="{{ url('alumni_lamaran/index/'.$row['id']) }}">Orang</a>
					</td>
				</tr>
				@php $i++; @endphp
            @endforeach
		@endif
		</tbody>
	</table>
	<div id="hapus" class="modal" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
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
					<button type="button" onclick="hapuslowongan()" class="btn btn-danger waves-effect" >{{ __('header.delete') }}</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header.close') }}</button>
				</div>
			</div>
		</div>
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
		url : "{{ url('alumni_lowongan/getJudul') }}",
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
function hapuslowongan(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_lowongan/delete') }}",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get()
        },
		success: function(data){
			$('#hapus').modal('hide');
            
            // Backdrop safety
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            
			filter();
		}
	});
}
</script>
