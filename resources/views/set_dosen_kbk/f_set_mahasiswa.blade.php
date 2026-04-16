@php
    $moduleSegment = request()->segment(1) ?: 'set_dosen_kbk';
    
    // Safely structure $row fallback
    $row = $row ?? (object) [
        'ID' => '',
        'Nama' => ''
    ];

    if (empty($row->ID)) {
        $judul = __('header_lang.title_add') ?? 'Tambah';
        $slog = __('header_lang.slog_add') ?? 'Tambah Data';
        $btn = __('header_lang.add') ?? 'Tambah';
    } else {
        $judul = __('header_lang.title_view') ?? 'Ubah';
        $slog = (__('header_lang.slog_view') ?? 'Ubah Data') . ' <b>' . ($row->Nama ?? '') . '</b>';
        $btn = __('header_lang.edit') ?? 'Ubah';
    }
@endphp

@extends('layouts.template1')
@section('content')
<div class="row">
	<div class="col-md-12">
		<div class="alert alert-info">
            <h3>Tahun Akademik {{ get_field($TahunID ?? '', 'tahun') }}</h3>
		</div>
	</div>
	<div class="col-md-6">
		<form id="f_pembimbing1" enctype="multipart/form-data">
        @csrf
			<div class="card">
				<div class="card-header">Mahasiswa Mengambil KRS TA/Skripsi/Tesis Yang Belum Memiliki Dosen KBK</div>
				<div class="card-body">
					<div class="form-row">
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">{{ __('header_lang.ProgramID') ?? 'ProgramID' }} & {{ __('header_lang.ProdiID') ?? 'ProdiID' }}</h5></label>
							<div class="row">
								<div class="col-md-6">
									<select id="ProgramID" class="form-control">
										<option value=""> -- Pilih ProgramID -- </option>
                                        @foreach(get_all('program') as $prg)
                                            <option value="{{ $prg->ID }}">{{ $prg->ProgramID ?: '' }} || {{ $prg->Nama ?? '' }}</option>
                                        @endforeach
									</select>
								</div>
								<div class="col-md-6">
									<select id="ProdiID" class="form-control">
                                        @php
                                            $get_prodi = get_all('programstudi');
                                            $levelKode = explode(',', (string)Session::get('LevelKode'));
                                            if (!in_array('SPR', $levelKode)) {
                                                $kar = get_id(Session::get('EntityID'), 'karyawan');
                                                $prodiArr = explode(',', $kar->ProdiID ?? '');
                                                $get_prodi = collect($get_prodi)->whereIn('ID', $prodiArr)->all();
                                            }
                                        @endphp
                                        @foreach($get_prodi as $prd)
                                            <option value="{{ $prd->ID }}">{{ $prd->ProdiID ?? '' }} || {{ get_field($prd->JenjangID, 'jenjang') }} || {{ $prd->Nama ?? '' }}</option>
                                        @endforeach
									</select>
								</div>
							</div>
						</div>
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Angkatan</h5></label>
								<div class="row">
									<div class="col-md-3">
										<select class="TahunMasuk form-control" id='TahunMasuk'>
											<option value=""> -- Angkatan -- </option>
                                            @php
                                                $tahun_masuk_opts = \Illuminate\Support\Facades\DB::table('mahasiswa')->select('TahunMasuk')->distinct()->orderBy('TahunMasuk', 'DESC')->get();
                                            @endphp
                                            @foreach($tahun_masuk_opts as $thm)
                                                @if(!empty($thm->TahunMasuk))
                                                <option value="{{ $thm->TahunMasuk }}">{{ $thm->TahunMasuk }}</option>
                                                @endif
                                            @endforeach
										</select>
									</div>
									<div class="col-md-6">
										<input type="text" name="keyword" id="keyword" class="form-control" placeholder="Kata Kunci"> 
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
				<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect waves-light btn-block">{{ __('header_lang.back') ?? 'Kembali' }} <icon class="icon-share-alt icon-white-t"></icon></button>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<form id="f_pembimbing2" enctype="multipart/form-data">
        @csrf
			<div class="card">
				<div class="card-header">Mahasiswa TA/Skripsi/Tesis Yang sudah Memiliki Dosen KBK</div>
				<div class="card-body">
					<div class="form-row">
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Pilih Dosen KBK</h5></label>
							<select id="pa" class="form-control">
                                @php
                                    $dosen_list = app('App\Services\SetDosenKbkService')->get_data(1000, 0, '');
                                @endphp
                                @foreach($dosen_list as $dsn)
                                    @php
                                        $s = ($PembimbingIDactive == $dsn->ID) ? 'selected' : '';
                                    @endphp
                                    <option value="{{ $dsn->ID }}" {{ $s }}>{{ $dsn->Nama ?? '' }}</option>
                                @endforeach
							</select>
						</div>
						<div class="form-group col-md-12">
							<label class="col-form-label"><h5 class="mb-0 mt-0">Mahasiswa Yang Dibimbing</h5></label>
							<div class="row">
								<div class="col-md-8">
									<input type="text" name="keyword" id="keyword2" class="form-control" placeholder="Kata Kunci">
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
		url: "{{ url($moduleSegment . '/save') }}/" + $("#pa").val() + '/{{ $TahunID ?? '' }}',
		data: $("input:checkbox[name='checkID1[]']:checked").serialize() + '&_token={{ csrf_token() }}',
		beforeSend:function(e){
			$("#move_tambah").html("<i class='fa fa-spin fa-spinner'></i> Loading...");
			$("#move_tambah").prop("disabled",true);
		},
		success:function(data){
			if({{ $save ?? 0 }} == 1)
			{
				window.location.href = "{{ url($moduleSegment . '/add_student') }}/" + $("#pa").val() + '/{{ $TahunID ?? '' }}';
			}
			
			$( ".alert-success" ).animate({ backgroundColor: "#dff0d8" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#b6ef9e" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#dff0d8" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#b6ef9e" }, 1000 );
			
			$(".alert-success").show();
			$(".alert-success-content").html("{{ __('header_lang.alert-success') ?? 'Berhasil' }}");
			window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
		},
		error: function(data){
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("{{ __('header_lang.alert-error') ?? 'Gagal' }}");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
		}
	});
	return false;
});
	
$('#f_pembimbing2').submit(function() {
    $.ajax({
		type:'POST',
		url: "{{ url($moduleSegment . '/delete') }}/?PembimbingID=" + $("#pa").val() + '/{{ $TahunID ?? '' }}',
		data: $("input:checkbox[name='checkID2[]']:checked").serialize() + '&_token={{ csrf_token() }}',
		beforeSend:function(e){
			$("#move_delete").html("<i class='fa fa-spin fa-spinner'></i> Loading...");
			$("#move_delete").prop("disabled",true);
		},
		success:function(data){
			if({{ $save ?? 0 }} == 1)
			{
				window.location.href = "{{ url($moduleSegment . '/add_student') }}/" + $("#pa").val() + '/{{ $TahunID ?? '' }}';
			}
			
			$( ".alert-success" ).animate({ backgroundColor: "#dff0d8" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#b6ef9e" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#dff0d8" }, 1000 );
			$( ".alert-success" ).animate({ backgroundColor: "#b6ef9e" }, 1000 );
			
			$(".alert-success").show();
			$(".alert-success-content").html("{{ __('header_lang.alert-success') ?? 'Berhasil' }}");
			window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
		},
		error: function(data){
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("{{ __('header_lang.alert-error') ?? 'Gagal' }}");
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

function filter_mahasiswa(url) {
	if(url == null)
	    url = "{{ url($moduleSegment . '/paging') }}";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			ProgramID : $("#ProgramID").val(),
			ProdiID : $("#ProdiID").val(),
			TahunMasuk : $("#TahunMasuk").val(),
			keyword : $("#keyword").val(),
			TahunID : '{{ $TahunID ?? '' }}',
            _token: '{{ csrf_token() }}'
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
	    url = "{{ url($moduleSegment . '/paging2') }}";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			keyword : $("#keyword2").val(),
			PembimbingID : $("#pa").val(),
			TahunID : '{{ $TahunID ?? '' }}',
            _token: '{{ csrf_token() }}'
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

filter_mahasiswa("{{ url($moduleSegment . '/paging/0') }}");
filter_mahasiswa2("{{ url($moduleSegment . '/paging2/0') }}");
</script>
@endpush
@endsection
