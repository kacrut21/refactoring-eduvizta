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
							<a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('mahasiswa.pdf') }}</a>
							<a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('mahasiswa.excel') }}</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.ProgramID') }}</h5></label>
				<select class="ProgramID form-control">
					<option value=""> -- {{ __('mahasiswa.view_all') }} -- </option>
					@foreach(get_all('program') as $row)
					<option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
					@endforeach
				</select>
			</div>
			
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.ProdiID') }}</h5></label>
				<select class="ProdiID form-control" onchange="changekelas();changebeasiswa();">
				<option value="">-- {{ __('mahasiswa.view_all') }} --</option>
				@foreach(get_all('programstudi') as $row)
				<option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID,'jenjang') }} || {{ $row->Nama }}</option>
				@endforeach
				</select>
			</div>
					
			<!-- <div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Kelas</h5></label>
				<select class="KelasID form-control">
					<option value=""> -- Pilih -- </option>							
				</select>
			</div> -->
					
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.StatusMhswID') }}</h5></label>
				<select class="StatusMhswID form-control" >
					<option value=""> -- {{ __('mahasiswa.view_all') }} -- </option>
					@foreach(get_all('statusmahasiswa') as $row)
					<option value="{{ $row->ID }}">{{ $row->Nama }}</option>
					@endforeach
				</select>
			</div>
			
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.TahunMasuk') }}</h5></label>
				<select class="TahunMasuk form-control">
					<option value=""> -- {{ __('mahasiswa.view_all') }} -- </option>
					@foreach($tahunList as $row)
					<option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
					@endforeach
				</select>
			</div>

			<div class="form-group col-md-4">
			<label class="col-form-label"><h5 class="mb-0">Semester Masuk</h5></label>
			<select class="semesterMasuk form-control" >
					<option value=""> -- Lihat Semua -- </option>							
					<option value="1"> Ganjil </option>							
					<option value="2"> Genap </option>							
				</select>
			</div>
			
			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Status Pindahan</h5></label>
				<!-- onchange="filter()" -->
				<select class="statusPindahan form-control" >
					<option value=""> -- Lihat Semua -- </option>							
					<option value="B"> Baru </option>							
					<option value="P"> Pindahan </option>							
				</select>
			</div>

			<div class="form-group col-md-4">
				<label class="col-form-label"><h5 class="mb-0">Beasiswa</h5></label>
				<!-- onchange="filter()"  -->
				<select class="Beasiswa form-control" id="Beasiswa">
				</select>
			</div>
			
			<div class="form-group col-md-7">
				<label class="col-form-label"><h5 class="mb-0">{{ __('mahasiswa.keyword_legend') }}</h5></label>
				<input type="text" class="form-control keyword"  placeholder="{{ __('mahasiswa.keyword') }} .." />
			</div>
			<div class="form-group col-md-1">
				<label class="col-form-label d-block"><h5 class="mb-0">&nbsp;</h5></label>
				<button class="btn btn-bordered-success waves-effect waves-light" onclick="filter()">{{ __('mahasiswa.search') }}</button>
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

autocompletebyclass('ProgramID','','-- Lihat Semua --');
autocompletebyclass('ProdiID','','-- Lihat Semua --');
autocompletebyclass('KelasID','','-- Lihat Semua --');
autocompletebyclass('StatusMhswID','','-- Lihat Semua --');
autocompletebyclass('TahunMasuk','','-- Lihat Semua --');
autocompletebyclass('statusPindahan','','-- Lihat Semua --');
autocompletebyclass('Beasiswa','','-- Lihat Semua --');
autocompletebyclass('semesterMasuk','','-- Lihat Semua --');

var sudahsatu = 0;
function changekelas(){	
	$.ajax({
		url:"{{ url('c_kelas/changekelas') }}",
		type:"POST",
		data: {
			_token: '{{ csrf_token() }}',
			ProdiID : $(".ProdiID").val()
			},
		success: function(data){
			if($(".ProdiID").val() == '') {
				$('.KelasID').attr('disabled',true);
			}
			else {
				$('.KelasID').removeAttr('disabled');
			}
			$(".KelasID").html(data);
			if(sudahsatu == 0){
				filter();	
			}
		},
		error: function(){
			// c_kelas belum dimigrasi, panggil filter langsung
			if(sudahsatu == 0){
				filter();	
			}
		}
	});
}
changekelas();

function filter(url) {
	if(url == null)
	url = "{{ url($currentPrefix . '/search') }}";
	
	$.ajax({
		type: "POST",
		url: url,
		data: {
			_token: '{{ csrf_token() }}',
			ProgramID : $(".ProgramID").val(),
			ProdiID : $(".ProdiID").val(),
			TahunMasuk : $(".TahunMasuk").val(),
			StatusMhswID : $(".StatusMhswID").val(),
			JenjangID : $(".JenjangID").val(),
			KelasID : $(".KelasID").val(),
			keyword : $(".keyword").val(),
			statusPindahan: $(".statusPindahan").val(),
			SecondGeneration: $(".SecondGeneration").val(),
			Beasiswa: $(".Beasiswa").val(),
			semesterMasuk: $(".semesterMasuk").val(),
		},
		success: function(data) {
			$("#konten").html(data);
		}
	});
	return false;
}

$('.keyword').on('keypress',function(e) {
    if(e.which == 13) {
        filter();
    }
});

function pdf(){
	var programID 		= $(".ProgramID").val();
	var prodiID 		= $(".ProdiID").val();
	var kelasID 		= $(".KelasID").val();
	var tahunMasuk 		= $(".TahunMasuk").val();
	var semesterMasuk 	= $(".semesterMasuk").val();
	var statusMhswID 	= $(".StatusMhswID").val();
	var statusPindahan 	= $(".statusPindahan").val();
	var SecondGeneration = $(".SecondGeneration").val();
	var Beasiswa 		= $(".Beasiswa").val();
	var keyword 		= $(".keyword").val();
	
	if (prodiID == '') {
		alert("Maaf, anda harus memilih program studi untuk cetak ke PDF, Karena PDF Tidak dapat memuat data yang banyak.");
	} else {
		var link			= 'ProgramID=' + programID
							+ '&ProdiID=' + prodiID
							+ '&kelasID=' + kelasID
							+ '&StatusMhswID=' + statusMhswID
							+ '&TahunMasuk=' + tahunMasuk
							+ '&SecondGeneration=' + SecondGeneration
							+ '&semesterMasuk=' + semesterMasuk
							+ '&Beasiswa=' + Beasiswa
							+ '&keyword=' + keyword
							+ '&statusPindahan=' + statusPindahan;
		
		window.open("{{ url($currentPrefix . '/pdf') }}/?" + link,"_Blank");
	}
}
	
function excel()
{
	var programID 		= $(".ProgramID").val();
	var prodiID 		= $(".ProdiID").val();
	var kelasID 		= $(".KelasID").val();
	var tahunMasuk 		= $(".TahunMasuk").val();
	var semesterMasuk 	= $(".semesterMasuk").val();
	var statusMhswID 	= $(".StatusMhswID").val();
	var statusPindahan 	= $(".statusPindahan").val();
	var SecondGeneration = $(".SecondGeneration").val();
	var Beasiswa 		= $(".Beasiswa").val();
	var keyword 		= $(".keyword").val();

	var link			= 'ProgramID=' + programID
							+ '&ProdiID=' + prodiID
							+ '&kelasID=' + kelasID
							+ '&StatusMhswID=' + statusMhswID
							+ '&TahunMasuk=' + tahunMasuk
							+ '&SecondGeneration=' + SecondGeneration
							+ '&semesterMasuk=' + semesterMasuk
							+ '&Beasiswa=' + Beasiswa
							+ '&keyword=' + keyword
							+ '&statusPindahan=' + statusPindahan;
	
	window.open("{{ url($currentPrefix . '/excel') }}/?" + link,"_Blank");
}

function excelfed(){
	var ProgramID = $(".ProgramID").val();
	var ProdiID = $(".ProdiID").val();
	var TahunMasuk = $(".TahunMasuk").val();
	var StatusMhswID = $(".StatusMhswID").val();
	var JenjangID = $(".JenjangID").val();
	window.open("{{ url($currentPrefix . '/excelfed') }}/?ProgramID="+ProgramID+'&ProdiID='+ProdiID+'&TahunMasuk='+TahunMasuk+'&StatusMhswID='+StatusMhswID,"_Blank");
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

function changebeasiswa(){
	$.ajax({
		url:"{{ url($currentPrefix . '/list_diskon') }}",
		type:"POST",
		data: {
			_token: '{{ csrf_token() }}',
			ProdiID : $(".ProdiID").val()
		},
		success: function(data){
			$(".Beasiswa").html(data);
			autocomplete('Beasiswa');
		}
	});
}
changebeasiswa();

</script>
@endpush
