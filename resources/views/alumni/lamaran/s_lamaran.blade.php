<p>{!! $total_row ?? '' !!}</p>

<div class="row">
    <div class="col-md-12">
        <div class="button-list mb-2">
            <button class="btn btn-bordered-primary waves-effect width-md waves-light" onclick="panggil('1')">Panggil</button>
            <button class="btn btn-bordered-warning waves-effect width-md waves-light" onclick="panggil('2')">Interview</button>
            <button class="btn btn-bordered-success waves-effect width-md waves-light" onclick="panggil('3')">Terima</button>
            <button class="btn btn-bordered-danger waves-effect width-md waves-light" onclick="panggil('4')">Tolak</button>
        </div>
    </div>
</div>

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
				<th class="text-center" width="20%">Nama</th>
				<th class="text-center" width="10%">Email</th>
				<th class="text-center" width="10%">HP</th>
				<th class="text-center" width="25%">Pesan</th>
				<th class="text-center" width="10%">Tanggal</th>
				<th class="text-center" width="10%">Status</th>
				<th class="text-center" width="10%">File</th>
			</tr>
		</thead>
		<tbody>
		@if(($jml ?? 0) > 0)
			@php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
				<tr class="lamaran_{{ $row['id'] }}">
				@if(($Delete ?? 'Tidak') == 'YA')
					<td>
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row['id'] }}" >
							<label for="checkID{{ $i }}"></label>
						</div>
					</td>	
				@endif
					<td class="text-center">{{ ++$no }}.</td>
					<td>{{ $row['nama'] ?? '' }}</td>
					<td>{{ $row['email'] ?? '' }}</td>
					<td>{{ $row['hp'] ?? '' }}</td>
					<td>{{ $row['pesan'] ?? '' }}</td>
					<td class="text-center">{{ tgl($row['tgl_lamar'], '02') }}</td>
					<td class="text-center">
						@php
							$status = $row['status'] ?? 0;
							if($status == 0) echo '<span class="badge badge-info">Lamaran Masuk</span>';
							elseif($status == 1) echo '<span class="badge badge-primary">Dipanggil</span>';
							elseif($status == 2) echo '<span class="badge badge-warning">Interview</span>';
							elseif($status == 3) echo '<span class="badge badge-success">Diterima</span>';
							elseif($status == 4) echo '<span class="badge badge-danger">Ditolak</span>';
						@endphp
					</td>
					<td class="text-center">
                        @if($row['file'])
						    <a href="{{ CLIENT_HOST }}/alumni/perusahaan/{{ $row['idlowongan'] }}/lamaran/{{ $row['file'] }}" target="_blank" class="btn btn-xs btn-primary">Download</a>
                        @else
                            -
                        @endif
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
					<button type="button" onclick="hapuslamaran()" class="btn btn-danger waves-effect" >{{ __('header.delete') }}</button>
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
		url : "{{ url('alumni_lamaran/getJudul') }}",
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
function hapuslamaran(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_lamaran/delete') }}",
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

function panggil(status){
    var checkID = $("input:checkbox[name='checkID[]']:checked").map(function(){ return $(this).val(); }).get();
    if(checkID.length == 0){
        alertfail("Silahkan pilih data terlebih dahulu");
        return;
    }

	$.ajax({
		url : "{{ url('alumni_lamaran/changeStatus') }}/" + status,
		type: "POST",
		data: {
            _token: "{{ csrf_token() }}",
            checkID: checkID
        },
		success: function(data){
            if(data.status == 1){
                alertsuccess(data.message);
            } else {
                alertfail(data.message);
            }
			filter();
		}
	});
}
</script>
