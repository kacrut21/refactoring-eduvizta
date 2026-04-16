@extends('layouts.template1')
@section('content')

<div class="card">
	<div class="card-body">
	<ul class="nav nav-tabs">
			<li class="nav-item">
				<a href="{{ url('dosen') }}" class="nav-link active">
					<span class="d-sm-block">Dosen</span>            
				</a>
			</li>
			<li class="nav-item">
				<a href="{{ url('pembimbing') }}" class="nav-link">
					<span class="d-sm-block">Dosen Wali</span> 
				</a>
			</li>
		</ul>
		<div class="tab-content border-none">
			<div role="tabpanel" class="tab-pane fade show active">
				<div class="row">
					<div class="col-md-12">
						<div class="button-list">
							@if($Create == 'YA')
								{{-- a href="{{ url('dosen/add') }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> Tambah Data</a --}}
							@endif
							<div class="btn-group">
								<button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
								<div class="dropdown-menu">
									<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('dosen.pdf') }}</a>
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('dosen.excel') }}</a>
								</div>
							</div>
							{{-- button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete">Hapus</button --}}
							@if($Create == 'YA')
								{{-- a href="{{ url('dosen/add_upload') }}" class="btn btn-bordered-success waves-light waves-effect"><i class="mdi mdi-upload"></i> Upload Data Dosen Dari Excel</a --}}
							@endif
							@if($button_moodle == 1)
								<a onclick="generate_data()" class="btn btn-bordered-secondary waves-light waves-effect"><i class="mdi mdi-application-export"></i> Generate Ke Moodle</a>
							@endif
						</div>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-4">
						<label class="col-form-label"><h5 class="mb-0">{{ __('dosen.Prodi') }}</h5></label>
						<select class="ProdiID form-control" onchange="filter()">
							<option value="">-- Lihat Semua --</option>
							@foreach(get_all('programstudi') as $row)
								<option value="{{ $row->ID ?? '' }}">{{ $row->ProdiID ?? '' }} || {{ get_field($row->JenjangID ?? '', 'jenjang') }} || {{ $row->Nama ?? '' }}</option>
							@endforeach
						</select>
					</div>
					
					<div class="form-group col-md-4">
						<label class="col-form-label"><h5 class="mb-0">{{ __('dosen.Jabatan') }}</h5></label>
						<select class="JabatanID form-control" onchange="filter()">
							<option value=""> -- Lihat Semua -- </option>
							@foreach(get_all('jabatan') as $row)
								<option value="{{ $row->ID ?? '' }}">{{ $row->Nama ?? '' }} || {{ $row->singkatan ?? '' }}</option>
							@endforeach
						</select>
					</div>
					
					<div class="form-group col-md-4">
						<label class="col-form-label"><h5 class="mb-0">{{ __('dosen.StatusAktif') }}</h5></label>
						<select class="StatusAktif form-control" onchange="filter()">
							<option value=""> -- Lihat Semua -- </option>
							@foreach(get_all('ref_status_aktif_pegawai') as $val)
								<option value="{{ $val->ID ?? '' }}"> {{ $val->Nama ?? '' }} </option>
							@endforeach
						</select>
					</div>
					
					<div class="form-group col-md-12">
						<label class="col-form-label"><h5 class="mb-0">{{ __('dosen.keyword_legend') }}</h5></label>
				<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('dosen.keyword') }} .." />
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

@endsection

@push('scripts')
<script type="text/javascript">

function filter(url) {
	if(url == null)
	url = "{{ url('dosen/filter') }}";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			prodi : $(".ProdiID").val(),
			jabatan : $(".JabatanID").val(),
			status : $(".Status").val(),
			status_aktif : $(".StatusAktif").val(),
			cari : $(".keyword").val(),
			_token: "{{ csrf_token() }}",
		},
		success: function(data) {
			$('html, body').animate({
				scrollTop: $("#konten").offset().top
			}, 5);
			$("#konten").html(data);
		}
	});
	return false;
}

function checkall(chkAll,checkid) {
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
		$("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}filter();

function pdf(){
	if ($('.ProdiID').val() == '' && false) {
		swal('', "Maaf, anda harus memilih program studi untuk cetak ke PDF.", 'info');
		return;
	}
	window.open('{{ url("dosen/pdf") }}?ProdiID='+$('.ProdiID').val()+'&JabatanID='+$('.JabatanID').val()+'&keyword='+$(".keyword").val()+'&status_aktif='+$(".StatusAktif").val(),"_Blank");
}

function pdf2(){
	window.open('{{ url("dosen/cetak_izin") }}?keyword='+$(".keyword").val(),"_Blank");
}

function excel(){
	window.open('{{ url("dosen/excel") }}?ProdiID='+$('.ProdiID').val()+'&JabatanID='+$('.JabatanID').val()+'&keyword='+$(".keyword").val()+'&status_aktif='+$(".StatusAktif").val(),"_Blank");
}

function generate_data(){
	$.ajax({
		type: "POST",
		url: "{{ url('dosen/generate') }}", 
		dataType: 'json',
		data: { _token: "{{ csrf_token() }}" },
		beforeSend: function(r){
			$(".loading").show();
		},
		success:function(data){
			$(".loading").hide();
			var type = data.status; 
			var alert = data.message; 
			
			$(".loading").hide();
			swal({
				title: "Informasi !",
				text: alert,
				type: type
				}).then(function(){
			});
		},
		error: function(data){
			$(".loading").hide();
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#ec9b9b" }, 1000 );
			$( ".alert-error" ).animate({ backgroundColor: "#df3d3d" }, 1000 );
			
			$(".alert-error").show();
			$(".alert-error-content").html("Terjadi kesalahan dalam proses generate data. Jika berlanjut hubungi Administrator.");
			window.setTimeout(function() { $(".alert-error").slideUp( "slow" ); }, 6000);
		}
	});
	return false;
}
</script>
@endpush
