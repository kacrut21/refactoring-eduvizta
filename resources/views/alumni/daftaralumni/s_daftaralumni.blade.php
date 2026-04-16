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
				<th class="text-center" width="10%">NIM</th>
				<th class="text-center" width="40%">Nama</th>
				<th class="text-center" width="15%">Program Studi</th>
			</tr>
		</thead>
		<tbody>
		@foreach($query as $i => $row)
			<tr class="daftaralumni_{{ $row->ID }}">
			@if($Delete == 'YA')
				<td>
					<div class="checkbox checkbox-info">
						<input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}" >
						<label for="checkID{{ $i }}"></label>
					</div>
				</td>
			@endif
				<td class="text-center">{{ $offset + $i + 1 }}.</td>
				<td class="text-center">{{ $row->NIM }}</td>
				<td>{{ $row->Nama }}</td>
				<td>{{ get_field($row->ProdiID, 'programstudi') }}</td>
			</tr>
		@endforeach
		</tbody>
	</table>
	<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="hapus">{{ __('mahasiswa.confirm_header') ?? 'Konfirmasi' }}</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div class="modal-body">
					<p>{{ __('mahasiswa.confirm_message') ?? 'Apakah Anda yakin ingin menghapus data ini?' }}</p>
					<p class="data_name"></p>
				</div>
				<div class="modal-footer">
					<button type="button" onclick="hapusdaftaralumni()" class="btn btn-danger waves-effect" >{{ __('mahasiswa.delete') ?? 'Hapus' }}</button>
					<button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('mahasiswa.close') ?? 'Tutup' }}</button>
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
		url : "{{ url('alumni_daftaralumni/getJudul') }}",
		type: "POST",
		data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
		success: function(data){
			$('.data_name').html(data);
		}
	});
});

function hapusdaftaralumni(){
	$.ajax({
		type: "POST",
		url : "{{ url('alumni_daftaralumni/delete') }}",
		data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
		success: function(data){
			$('#hapus').modal('hide');
			filter();
		}
	});
}
</script>
