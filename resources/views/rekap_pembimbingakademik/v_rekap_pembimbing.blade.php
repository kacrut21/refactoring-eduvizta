@extends('layouts.template1')
@section('content')

<div class="card">
	<div class="card-body">
		<div class="row">
			<div class="col-md-12">
				<div class="button-list">
					<div class="btn-group">
						<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
						<div class="dropdown-menu">
							<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> PDF</a>
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> Excel</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">Tahun Akademik</h5></label>
				<select class="TahunIDMulaiBerlaku form-control" onchange="filter()">
					<option value="">-- {{ __('pembimbing.view_all') }} --</option>
					@foreach(get_all('tahun') as $row)
						@php
							$row = (object) ((array) $row + [
								'ID' => '',
								'Nama' => '',
							]);
						@endphp
						<option value="{{ $row->ID }}">{{ $row->Nama }}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">Home Base Dosen</h5></label>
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

			<div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">Program Kuliah Mahasiswa</h5></label>
				<select class="ProgramID form-control" onchange="filter()">
					<option value="">-- {{ __('pembimbing.view_all') }} --</option>
					@foreach(get_all('program') as $row)
						@php
							$row = (object) ((array) $row + [
								'ID' => '',
								'ProgramID' => '',
								'Nama' => '',
							]);
						@endphp
						<option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group col-md-3">
				<label class="col-form-label"><h5 class="mb-0">Tahun Masuk Mahasiswa</h5></label>
				<select class="TahunMasuk form-control" onchange="filter()">
					<option value="">-- {{ __('pembimbing.view_all') }} --</option>
					@foreach(($tahunMasukList ?? []) as $row)
						<option value="{{ $row->TahunMasuk ?? '' }}">{{ $row->TahunMasuk ?? '' }}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group col-md-12">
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
		url = "{{ url('rekap_pembimbing/search') }}";

		$.ajax({
			type: "POST",
			url: url,
			data: {
				ProdiID : $(".ProdiID").val(),
				keyword : $(".keyword").val(),
				ProgramID : $(".ProgramID").val(),
				TahunMasuk : $(".TahunMasuk").val(),
				TahunIDMulaiBerlaku : $(".TahunIDMulaiBerlaku").val(),
				_token: "{{ csrf_token() }}"
			},
			beforeSend: function(data) {
				$("#konten").html("<center><h3><i class='fa fa-spin fa-spinner'></i> Memuat Data.. </h3></center>");
			},
			success: function(data) {
				$("#konten").html(data);
			}
		});
		return false;
	}

	filter();

	function pdf(){
		var ProdiID = $(".ProdiID").val();
		var keyword = $(".keyword").val();
		var ProgramID = $(".ProgramID").val();
		var TahunMasuk = $(".TahunMasuk").val();
		var TahunIDMulaiBerlaku = $(".TahunIDMulaiBerlaku").val();

		var link = "?1";
		link += "&ProdiID="+ProdiID;
		link += "&keyword="+keyword;
		link += "&ProgramID="+ProgramID;
		link += "&TahunMasuk="+TahunMasuk;
		link += "&TahunIDMulaiBerlaku="+TahunIDMulaiBerlaku;

		window.open("{{ url('rekap_pembimbing/pdf') }}/"+link,"_Blank");
	}

	function excel(){
		var ProdiID = $(".ProdiID").val();
		var keyword = $(".keyword").val();
		var ProgramID = $(".ProgramID").val();
		var TahunMasuk = $(".TahunMasuk").val();
		var TahunIDMulaiBerlaku = $(".TahunIDMulaiBerlaku").val();

		var link = "?1";
		link += "&ProdiID="+ProdiID;
		link += "&keyword="+keyword;
		link += "&ProgramID="+ProgramID;
		link += "&TahunMasuk="+TahunMasuk;
		link += "&TahunIDMulaiBerlaku="+TahunIDMulaiBerlaku;

		window.open("{{ url('rekap_pembimbing/excel') }}/"+link,"_Blank");
	}

	function checkall(chkAll,checkid) {
		if (checkid != null)
		{
			if (checkid.length == null) checkid.checked = chkAll.checked;
			else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;

			$("input:checkbox[name='checkID[]']").parents('tr').removeClass('checked_tabel');
			$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('checked_tabel');
		}
	}
</script>
@endpush

@endsection
