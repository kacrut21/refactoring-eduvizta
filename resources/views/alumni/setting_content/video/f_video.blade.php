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
    <form id="f_video" onsubmit="savedata(this); return false;" action="{{ url('alumni_video/save/'.$save) }}">
        @csrf
        <input type="hidden" name="id" id="id" value="{{ $row->id ?? '' }}">
            <h3>Video Alumni</h3>
            <div class="form-row mt-3">

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="judul">Judul *</label>
                    <div class="controls">
                        <input type="text" id="judul" required name="judul" class="form-control" value="{{ $row->judul ?? '' }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="deskripsi">Deskripsi</label>
                    <div class="controls">
                        <textarea id="deskripsi" name="deskripsi" class="form-control">{{ $row->deskripsi ?? '' }}</textarea>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="urlvideo">URL Video *</label>
                    <div class="controls">
                        <input type="text" id="urlvideo" required name="urlvideo" class="form-control" value="{{ $row->urlvideo ?? '' }}" placeholder="https://www.youtube.com/watch?v=..." />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="status">Status</label>
                    <div class="controls">
                        <select name="status" id="status" class="form-control">
                            <option value="1" {{ ($row->status ?? 0) == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ ($row->status ?? 0) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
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
    window.location.href = "{{ url('alumni_video') }}";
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
                    window.location="{{ url('alumni_video') }}";
                }
                
                if("{{ $save }}" == '2')
                {
                    window.location.href = "{{ url('alumni_video/view') }}/" + $("#id").val();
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

function btnEdit(type, checkid) {
    // State Awal: Disable semua input dan tombol simpan
    $("#f_video input, #f_video select, #f_video textarea").attr('disabled', true);
    $(".btnSave").hide();
    $(".btnEdit").show();

    // Jika tombol Tambah/Edit diklik (checkid == 1)
    if (checkid == 1) {
        $("#f_video input, #f_video select, #f_video textarea").removeAttr('disabled');
        $(".btnEdit").fadeOut(0);
        $(".btnSave").fadeIn(0);
    }
}

btnEdit({{ $save }});
</script>
@endpush

@endsection
