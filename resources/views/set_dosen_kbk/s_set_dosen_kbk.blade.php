@php
    $moduleSegment = request()->segment(1) ?: 'set_dosen_kbk';
@endphp
<p>{!! $total_row !!}</p>
<form id="f_delete_pembimbing" action="{{ url($moduleSegment . '/delete') }}">
	<div class="table-responsive">
		<table class="table table-hover table-bordered">
			<thead class="bg-primary text-white">
				<tr>
					<th class="text-center" width="2%">No.</th>
					<th width="39%">{{ __('dosen.Nama') ?? 'Nama' }}</th>
					<th width="20%" class="text-center">NIP / NIDN</th>
					<th width="10%">Jumlah Mahasiswa</th>
					<th width="7%">Set Dosen KBK</th>
					<th width="7%">Status Bimbingan</th>
				</tr>
			</thead>
			<tbody>
			@php 
                $no = $offset; 
			    $ss = 0;
            @endphp
			@foreach($query as $row) 
				<tr class="pembimbing_{{ $row->ID }}">
					<td class="text-center">{{ ++$no }}.</td>
					<td>
						{{ $row->Nama ?? '' }}
					</td>
					<td class="text-center">{{ $row->NIP ?? '' }} / {{ $row->NIDN ?? '' }}</td>
					<td class="text-center">
						@php 
                            echo data_get($row, 'jumlah', 0); 
						    $ss += data_get($row, 'jumlah', 0);
						@endphp
					</td>
					<td>
					<button type="button" class="btn btn-primary btn-block btn-xs" onclick="window.location.href='{{ url($moduleSegment . '/add_student/' . $row->ID . '/' . $TahunID) }}'">Set</button>
					</td>					
					<td>
					<button type="button" class="btn btn-success btn-block btn-xs" onclick="window.location.href='{{ url($moduleSegment . '/statusbimbingan/' . $row->ID . '/' . $TahunID) }}'">Lihat</button>
					</td>
				</tr>
			@endforeach
				<tr>
					<td class="text-center" colspan="3"><b>Jumlah Mahasiswa</b></td>
					<td class="text-center"><b>{{ $ss }}</b> Orang</td>
					<td colspan="2"></td>
				</tr>
			</tbody>
		</table>
	</div>
    
	<div class="row">
		<div class="col-md-12">
			{!! $link !!}
		</div>
	</div>
</form>

<script>
tablesorter();
$("#f_delete_pembimbing").submit(function(){
		$.ajax({
		type: "POST",
		url: $("#f_delete_pembimbing").attr('action'),
		data: $("#f_delete_pembimbing").serialize() + '&_token={{ csrf_token() }}',
		success:function(data){
			$("#isi_load").html(data);
			$("#hapus").modal("hide");
            
            $( ".alert-success" ).animate({ backgroundColor: "#dff0d8" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#b6ef9e" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#dff0d8" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#b6ef9e" }, 1000 );
			
			$(".alert-success").show();
			$(".alert-success-content").html("{{ __('header_lang.alert-success-delete') }}");
			window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
		},
		error: function(data){
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("{{ __('header_lang.alert-error-delete') }}");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
		}
		});
		return false;
	});

function show_btnDelete(){
	i=0; hasil = false;
	while(document.getElementsByName('checkID[]').length > i)
	{
		var el = document.getElementById('checkID'+i);
		if(el && el.checked == true)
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
		url : "{{ url('welcome/test') }}?table={{ $moduleSegment }}&field=Nama",
		type: "POST",
		data: $("input:checkbox[name='checkID[]']:checked").serialize() + '&_token={{ csrf_token() }}',
		success: function(data){
			$('.data_name').html(data);
		}
	});
});
</script>
