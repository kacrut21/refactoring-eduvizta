@extends('layouts.template1')
@section('content')

@php
$row = $row ?? new stdClass();
if(empty($row->id))
{
    $btn = __('header_lang.add');
}
else
{
    $btn = __('header_lang.edit');
}
@endphp

<div class="card">
    <div class="card-body">
    <form id="f_gallery" onsubmit="savedata(this); return false;" action="{{ url('alumni_gallery/save/'.$save) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" id="id" value="{{ $row->id ?? '' }}">
            <h3>Gallery Alumni</h3>
            <div class="form-row mt-3">

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="title">Title *</label>
                    <div class="controls">
                        <input type="text" id="title" required name="title" class="form-control" value="{{ $row->title ?? '' }}" />
                    </div>
                </div>
                
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="gambar">Gambar *</label>
                    <div class="controls">
                        <input type="file" id="gambar" name="gambar" class="form-control" />
                        <input type="hidden" id="foto" name="foto" value="{{ $row->gambar ?? '' }}" />
                        <p class="mt-2">File Sebelumnya : 
                            @if(!empty($row->gambar))
                                <a href="{{ (defined('CLIENT_HOST') ? CLIENT_HOST : url('/dev')) . '/alumni/gallery/' . $row->gambar }}" target="_blank">{{ $row->gambar }}</a>
                            @else
                                (Tidak Ada)
                            @endif
                        </p>
                    </div>
                </div>

            </div>        
            <button onClick="btnEdit({{ $save }}, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
function back() {
    window.location.href = "{{ url('alumni_gallery') }}";
}

function savedata(formz){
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
            if(data.status == 'error'){
                alertfail();
            }else{    
                if("{{ $save }}" == '1')
                {
                    window.location="{{ url('alumni_gallery') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.href = "{{ url('alumni_gallery/view') }}/" + $("#id").val();
                }
                berhasil();
                alertsuccess();
            }
        },
        error: function(data){
            alertfail();
            $(".btnSave").removeAttr("disabled");
        }
    });
}

// Sesuai logika CI3: Disable dulu semua, baru enable jika checkid == 1
function btnEdit(type, checkid) {
    // State Awal: Disable semua input dan tombol simpan
    $("#f_gallery input").attr('disabled', true);
    $("#f_gallery select").attr('disabled', true);
    $("#f_gallery textarea").attr('disabled', true);
    $(".btnSave").hide();
    $(".btnEdit").show();

    // Jika tombol Tambah/Edit diklik (checkid == 1)
    if (checkid == 1) {
        $("#f_gallery input").removeAttr('disabled');
        $("#f_gallery select").removeAttr('disabled');
        $("#f_gallery textarea").removeAttr('disabled');
        $(".btnEdit").fadeOut(0);
        $(".btnSave").fadeIn(0);
    }
}

// Jalankan fungsi saat load (tanpa checkid agar disable dulu)
btnEdit({{ $save }});
</script>
@endpush

@endsection
