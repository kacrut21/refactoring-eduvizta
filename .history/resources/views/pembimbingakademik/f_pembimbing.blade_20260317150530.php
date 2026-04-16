@extends('layouts.template1')
@section('content')

@php
if(empty($row) || !is_object($row)) {
	$row = (object)[
        'ID' => '',
        'TahunID' => '',
        'PembimbingType' => '',
        'PembimbingID' => '',
        'ProgramID' => '',
    ];
	$judul = __('pembimbing.title_add');
	$slog = __('pembimbing.slog_add');
	$btn = __('pembimbing.title_add');
} else {
	$judul = __('pembimbing.title_view');
	$slog = __('pembimbing.slog_view') . '<b>' . ($row->Nama ?? '') . '</b>';
	$btn = __('pembimbing.title_edit');
}

$alertSuccessMessage = app()->getLocale() === 'id'
	? 'Data yang anda inputkan berhasil disimpan.'
	: 'The data you have input successfully saved.';

$alertErrorMessage = app()->getLocale() === 'id'
	? 'Data yang anda inputkan gagal disimpan.'
	: 'The data you have input fails saved.';
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_pembimbing" action="{{ url('pembimbing/save/' . $save) }}" enctype="multipart/form-data">
		@csrf
		<input type="hidden" name="ID" id="ID" value="{{ $row->ID ?? '' }}">
			<h3>{{ __('pembimbing.title') }}</h3>
				<div class="form-row mt-3">
					<div class="form-group col-md-12">
						<label class="col-form-label" for="PembimbingID">{{ __('pembimbing.PembimbingID') }} *</label>
						<div class="controls">
							<select id="PembimbingID" name="PembimbingID" class="form-control select2" >
								<option value="">-- {{ __('pembimbing.select') }} {{ __('pembimbing.PembimbingID') }} --</option>
								@php
									$dosenList = \Illuminate\Support\Facades\DB::table('dosen')
										->whereRaw("ID NOT IN(SELECT PembimbingID FROM pembimbing WHERE PembimbingID IS NOT NULL)");

									if (!empty($row->PembimbingID)) {
										$dosenList->orWhere('ID', $row->PembimbingID);
									}

									$dosenList = $dosenList->get();
								@endphp
								@foreach ($dosenList as $riw)
									@php $select = (($row->PembimbingID ?? '') == $riw->ID) ? "selected" : ""; @endphp
									<option value="{{ $riw->ID ?? '' }}" {{ $select }}>{{ $riw->Nama ?? '' }}</option>
								@endforeach
							</select>
						</div>
					</div>

			</div>
			@if($save == 1)
			<button onClick="btnEdit(saveMode,1)" type="button" class="btn btn-bordered-success waves-effect  width-md waves-light btnEdit">{{ $btn }} Data</button>
			<button type="submit" class="btn btn-bordered-primary waves-effect  width-md waves-light btnSave">{{ __('pembimbing.save') }} {{ __('pembimbing.data') }}</button>
			@endif

			<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect  width-md waves-light">{{ __('pembimbing.back') }}</button>

		</form>
	</div>
</div>
<script type="text/javascript">
const saveMode = "{{ (string) ($save ?? '') }}";
const tahunId = "{{ $row->TahunID ?? '' }}";
const viewUrl = "{{ url('pembimbing/view/' . ($row->ID ?? '')) }}";

function changetahun(tahun) {
	if (typeof window.jQuery === 'undefined') {
		return false;
	}

	if(tahun == null)
	tahun = '';

	$.ajax({
		type: "POST",
		url: "{{ url('c_tahun/changetahun') }}",
		data: {
			tahun : tahun,
			ProgramID : $("#ProgramID").val(),
			_token: "{{ csrf_token() }}"
		},
		success: function(data) {
			$("#TahunID").html(data);
		}
	});
	return false;
}

function submitPembimbingForm(form) {
	var formData = new FormData(form);

	$.ajax({
		type:'POST',
		url: $(form).attr('action'),
		data:formData,
		cache:false,
		contentType: false,
		processData: false,
		success:function(data){
			if(saveMode == '1')
			{
				window.location.href = "{{ url('pembimbing/approvalPA') }}";
			}

			if(saveMode == '2')
			{
				window.location.href = viewUrl;
			}

				alertsuccess("{{ $alertSuccessMessage }}");
		},
		error: function(data){
				alertfail("{{ $alertErrorMessage }}");
		}
	});
}

function syncPembimbingSelectState() {
	if (typeof window.jQuery === 'undefined') {
		return;
	}

	var disabled = $("#PembimbingID").prop('disabled');

	if ($.fn.select2 && $("#PembimbingID").data('select2')) {
		$("#PembimbingID").prop('disabled', disabled).trigger('change.select2');
	}
}

function btnEdit(type,checkid) {
	if (typeof window.jQuery === 'undefined') {
		return;
	}

	$("input:text").attr('disabled',true);
    $("input:file").attr('disabled',true);
    $("input:radio").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
    $("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
	syncPembimbingSelectState();

	if (checkid == 1)
	{
    $("input:text").removeAttr('disabled');
    $("input:file").removeAttr('disabled');
    $("input:radio").removeAttr('disabled');
    $("select").removeAttr('disabled');
    $("textarea").removeAttr('disabled');
	$("button:submit").removeAttr('disabled');
	$(".btnEdit").fadeOut(0);
	$(".btnSave").fadeIn(0);
	syncPembimbingSelectState();
   	}

}

window.addEventListener('load', function () {
	if (typeof window.jQuery === 'undefined') {
		return;
	}

	if ($.fn.select2) {
		$("#PembimbingID").select2({
			width: '100%',
			placeholder: "-- {{ __('pembimbing.select') }} {{ __('pembimbing.PembimbingID') }} --",
			allowClear: true
		});
	}

	changetahun(tahunId);

	if ($.fn.validate) {
		$("#f_pembimbing").validate({
			rules: {
				ProgramID: {
					required: true
        		},TahunID: {
					required: true
        		},PembimbingID: {
					required: true
        		},PembimbingID_a: {
					required: true
        		},
			},
			submitHandler: function(form){
				submitPembimbingForm(form);
			}
		});
	} else {
		$("#f_pembimbing").on('submit', function(e) {
			e.preventDefault();
			submitPembimbingForm(this);
		});
	}

	btnEdit(saveMode);
});

function back() {
	window.location.href = "{{ url(request()->segment(1)) }}";
}
</script>

@endsection
