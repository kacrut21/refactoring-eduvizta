@extends('layouts.template1')
@section('content')

@php
$formatDate = function ($value) {
    if (empty($value) || $value === '0000-00-00') {
        return '';
    }

    return date('d/m/Y', strtotime($value));
};

if (empty($row)) {
    $row = (object) [
        'ID' => '',
        'FakultasID' => $fakid ?? '',
        'ProdiID' => '',
        'KodePMB' => '',
        'JenjangID' => '',
        'KaProdiID' => '',
        'ProdiDiktiID' => '',
        'Nama' => '',
        'NamaInggris' => '',
        'Akreditasi' => '',
        'NoSK' => '',
        'TglSK' => '',
        'TglAK' => '',
        'StatusID' => '',
        'Email' => '',
        'TglBerdiri' => '',
        'AwalLapor' => '',
        'NoSKBAN' => '',
        'TglSKBAN' => '',
        'TglABAN' => '',
        'TelponKaprodi' => '',
        'Telepon' => '',
        'Fax' => '',
        'Operator' => '',
        'TelponOperator' => '',
        'Gelar' => '',
        'SingkatanGelar' => '',
        'GelarInggris' => '',
        'Inisial' => '',
        'Singkatan' => '',
        'Visi' => '',
        'Misi' => '',
        'TandaTanganKetuaProdi' => '',
    ];
    $btn = __('header_lang.add');
} else {
    $btn = __('header_lang.edit');
}

$signaturePreview = !empty($row->TandaTanganKetuaProdi)
    ? asset('tandatangan_prodi/' . $row->TandaTanganKetuaProdi)
    : asset('assets/images/tanda_tanya.png');
@endphp

<div id="programstudi-form-config"
    data-save="{{ $save }}"
    data-index-url="{{ $indexUrl }}"
    data-view-url="{{ $viewUrl }}"
    data-back-url="{{ $backUrl }}"
    data-save-label="{{ __('header_lang.save') }}"></div>

<form id="f_programstudi" onsubmit="savedata(this); return false;" action="{{ url($basePath . '/save/' . $save) }}" enctype="multipart/form-data">
@csrf
    <input class="span12" type="hidden" name="ID" id="ID" value="{{ $row->ID }}">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-2">
                    <ul class="nav nav-tabs custom mb-3 d-block">
                        <li class="nav-item">
                            <a href="#tab-ps" data-toggle="tab" aria-expanded="false" class="nav-link active">
                                <span class="d-sm-block"><i class="mdi mdi-flag mr-1 font-size-16"></i> {{ __('programstudi.ps') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-sk" data-toggle="tab" aria-expanded="true" class="nav-link">
                                <span class="d-sm-block"><i class="mdi mdi-certificate mr-1 font-size-16"></i> {{ __('programstudi.sk') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-ka" data-toggle="tab" aria-expanded="true" class="nav-link">
                                <span class="d-sm-block"><i class="mdi mdi-account mr-1 font-size-16"></i> {{ __('programstudi.KaProdiID') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-vm" data-toggle="tab" aria-expanded="true" class="nav-link">
                                <span class="d-sm-block"><i class="mdi mdi-account mr-1 font-size-16"></i> Visi &amp; Misi</span>
                            </a>
                        </li>
                    </ul>
                    <button onClick="btnEdit('{{ $save }}',1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btn-block btnEdit"><span class="hidden-phone">{{ $btn }} Data</span> <icon class="icon-edit icon-white-t"></icon></button>
                    <button type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btn-block btnSave">{{ __('header_lang.save') }} Data <icon class="icon-check icon-white-t"></icon></button>
                    <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light btn-block">{{ __('header_lang.back') }} <icon class="icon-share-alt icon-white-t"></icon></button>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="tab-content p-0 border-none">
                <div role="tabpanel" class="tab-pane fade show active" id="tab-ps">
                    <div class="card">
                        <h5 class="card-header bg-primary text-white">{{ __('programstudi.ps') }}</h5>
                        <div class="card-body">
                            <div class="form-horizontal">
                                <input type="hidden" id="FakultasID" name="FakultasID" class="span12" value="{{ $row->FakultasID }}" />
                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="ProdiID">{{ __('programstudi.ProdiID') }} */{{ __('programstudi.ProdiDiktiID') }} *</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" data-required="true" data-alert="Kode Prodi Harus Diisi" id="ProdiID" name="ProdiID" class="form-control" value="{{ $row->ProdiID }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="ProdiDiktiID" name="ProdiDiktiID" class="form-control" data-required="true" data-alert="Kode Dikti Prodi Harus Diisi" value="{{ $row->ProdiDiktiID }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Nama">{{ __('programstudi.Nama') }} */{{ __('programstudi.NamaInggris') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" data-required="true" data-alert="Nama Harus Diisi" id="Nama" name="Nama" class="form-control" value="{{ $row->Nama }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="NamaInggris" name="NamaInggris" class="form-control" value="{{ $row->NamaInggris }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="JenjangID">{{ __('programstudi.JenjangID') }} */{{ __('programstudi.Akreditasi') }} *</label>
                                    <div class="col-md-4 mb-1">
                                        <select id="JenjangID" data-required="true" data-alert="Jenjang Harus Diisi" name="JenjangID" class="form-control">
                                            <option value="">-- {{ __('programstudi.select') }} {{ __('programstudi.JenjangID') }} --</option>
                                            @foreach(get_all('jenjang') as $raw)
                                                <option value="{{ $raw->ID }}" @selected((string) $raw->ID === (string) $row->JenjangID)>{{ $raw->Nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <select id="Akreditasi" data-required="true" data-alert="Akreditasi Harus Diisi" name="Akreditasi" class="form-control">
                                            <option value="">-- {{ __('programstudi.select') }} {{ __('programstudi.Akreditasi') }} --</option>
                                            @foreach(get_all_referensi('07') as $raw)
                                                <option value="{{ $raw->ref_kode }}" @selected((string) $raw->ref_kode === (string) $row->Akreditasi)>{{ $raw->ref_kode }} || {{ $raw->ref_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Status">{{ __('programstudi.Status') }}</label>
                                    <div class="col-md-8 mb-1">
                                        <select id="Status" name="Status" class="form-control">
                                            <option value="">-- {{ __('programstudi.select') }} {{ __('programstudi.Status') }} --</option>
                                            @foreach(get_all_referensi('12') as $raw)
                                                <option value="{{ $raw->ref_kode }}" @selected((string) $raw->ref_kode === (string) $row->StatusID)>{{ $raw->ref_kode }} || {{ $raw->ref_nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Email">{{ __('programstudi.Email') }} *</label>
                                    <div class="col-md-8">
                                        <input data-required="true" data-alert="Email Harus Diisi" type="text" id="Email" name="Email" class="form-control" value="{{ $row->Email }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="TglBerdiri">{{ __('programstudi.TglBerdiri') }} */{{ __('programstudi.AwalLapor') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" data-required="true" data-alert="Tanggal Berdiri Harus Diisi" id="TglBerdiri" name="TglBerdiri" class="form-control" value="{{ $formatDate($row->TglBerdiri) }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="AwalLapor" name="AwalLapor" class="form-control" value="{{ $row->AwalLapor }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Gelar">{{ __('programstudi.Gelar') }} */{{ __('programstudi.SingkatanGelar') }} *</label>
                                    <div class="col-md-4 mb-1">
                                        <input data-required="true" data-alert="Gelar Harus Diisi" type="text" id="Gelar" name="Gelar" class="form-control" value="{{ $row->Gelar }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" data-required="true" data-alert="Singkatan Gelar Harus Diisi" id="SingkatanGelar" name="SingkatanGelar" class="form-control" value="{{ $row->SingkatanGelar }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="GelarInggris">Gelar Inggris *</label>
                                    <div class="col-md-8">
                                        <input type="text" data-required="true" data-alert="Gelar Inggris Harus Diisi" id="GelarInggris" name="GelarInggris" class="form-control" value="{{ $row->GelarInggris }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Inisial">{{ __('programstudi.Inisial') }}/{{ __('programstudi.Singkatan') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="Inisial" name="Inisial" class="form-control" value="{{ $row->Inisial }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="Singkatan" name="Singkatan" class="form-control" value="{{ $row->Singkatan }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="KodePMB">Kode PMB *</label>
                                    <div class="col-md-8">
                                        <input type="text" data-required="true" data-alert="Kode PMB Harus Diisi" id="KodePMB" name="KodePMB" class="form-control" value="{{ $row->KodePMB }}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="tab-sk">
                    <div class="card">
                        <h5 class="card-header bg-primary text-white">{{ __('programstudi.sk') }}</h5>
                        <div class="card-body">
                            <div class="form-horizontal">
                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="NoSK">{{ __('programstudi.NoSK') }}/{{ __('programstudi.TglSK') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="NoSK" name="NoSK" class="form-control" value="{{ $row->NoSK }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="TglSK" name="TglSK" class="form-control" value="{{ $formatDate($row->TglSK) }}" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="TglAK">{{ __('programstudi.TglAK') }}/{{ __('programstudi.NoSKBAN') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="TglAK" name="TglAK" class="form-control" value="{{ $formatDate($row->TglAK) }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="NoSKBAN" name="NoSKBAN" class="form-control" value="{{ $row->NoSKBAN }}" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="TglSKBAN">{{ __('programstudi.TglSKBAN') }}/{{ __('programstudi.TglABAN') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="TglSKBAN" name="TglSKBAN" class="form-control" value="{{ $formatDate($row->TglSKBAN) }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="TglABAN" name="TglABAN" class="form-control" value="{{ $formatDate($row->TglABAN) }}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="tab-ka">
                    <div class="card">
                        <h5 class="card-header bg-primary text-white">{{ __('programstudi.KaProdiID') }}</h5>
                        <div class="card-body">
                            <div class="form-horizontal">
                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="KaProdiID">{{ __('programstudi.KaProdiID') }}/{{ __('programstudi.TelponKaprodi') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <select id="KaProdiID" name="KaProdiID" class="form-control select2">
                                            <option value="">-- Pilih KA Prodi --</option>
                                            @foreach($kaProdiOptions as $raw)
                                                <option value="{{ $raw->ID }}" @selected((string) $row->KaProdiID === (string) $raw->ID)>{{ $raw->Nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="TelponKaprodi" name="TelponKaprodi" class="form-control" value="{{ $row->TelponKaprodi }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Telepon">{{ __('programstudi.Telepon') }}/{{ __('programstudi.Fax') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="Telepon" name="Telepon" class="form-control" value="{{ $row->Telepon }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="Fax" name="Fax" class="form-control" value="{{ $row->Fax }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Operator">{{ __('programstudi.Operator') }}/{{ __('programstudi.TelponOperator') }}</label>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="Operator" name="Operator" class="form-control" value="{{ $row->Operator }}" />
                                    </div>
                                    <div class="col-md-4 mb-1">
                                        <input type="text" id="TelponOperator" name="TelponOperator" class="form-control" value="{{ $row->TelponOperator }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="TandaTanganKetuaProdi">Tanda Tangan Ketua Prodi *</label>
                                    <div class="well-img col-md-7">
                                        <img class="col-md-7" src="{{ $signaturePreview }}" alt="Profile" title="{{ $row->Nama }}">
                                        <input class="col-md-12 mt-3 mb-1" type="file" accept=".jpg,.jpeg,.png" name="TandaTanganKetuaProdi" id="TandaTanganKetuaProdi">
                                        <input type="hidden" name="NamaTandaTanganKetuaProdi" id="NamaTandaTanganKetuaProdi" value="{{ $row->TandaTanganKetuaProdi }}">
                                        <b class="col-md-12"><small>Format didukung : jpg,jpeg,png</small></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="tab-vm">
                    <div class="card">
                        <h5 class="card-header bg-primary text-white">Visi &amp; Misi</h5>
                        <div class="card-body">
                            <div class="form-horizontal">
                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Visi">{{ __('programstudi.Visi') }}</label>
                                    <div class="col-md-8">
                                        <textarea rows="3" id="Visi" name="Visi" class="form-control">{{ $row->Visi }}</textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label" for="Misi">{{ __('programstudi.Misi') }}</label>
                                    <div class="col-md-8">
                                        <textarea rows="4" id="Misi" name="Misi" class="form-control">{{ $row->Misi }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script type="text/javascript">
var programStudiFormConfig = document.getElementById('programstudi-form-config');

kalender('TglBerdiri');
kalender('TglSK');
kalender('TglAK');
kalender('TglSKBAN');
kalender('TglABAN');
autocomplete('KaProdiID');

function savedata(formz){
    var alert_n = '';
    $("[data-required='true']").each(function(){
        var notif = $(this).data('alert');
        if ($(this).val() == '') {
            alert_n += '<li style="text-align:left;">' + notif + '</li>';
        }
    });

    if(alert_n != ''){
        swal('Peringatan !','Masih ada data wajib yang belum diisi (Bertanda *).<br> Silahkan cek kembali form isian data !<br> <br><span style="display:block;text-align:left;font-weight:bold;">Data Yang Belum Diisi</span> <ul>'+alert_n+'</ul>','warning');
        return;
    }

    var formData = new FormData(formz);
    $.ajax({
        type:'POST',
        url: $(formz).attr('action'),
        data:formData,
        cache:false,
        contentType: false,
        processData: false,
        beforeSend: function(){
            silahkantunggu();
        },
        success:function(data){
            if(data == 'gagal'){
                alertfail();
                berhasil();
            }else{
                if(programStudiFormConfig.dataset.save == '1')
                {
                    window.location = programStudiFormConfig.dataset.indexUrl;
                }

                if(programStudiFormConfig.dataset.save == '2')
                {
                    window.location = programStudiFormConfig.dataset.viewUrl;
                }

                berhasil();
                alertsuccess();
            }
        },
        error: function(){
            $('.btnSave').html(programStudiFormConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
            $('.btnSave').removeAttr('disabled');
            alertfail('Kesalahan jaringan, cobalah beberapa saat lagi.');
        }
    });
}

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
    window.location = programStudiFormConfig.dataset.indexUrl;
}

$('#f_programstudi').submit(function(e){
    e.preventDefault();
    savedata(this);
});

btnEdit('{{ $save }}');
</script>
@endpush

@endsection
