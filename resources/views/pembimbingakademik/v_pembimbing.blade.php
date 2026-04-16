@extends('layouts.template1')
@section('content')

<div class="card">
	<div class="card-body">
	<ul class="nav nav-tabs">
			<li class="nav-item">
				<a href="{{ url('dosen') }}" class="nav-link">
					<span class="d-sm-block">Dosen</span>
				</a>
			</li>
			<li class="nav-item">
				<a href="{{ url('pembimbing') }}" class="nav-link active">
					<span class="d-sm-block">{{ __('pembimbing.dosen_wali') }}</span>
				</a>
			</li>
		</ul>

		<div class="tab-content border-none">
			<div role="tabpanel" class="tab-pane fade show active">
				<div class="row">
					<div class="col-md-12">
						<div class="button-list">
							@if($Create == 'YA')
								<a href="{{ url(request()->segment(1) . '/add') }}" class="btn btn-bordered-primary waves-effect  width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('pembimbing.add') }} {{ __('pembimbing.data') }}</a>
							@endif
							<div class="btn-group">
								<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> {{ __('pembimbing.print') }} <i class="mdi mdi-chevron-down"></i></button>
								<div class="dropdown-menu">
									<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('pembimbing.pdf') }}</a>
									<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('pembimbing.excel') }}</a>
								</div>
							</div>
							<button class="btn btn-bordered-danger waves-effect  width-md waves-light" id="btnDelete" data-placement="top" title="{{ __('pembimbing.select_data_first') }}" data-toggle="modal"><i class="mdi mdi-delete"></i> {{ __('pembimbing.delete') }}</button>
						</div>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-4">
						<label class="col-form-label"><h5 class="mb-0">{{ __('pembimbing.ProgramID') }}</h5></label>
						<select class="ProdiID form-control" onchange="filter()">
							<option value="">-- {{ __('pembimbing.view_all') }} --</option>
							@foreach(get_all('programstudi') as $row)
								@php
									$row = (object) ([
										'ID' => '',
										'ProdiID' => '',
										'JenjangID' => '',
										'Nama' => '',
									] + (array) $row);
								@endphp
								<option value="{{ $row->ID ?? '' }}">{{ $row->ProdiID ?? '' }} || {{ get_field($row->JenjangID ?? '', 'jenjang') }} || {{ $row->Nama ?? '' }}</option>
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
	</div>
</div>

<div class="card">
	<div class="card-body">
		<div id="konten"></div>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
	function changetahun() {
		url = "{{ url('c_tahun/changetahun') }}";

		$.ajax({
			type: "POST",
			url: url,
			data: {
				ProgramID : $(".ProgramID").val(),
				_token: "{{ csrf_token() }}"
			},
			success: function(data) {
				$(".TahunID").html(data);
				filter();
			}
		});
		return false;
	}
	changetahun();


	function filter(url) {
		if(url == null)
		url = "{{ url('pembimbing/search') }}";

		$.ajax({
			type: "POST",
			url: url,
			data: {
				ProdiID : $(".ProdiID").val(),
				keyword : $(".keyword").val(),
				_token: "{{ csrf_token() }}"
			},
			beforeSend: function(data) {
				$("#konten").html("<center><h3>Loading ..</h3></center>");
			},
			success: function(data) {
				$("#konten").html(data);
			}
		});
		return false;
	}

	function pdf(){
		window.open("{{ url('pembimbing/pdf') }}?keyword="+$(".keyword").val(),"_Blank");
	}

	function excel(){
		window.open("{{ url('pembimbing/excel') }}?keyword="+$(".keyword").val(),"_Blank");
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

</script>
@endpush

@endsection
