@extends('layouts.template1') 
@section('content') 

<div class="card">
	<div class="card-body">
		<div class="row">
			<div class="col-md-12">
				<div class="button-list">
					@if(($Create ?? 'Tidak') == 'YA')
						<a href="{{ url('alumni_perusahaan/add') }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('header_lang.add') }} Data</a>
					@endif
					@if(($Delete ?? 'Tidak') == 'YA')
						<button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="Silahkan pilih data terlebih dahulu." data-toggle="modal" disabled><i class="mdi mdi-delete"></i> {{ __('header_lang.delete') }}</button>  	
					@endif
				</div>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group col-md-12">
				<label class="col-form-label mt-2"><h4 class="m-0">{{ __('header_lang.keyword_legend') }}</h4></label>
				<input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} ..">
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
	if(url == null) {
	    url = "{{ url('alumni_perusahaan/search') }}";
    }
	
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

function updateStatus(id, status)
{
   var url = "{{ url('alumni_perusahaan/updateStatus') }}";

   swal({
	  title: "Peringatan",
	  text: "Apa Anda Yakin Akan Mengubah Status Perusahaan Ini ?",
	  type: "warning",
	  showCancelButton: true,
	  confirmButtonText: "Ya",
	  cancelButtonText: "Batalkan",
	  closeOnConfirm: false,
	  closeOnCancel: false
	}).then(function(result) {
	  if (result.value) {
		$.ajax({
			type: "POST",
			url: url,
			data: {
				ID : id,
				status : status,
                _token: "{{ csrf_token() }}"
			},
			success: function(data) {
				if(data.status == 'success'){
					swal('Berhasil','Status berhasil diubah','success');
					filter();
				}else{
					swal('Gagal','Gagal mengubah status.','error');
					filter();
				}
			},
			error: function(data) {
				swal('Gagal','Ada Kesalahan Teknis. Silahkan Hubungi Admin untuk lebih lanjut.','error');
			}
		});
	  }
	});
}

// Otomatis load data
filter();

// Initialize TinyMCE jika ada selector tinymce
if (typeof tinymce !== 'undefined') {
    tinymce.init({
        selector: '.tinymce',
        height: 200,
        plugins: [
            'advlist autolink lists link image charmap print preview anchor',
            'searchreplace visualblocks code fullscreen',
            'insertdatetime media table contextmenu paste code'
        ],
        toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
    });
}
</script>
@endpush

@endsection
