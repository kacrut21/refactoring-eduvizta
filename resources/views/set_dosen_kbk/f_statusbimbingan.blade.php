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
<div class="card">
	<div class="card-body">
		<h3>{{ $dsn->NIP ?? '' }} / {{ $dsn->Nama ?? '' }}</h3>
		<div class="form-row">
			<div class="form-group col-md-6">
				<label class="col-form-label"><h5 class="mb-0">Program Studi</h5></label>
				<select class="ProdiID form-control" onchange="filter_mahasiswa()">
                    <option value="">-- {{ __('header_lang.view_all') ?? 'Semua' }} --</option>
					@php 
					    $kar = get_id(Session::get('EntityID'), 'karyawan');
					@endphp
					@foreach(get_all('programstudi') as $prd)
						<option value="{{ $prd->ID }}">{{ $prd->ProdiID ?? '' }} || {{ get_field($prd->JenjangID, 'jenjang') }} || {{ $prd->Nama ?? '' }}</option>
					@endforeach
				</select>
			</div>
			<div class="form-group col-md-6">
				<label class="col-form-label"><h5 class="mb-0">Angkatan</h5></label>
				<select class="TahunMasuk form-control" onchange="filter_mahasiswa()">
					<option value=""> -- {{ __('header_lang.view_all') ?? 'Semua' }} -- </option>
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
		</div>
	</div>
</div>
<div class="card">
	<div class="card-body">
		<div id="content"></div>
	</div>
</div>

@push('scripts')
<script type="text/javascript">

function checkall1(chkAll,checkid) {
	checkid=$("input:checkbox[name='checkID1[]']");
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID1[]']").parents('tr').removeClass('checked_tabel');
		$("input:checkbox[name='checkID1[]']:checked").parents('tr').addClass('checked_tabel');
    }
}

function checkall2(chkAll,checkid) {
	checkid=$("input:checkbox[name='checkID2[]']");
	if (checkid != null) 
	{
		if (checkid.length == null) checkid.checked = chkAll.checked;
        else for (i=0;i<checkid.length;i++) checkid[i].checked = chkAll.checked;
		
		$("input:checkbox[name='checkID2[]']").parents('tr').removeClass('checked_tabel');
		$("input:checkbox[name='checkID2[]']:checked").parents('tr').addClass('checked_tabel');
    }
}

function filter_mahasiswa(){	
	$.ajax({
		url:"{{ url($moduleSegment . '/search_statusbimbingan') }}",
		type:"POST",
		data: {
			pemid : '{{ $pemid ?? '' }}',
			TahunID : '{{ $TahunID ?? '' }}',
			ProdiID : $(".ProdiID").val(),
			KelasID : $(".KelasID").val(),
			TahunMasuk : $(".TahunMasuk").val(),
            _token: '{{ csrf_token() }}'
		},
		success: function(data){
			$("#content").html(data);
		}
	});
}

filter_mahasiswa();
</script>
@endpush
@endsection
