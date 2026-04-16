<p>{!! $total_row ?? '' !!}</p>
<form id="f_delete_statusdosen" action="">
	<div class="table-responsive">
        <table class="table table-hover table-bordered tablesorter">
			<thead class="bg-primary text-white">
				<tr>
				@if(($Delete ?? '') == 'YA')
					<th width="2%">
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_statusdosen')); show_btnDelete();">
							<label for="checkAll"></label>
						</div>
					</th>
				@endif
					<th class="text-center" width="2%">No.</th>
					<th>Nama</th>
					<th>NIP/NIDN</th>
					<th>Approve</th>
				</tr>
			</thead>
			<tbody>
            @php $no = $offset ?? 0; $i = 0; @endphp
			@foreach(($query ?? []) as $row)
				@php
					$row = (object) ((array) $row + [
						'ID' => '',
						'Nama' => '',
						'PembimbingID' => '',
						'nama_dosen' => '',
						'nip_dosen' => '',
						'nidn_dosen' => '',
						'jumlah' => 0,
						'approval' => 0,
					]);
					$namaDosen = $row->nama_dosen !== '' ? $row->nama_dosen : $row->Nama;
					$nip = $row->nip_dosen !== '' ? $row->nip_dosen : get_field($row->PembimbingID, 'dosen', 'NIP');
					$nidn = $row->nidn_dosen !== '' ? $row->nidn_dosen : get_field($row->PembimbingID, 'dosen', 'NIDN');
				@endphp
				<tr class="statusdosen_{{ $row->ID }}">
				@if(($Delete ?? '') == 'YA')
					<td>
						<div class="checkbox checkbox-info">
							<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}" >
							<label for="checkID{{ $i }}"></label>
						</div>
					</td>
				@endif
					<td class="text-center">{{ ++$no }}.</td>
					<td>
					@if(($Update ?? '') == 'YA')
						<a href="{{ url('pembimbing/view/' . $row->ID) }}">{{ $namaDosen }}</a>
					@else
						{{ $namaDosen }}
					@endif
					</td>
					<td class="text-center">{{ $nip }} / {{ $nidn }}</td>
					<td class="text-center">
						@if(($row->jumlah ?? 0) > 0)
							-
						@elseif(($row->approval ?? 0) == 0 && ($row->jumlah ?? 0) == 0)
							<button type="button" onclick="changeApproval('{{ $row->ID }}','1')" class="btn btn-info">Approve</button>
						@else
							<button type="button" onclick="changeApproval('{{ $row->ID }}','0')" class="btn btn-sm btn-danger">Batal Approve</button>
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
						<h4 class="modal-title" id="hapus">{{ __('pembimbing.confirm_header') }}</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">
						<p>{{ __('pembimbing.confirm_message') }}</p>
						<p class="data_name"></p>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-danger waves-effect">{{ __('pembimbing.delete') }}</button>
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
if (typeof tablesorter === 'function') {
	tablesorter();
}
$("form").submit(function(){
		$.ajax({
		type: "POST",
		url: $("form").attr('action'),
		data: $("form").serialize(),
		success:function(data){
			$("#isi_load").html(data);
			$("#hapus").modal("hide");

            $( ".alert-success" ).animate({
					backgroundColor: "#dff0d8"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#b6ef9e"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#dff0d8"
			}, 1000 );
			$( ".alert-success" ).animate({
					backgroundColor: "#b6ef9e"
			}, 1000 );

			$(".alert-success").show();
			$(".alert-success-content").html("{{ __('pembimbing.alert_success_delete') }}");
			window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
		},
		error: function(data){
			$( ".alert-error" ).animate({
					backgroundColor: "#ec9b9b"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#df3d3d"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#ec9b9b"
			}, 1000 );
			$( ".alert-error" ).animate({
					backgroundColor: "#df3d3d"
			}, 1000 );

			$(".alert-error").show();
			$(".alert-error-content").html("{{ __('pembimbing.alert_error_delete') }}");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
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
		success: function(){
			var names = [];
			$("input:checkbox[name='checkID[]']:checked").each(function(){
				names.push($(this).parents('tr').find('td:eq(2)').text().trim());
			});
			$('.data_name').html(names.join(', '));
		}
	});
});

function changeApproval(id,status){
	$.ajax({
		url : "{{ url('pembimbing/changeApproval') }}",
		type: "POST",
		data: {
			ID : id,
			Status : status,
			_token: "{{ csrf_token() }}"
		},
		success : function(){
			if(status == 1){
				alertsuccess('Approve Dosen Pembimbing Berhasil');
			}else{
				alertsuccess('Batal Approve Dosen Pembimbing Berhasil');
			}
			window.location.href = "{{ url(request()->segment(1)) }}";
		}
	});
}
</script>

<script src="{{ asset('assets/theme/scripts/responsive-table.js') }}"></script>
