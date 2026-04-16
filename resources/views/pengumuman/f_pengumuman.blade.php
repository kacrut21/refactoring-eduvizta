@extends('layouts.template1')
@section('content')

@php
if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'perihal' => '',
        'keterangan' => '',
        'Tanggal' => '',
        'TanggalExpire' => '',
        'File' => '',
        'TabelUserID' => '',
        'EntityID' => '',
        'Nama' => '',
    ];
    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}
@endphp

<div class="card">
    <div class="card-body">
        <div id="pengumuman-config"
            data-save="{{ $save }}"
            data-index-url="{{ url(request()->segment(1)) }}"
            data-view-url="{{ url(request()->segment(1) . '/view/' . $row->ID) }}"
            data-save-label="{{ __('header_lang.save') }}"></div>

        <form id="f_pengumuman" action="{{ url(request()->segment(1) . '/save/' . $save) }}" enctype="multipart/form-data">
        @csrf
            <input class="col-md-12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
            <input type="hidden" name="EntityID" id="EntityID" value="{{ $row->EntityID }}">
            <h3>{{ __('pengumuman.title') }}</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="perihal">{{ __('pengumuman.perihal') }} *</label>
                    <div class="controls">
                        <select id="perihal" name="perihal" class="form-control">
                            <option @selected($row->perihal == 'Pengumuman') value="Pengumuman">Pengumuman</option>
                            <option @selected($row->perihal == 'Hasil Ujian') value="Hasil Ujian">Hasil Ujian</option>
                            <option @selected($row->perihal == 'Pelunasan Biaya') value="Pelunasan Biaya">Pelunasan Biaya</option>
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">{{ __('pengumuman.Nama') }} *</label>
                    <div class="controls">
                        <input type="text" id="Nama" name="Nama" class="form-control" value="{{ $row->Nama }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="keterangan">{{ __('pengumuman.keterangan') }} *</label>
                    <div class="controls">
                        <textarea id="keterangan" name="keterangan" class="form-control">{{ $row->keterangan }}</textarea>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Tanggal">{{ __('pengumuman.Tanggal') }} *</label>
                    <div class="controls">
                        <input type="text" id="Tanggal" name="Tanggal" class="form-control" value="{{ $row->Tanggal ? gantitanggal($row->Tanggal, 'd/m/Y') : '' }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TanggalExpire">{{ __('pengumuman.TanggalExpire') }} *</label>
                    <div class="controls">
                        <input type="text" id="TanggalExpire" name="TanggalExpire" class="form-control" value="{{ $row->TanggalExpire ? gantitanggal($row->TanggalExpire, 'd/m/Y') : '' }}" />
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="TabelUserID">{{ __('pengumuman.TabelUserID') }} *</label>
                    <div class="controls">
                        <select id="TabelUserID" name="TabelUserID" class="form-control">
                            <option value="">-- {{ __('pengumuman.select') . ' ' . __('pengumuman.TabelUserID') }} --</option>
                            @foreach($tipeuserOptions as $raw)
                                <option value="{{ $raw->ID }}" @selected((string) $raw->ID === (string) $row->TabelUserID)>{{ $raw->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="File">{{ __('pengumuman.File') }}</label>
                    <div class="controls">
                        <input type="file" id="File" name="File" class="form-control" />
                        <br>&nbsp;
                        File sebelumnya :
                        @if(!empty($row->File))
                            <a target="_blank" href="{{ asset('pengumuman/' . $row->File) }}">{{ $row->File }}</a>
                        @else
                            Tidak Ada
                        @endif
                        <input type="hidden" value="{{ $row->File }}" name="fileLama">
                    </div>
                </div>
            </div>
            <button onClick="btnEdit(pengumumanConfig.dataset.save,1)" type="button" class="btn btn-success btn-phone-block btnEdit">{{ $btn }} Data <icon class="icon-ok-circle icon-white-t"></icon></button>
            <button type="submit" class="btn btn-primary btn-phone-block btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
            <button type="button" onClick="back()" class="btn btn-danger btn-phone-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var pengumumanConfig = document.getElementById('pengumuman-config');

kalender('Tanggal');
kalender('TanggalExpire');

$('#f_pengumuman').validate({
    rules: {
        perihal: { required: true },
        keterangan: { required: true },
        Tanggal: { required: true },
        TanggalExpire: { required: true },
        TabelUserID: { required: true },
        Nama: { required: true }
    },
    submitHandler: function(form){
        var formData = new FormData(form);
        $.ajax({
            type:'POST',
            url: $(form).attr('action'),
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            beforeSend:function(){
                $('.btnSave').attr('disabled','disabled');
                $('.btnSave').html('<i class="fa fa-spin fa-spinner"></i> Loading...');
            },
            success:function(){
                if(pengumumanConfig.dataset.save == '1')
                {
                    window.location = pengumumanConfig.dataset.indexUrl;
                }

                if(pengumumanConfig.dataset.save == '2')
                {
                    window.location = pengumumanConfig.dataset.viewUrl;
                }
                alertsuccess();
            },
            error: function(){
                $('.btnSave').html(pengumumanConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
                $('.btnSave').removeAttr('disabled');
                alertfail("{{ __('header_lang.alert-error') }}");
            }
        });
    }
});

function btnEdit(type,checkid) {
    $('input:text').attr('disabled',true);
    $('input:file').attr('disabled',true);
    $('input:radio').attr('disabled',true);
    $('button:submit').attr('disabled',true);
    $('select').attr('disabled',true);
    $('textarea').attr('disabled',true);
    $('.btnSave').css('display','none');

    if (checkid == 1)
    {
        $('input:text').removeAttr('disabled');
        $('input:file').removeAttr('disabled');
        $('input:radio').removeAttr('disabled');
        $('select').removeAttr('disabled');
        $('textarea').removeAttr('disabled');
        $('button:submit').removeAttr('disabled');
        $('.btnEdit').fadeOut(0);
        $('.btnSave').fadeIn(0);
    }
}

function back() {
    window.location = pengumumanConfig.dataset.indexUrl;
}

btnEdit(pengumumanConfig.dataset.save);
</script>
@endpush

@endsection
