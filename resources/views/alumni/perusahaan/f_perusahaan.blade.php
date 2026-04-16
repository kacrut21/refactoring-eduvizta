@extends('layouts.template1')
@section('content')
@php
if(empty($row))
{
    $row = (object)[
        'id' => '',	
        'nama' => '',
        'alamat' => '',
        'kota' => '',
        'namauser' => '',
        'jabatanuser' => '',
        'telepon' => '',
        'logo' => '',
        'email' => '',
        'status' => ''
    ];
	
	$judul = __('header_lang.add');
	$btn = __('header_lang.add');
}
else
{
	$judul = __('header_lang.edit');
	$btn = __('header_lang.edit');
}
@endphp

<div class="card">
	<div class="card-body">
		<form id="f_perusahaan" onsubmit="savedata(this); return false;" method="POST" action="{{ url('alumni_perusahaan/save/'.$save) }}" enctype="multipart/form-data">
            @csrf
		    <input type="hidden" name="id" id="id" value="{{ $row->id }}">
			<h3>Perusahaan</h3>
				<div class="form-row mt-3">

				    <div class="form-group col-md-12">
                        <label class="col-form-label" for="nama">Nama Perusahaan *</label>
                        <div class="controls">
                            <input type="text" id="nama" name="nama" class="form-control" value="{{ $row->nama ?? '' }}" required />
                        </div>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="alamat">Alamat Perusahaan *</label>
                        <div class="controls">
                            <textarea id="alamat" name="alamat" class="form-control" required>{{ $row->alamat ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="kota">Kota *</label>
                        <div class="controls">
                            <input type="text" id="kota" name="kota" class="form-control" value="{{ $row->kota ?? '' }}" required />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="namauser">Nama Pendaftar *</label>
                        <div class="controls">
                            <input type="text" id="namauser" name="namauser" class="form-control" value="{{ $row->namauser ?? '' }}" required />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="jabatanuser">Jabatan Pendaftar *</label>
                        <div class="controls">
                            <input type="text" id="jabatanuser" name="jabatanuser" class="form-control" value="{{ $row->jabatanuser ?? '' }}" required />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="telepon">Nomor Telepon *</label>
                        <div class="controls">
                            <input type="text" id="telepon" name="telepon" class="form-control" value="{{ $row->telepon ?? '' }}" required />
                        </div>
                    </div>
                    
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="gambar">Logo</label>
                        <div class="controls">
                            <input type="file" id="gambar" name="gambar" class="form-control" />
                            <input type="hidden" id="foto" name="foto" value="{{ $row->logo ?? '' }}" />
                            <p>File Sebelumnya : {!! (($row->logo ?? '') != "") ? "<a href='".CLIENT_HOST."/alumni/perusahaan/".$row->id."/foto/".$row->logo."' target='_blank'>".$row->logo."</a>" : "(Tidak Ada)" !!}</p>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="email">Email *</label>
                        <div class="controls">
                            <input type="email" id="email" name="email" class="form-control email" value="{{ $row->email ?? '' }}" required />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="password">Password {{ ($save == 1) ? '*' : '' }}</label>
                        <div class="controls">
                            <input type="password" id="password" name="password" class="form-control password" {{ ($save == 1) ? 'required' : '' }}/>
                            @if($save != 1)
                                <p>*Kosongkan jika tidak ingin mengubah password</p>
                            @endif
                        </div>
                    </div>
					
			</div>	
			<button onClick="btnEdit({{ $save }}, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data</button>
			<button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave" style="display:none;">{{ __('header_lang.save') }} Data</button>
			<button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
				
		</form>
	</div>
</div>

@push('scripts')
<script type="text/javascript">
function savedata(formz){
    if(typeof tinyMCE !== 'undefined') tinyMCE.triggerSave();
    var formData = new FormData(formz);	
	$.ajax({
		type:'POST',
		url: $(formz).attr('action'),
		data:formData,
		cache:false,
		contentType: false,
		processData: false,		
		beforeSend: function(r){
		    silahkantunggu();
		},
		success:function(data){
            if(data.status !== 'success'){
                alertfail(data.message || 'Terjadi kesalahan!');
                berhasil();
            }else{	
                if("{{ $save }}" == '1')
                {
                    window.location="{{ url('alumni_perusahaan') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.href = "{{ url('alumni_perusahaan/view') }}/" + $("#id").val();
                }
                berhasil();
                alertsuccess(data.message);
            }
		},
		error: function(data){
			$(".btnSave").html("{{ __('header_lang.save') }} Data");
			$(".btnSave").removeAttr("disabled");
			alertfail("{{ __('header_lang.alert-error') }}");
		}
	});
}

function btnEdit(type, checkid) {
	$(".email").attr('disabled',true);
	$(".password").attr('disabled',true);
	$("input:text").attr('disabled',true);
    $("input:file").attr('disabled',true);
    $("input:radio").attr('disabled',true);
    $("input:checkbox").attr('disabled',true);
	$("button:submit").attr('disabled',true);
    $("select").attr('disabled',true);
    $("textarea").attr('disabled',true);
	$(".btnSave").css('display','none');
    $(".btnEdit").show();
	
	if (checkid == 1) 
	{
        $(".email").removeAttr('disabled');
        $(".password").removeAttr('disabled');
        $("input:text").removeAttr('disabled');
        $("input:file").removeAttr('disabled');
        $("input:radio").removeAttr('disabled');
        $("input:checkbox").removeAttr('disabled');
        $("select").removeAttr('disabled');
        $("textarea").removeAttr('disabled');
        $("button:submit").removeAttr('disabled');
        $(".btnEdit").fadeOut(0);
        $(".btnSave").fadeIn(0);
   	}
}
btnEdit({{ $save }});

function back() {
    window.location.href = "{{ url('alumni_perusahaan') }}";
}

function silahkantunggu(){
    $(".btnSave").html('<i class="fa fa-spinner fa-spin"></i> Silahkan tunggu...');
    $(".btnSave").attr("disabled","disabled");
}

function berhasil(){
    $(".btnSave").html("{{ __('header_lang.save') }} Data");
    $(".btnSave").removeAttr("disabled");
}

$(".datepicker").datepicker({
    dateFormat: 'dd/mm/yy',
    yearRange: '1980:{{ date("Y")+5 }}',
    changeMonth: true,
    changeYear: true
});	

$('.timepicker').datetimepicker({
    format:'H:i',
    datepicker:false,
    mask:'29:59'
});
</script>
@endpush
@endsection
