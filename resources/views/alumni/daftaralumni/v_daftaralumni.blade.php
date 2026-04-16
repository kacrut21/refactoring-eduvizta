@extends('layouts.template1')
@section('content')
<div class="card">
	<div class="card-body">
		<div class="row">
			<div class="col-md-12">
				<div class="button-list">
					<button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal"><i class="mdi mdi-delete"></i> {{ __('mahasiswa.delete') ?? 'Hapus' }}</button>  	
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-12">
				<label class="col-form-label mt-2"><h4 class="m-0">{{ __('mahasiswa.keyword_legend') ?? 'Kata Kunci' }}</h4></label>
				<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('mahasiswa.keyword') ?? 'Cari Nama / NIM' }} ..">
			</div>
		</div>
	</div>
</div>
<div class="card">
	<div class="card-body">
		<div id="konten"></div>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
function filter(url) {
	if(url == null)
	url = "{{ url('alumni_daftaralumni/search') }}";
		
	$.ajax({
		type: "POST",
		url: url,
		data: {
			_token: "{{ csrf_token() }}",
			keyword : $(".keyword").val(),
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}
filter();

function checkall(chkAll, checkid) {
    if (chkAll.checked) {
        $('input[name="checkID[]"]').attr('checked', true);
        $('input[name="checkID[]"]').prop('checked', true);
    } else {
        $('input[name="checkID[]"]').attr('checked', false);
        $('input[name="checkID[]"]').prop('checked', false);
    }
    $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
    $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
}
</script>
@endpush
@endsection
