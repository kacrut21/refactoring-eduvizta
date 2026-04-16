@extends('layouts.template1')
@section('content')

<div class="card">
	<div class="card-body">
		<div class="form-row">
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
				<select class="ProdiID form-control" onchange="filter()">
					<option value="">-- {{ __('pembimbing.view_all') }} --</option>
					@foreach(get_all('programstudi') as $row)
						@php
							$row = (object) ((array) $row + [
								'ID' => '',
								'ProdiID' => '',
								'JenjangID' => '',
								'Nama' => '',
							]);
						@endphp
						<option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group col-md-8">
				<label class="col-form-label"><h5 class="mb-0">{{ __('pembimbing.keyword_legend') }}</h5></label>
				<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('pembimbing.keyword') }} .." />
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
	url = "{{ url('pembimbing/searchDraftPA') }}";

	$.ajax({
		type: "POST",
		url: url,
		data: {
			keyword : $(".keyword").val(),
			_token: "{{ csrf_token() }}"
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}

function pdf(){
	window.open("{{ url('statusdosen/pdf') }}?keyword="+$(".keyword").val(),"_Blank");
}

function excel(){
	window.open("{{ url('statusdosen/excel') }}?keyword="+$(".keyword").val(),"_Blank");
}

function checkall(chkAll,checkid) {
	if (checkid != null)
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
		else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;

		$("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
	}
}
filter();
</script>
@endpush

@endsection
