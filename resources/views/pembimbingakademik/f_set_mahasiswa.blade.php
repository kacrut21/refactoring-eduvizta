@extends('layouts.template1')
@section('content')

@php
if (empty($row) || !is_object($row)) {
    $row = (object) [];
}

if (!isset($row->ID)) {
    $row->ID = '';
}

if (!isset($row->Nama)) {
    $row->Nama = '';
}

if (empty($row->ID)) {
    $judul = __('pembimbing.title_add');
    $slog = __('pembimbing.slog_add');
    $btn = __('pembimbing.add');
} else {
    $judul = __('pembimbing.title_view');
    $slog = __('pembimbing.slog_view') . '<b>' . $row->Nama . '</b>';
    $btn = __('pembimbing.edit');
}

$mahasiswaService = app(\App\Services\MahasiswaService::class);
$tahunList = $mahasiswaService->get_tahun();

$levelKode = explode(',', \Illuminate\Support\Facades\Session::get('LevelKode') ?? '');
if (!in_array('SPR', $levelKode)) {
    $kar = get_id(\Illuminate\Support\Facades\Session::get('UserID'), 'user');
    $where = isset($kar->ProdiID) && $kar->ProdiID !== '' ? "ID IN ($kar->ProdiID)" : null;
    $prodiQuery = \Illuminate\Support\Facades\DB::table('programstudi');
    if ($where) {
        $prodiQuery->whereRaw($where);
    }
    $get_prodi = $prodiQuery->get();
} else {
    $get_prodi = \Illuminate\Support\Facades\DB::table('programstudi')->get();
}
@endphp

<div class="row">
	<div class="col-md-6">
		<form id="f_pembimbing1" enctype="multipart/form-data">
			<div class="card">
				<div class="card-header">Mahasiswa Yang Belum Memiliki Bimbingan</div>
				<div class="card-body">
					<div class="form-row">
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">{{ __('mahasiswa.ProgramID') }} & {{ __('mahasiswa.ProdiID') }}</h5></label>
							<div class="row">
								<div class="col-md-6">
									<select id="ProgramID" class="form-control">
										<option value=""> -- {{ __('mahasiswa.select') }} {{ __('mahasiswa.ProgramID') }} -- </option>
										@foreach(get_all('program') as $rowProgram)
											@php
												$rowProgram = (object) ((array) $rowProgram + [
													'ID' => '',
													'ProgramID' => '',
													'Nama' => '',
												]);
											@endphp
											<option value="{{ $rowProgram->ID }}">{{ $rowProgram->ProgramID }} || {{ $rowProgram->Nama }}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-6">
									<select id="ProdiID" class="form-control">
										@foreach($get_prodi as $rowProdi)
											@php
												$rowProdi = (object) ((array) $rowProdi + [
													'ID' => '',
													'ProdiID' => '',
													'JenjangID' => '',
													'Nama' => '',
												]);
											@endphp
											<option value="{{ $rowProdi->ID }}">{{ $rowProdi->ProdiID }} || {{ get_field($rowProdi->JenjangID, 'jenjang') }} || {{ $rowProdi->Nama }}</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Angkatan</h5></label>
							<div class="row">
								<div class="col-md-3">
									<select class="TahunMasuk form-control" id="TahunMasuk">
										@foreach($tahunList as $rowTahun)
											<option value="{{ $rowTahun->TahunMasuk ?? '' }}">{{ $rowTahun->TahunMasuk ?? '' }}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-6">
									<input type="text" name="keyword" id="keyword" class="form-control" placeholder="{{ __('mahasiswa.keyword') }}">
								</div>
								<div class="col-md-3">
									<button onclick="filter_mahasiswa();" class="btn btn-bordered-danger waves-effect waves-light btn-block" type="button"><i class="fa fa-search"></i> Cari</button>
								</div>
							</div>
						</div>
					</div>
					<div class="mahasiswa"></div>
				</div>
			</div>
		</form>
	</div>
	<div class="col-md-2">
		<div class="card">
			<div class="card-body">
				<button type="button" id="move_tambah" onclick="$('#f_pembimbing1').submit()" class="btn btn-bordered-success waves-effect waves-light btn-block btnEdit"> Move >> </button>
				<button type="button" id="move_delete" onclick="$('#f_pembimbing2').submit()" class="btn btn-bordered-primary waves-effect waves-light btn-block btnSave"> << Move </button>
				<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect waves-light btn-block">{{ __('pembimbing.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<form id="f_pembimbing2" enctype="multipart/form-data">
			<div class="card">
				<div class="card-header">Mahasiswa Yang Dibimbing</div>
				<div class="card-body">
					<div class="form-row">
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Pilih dosen wali</h5></label>
							<select id="pa" class="form-control">
								<option value=""> -- Pilih Dosen P.Akademik -- </option>
								@foreach(($pembimbing ?? []) as $rowPembimbing)
									@php
										$rowPembimbing = (object) ((array) $rowPembimbing + [
											'ID' => '',
											'Nama' => '',
										]);
										$s = (($PembimbingIDactive ?? '') == $rowPembimbing->ID) ? 'selected' : '';
									@endphp
									<option value="{{ $rowPembimbing->ID }}" {{ $s }}>{{ $rowPembimbing->Nama }}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Mahasiswa Yang Dibimbing</h5></label>
							<div class="row">
								<div class="col-md-8">
									<input type="text" name="keyword" id="keyword2" class="form-control" placeholder="{{ __('mahasiswa.keyword') }}">
								</div>
								<div class="col-md-4">
									<button class="btn btn-bordered-danger waves-effect waves-light" type="button" onclick="filter_mahasiswa2()"><i class="fa fa-search"></i> Cari</button>
								</div>
							</div>
						</div>
					</div>
					<div class="mahasiswa2"></div>
				</div>
			</div>
		</form>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
$(document).ready(function() {
	$('#f_pembimbing1').submit(function() {
		$.ajax({
			type:'POST',
			url: "{{ url('pembimbing/save/3') }}?PembimbingID="+$("#pa").val(),
			data: $("input:checkbox[name='checkID1[]']:checked").serialize() + '&_token={{ csrf_token() }}',
			beforeSend:function(e){
				$("#move_tambah").html("<i class='fa fa-spin fa-spinner'></i> Loading...");
				$("#move_tambah").prop("disabled",true);
			},
			success:function(data){
				if("{{ $save ?? '' }}" == '1')
				{
					window.location.href = "{{ url('pembimbing/add_student') }}/" + $("#pa").val();
				}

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
				$(".alert-success-content").html("Data yang anda inputkan berhasil disimpan.");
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
				$(".alert-error-content").html("Data yang anda inputkan gagal disimpan.");
				window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
			}
		});
		return false;
	});

	$('#f_pembimbing2').submit(function() {
		$.ajax({
			type:'POST',
			url: "{{ url('pembimbing/delete_student') }}",
			data: $("input:checkbox[name='checkID2[]']:checked").serialize() + '&PembimbingID=' + $("#pa").val() + '&_token={{ csrf_token() }}',
			beforeSend:function(e){
				$("#move_delete").html("<i class='fa fa-spin fa-spinner'></i> Loading...");
				$("#move_delete").prop("disabled",true);
			},
			success:function(data){
				if("{{ $save ?? '' }}" == '1')
				{
					window.location.href = "{{ url('pembimbing/add_student') }}/" + $("#pa").val();
				}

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
				$(".alert-success-content").html("Data yang anda inputkan berhasil disimpan.");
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
				$(".alert-error-content").html("Data yang anda inputkan gagal disimpan.");
				window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
			}
		});
		return false;
	});
});

function checkall1(chkAll,checkid) {
	checkid=$("input:checkbox[name='checkID1[]']");
	if (checkid != null)
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;

		$("input:checkbox[name='checkID1[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID1[]']:checked").parents('tr').addClass('table-danger');
    }
}

function checkall2(chkAll,checkid) {
	checkid=$("input:checkbox[name='checkID2[]']");
	if (checkid != null)
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;

		$("input:checkbox[name='checkID2[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID2[]']:checked").parents('tr').addClass('table-danger');
    }
}

function toggleCheckAllMahasiswa(chkAll) {
	var tipe = $(chkAll).data('tipe');

	if (tipe == '1') {
		checkall1(chkAll);
	}

	if (tipe == '2') {
		checkall2(chkAll);
	}
}

function filter_mahasiswa(url) {
	if(url == null)
	url = "{{ url('pembimbing/paging') }}";

	$.ajax({
		type: "POST",
		url: url,
		data: {
			ProgramID : $("#ProgramID").val(),
			ProdiID : $("#ProdiID").val(),
			TahunMasuk : $("#TahunMasuk").val(),
			keyword : $("#keyword").val(),
			_token: "{{ csrf_token() }}"
		},
		beforeSend:function(e){
		$(".mahasiswa").html("<i class='fa fa-spin fa-spinner'></i> Memuat data...");
		},
		success: function(data) {
			$(".mahasiswa").html(data);
		}
	});
	return false;
}

function filter_mahasiswa2(url) {
	if(url == null)
	url = "{{ url('pembimbing/paging2') }}";

	$.ajax({
		type: "POST",
		url: url,
		data: {
			keyword : $("#keyword2").val(),
			PembimbingID : $("#pa").val(),
			_token: "{{ csrf_token() }}"
		},
		beforeSend:function(e){
		$(".mahasiswa2").html("<i class='fa fa-spin fa-spinner'></i> Memuat data...");
		},
		success: function(data) {
			$(".mahasiswa2").html(data);
		}
	});
	return false;
}

function back() {
	window.location.href = "{{ url('pembimbing') }}";
}

filter_mahasiswa("{{ url('pembimbing/paging/0') }}");
filter_mahasiswa2("{{ url('pembimbing/paging2/0') }}");
</script>
@endpush

@endsection
