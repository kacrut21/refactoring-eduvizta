@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <form id="f_kuisioner" action="{{ url('kuisioner/saveDataMaster/'.$save) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="id" value="{{ $row->ID ?? '' }}">
            <input type="hidden" name="idkategori" id="idkategori" value="{{ $row->KategoriKuisionerID ?? '' }}">
            <h3>Master Kuisioner</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="pernyataan">Pertanyaan *</label>
                    <div class="controls">
                        <textarea id="pernyataan" name="pernyataan" class="form-control" required>{{ $row->Pernyataan ?? '' }}</textarea>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="statement">Pertanyaan Dalam Bahasa Inggris</label>
                    <div class="controls">
                        <textarea id="statement" name="statement" class="form-control">{{ $row->Statement ?? '' }}</textarea>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="kategori">Kategori *</label>
                    <div class="row">
                        <div class="col-md-4">
                            <select class="groupKategori form-control" onchange="changeKategori();toggleProdi();">
                                @foreach($tipe as $key => $val)
                                    <option value="{{ $key }}" {{ ($key == ($groupKategori ?? 'dosen')) ? 'selected' : '' }}>{{ $val }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <select class="kategori form-control" id="kategori" name="kategori" required></select>
                        </div>
                    </div>
                </div>
                <div class="form-group col-md-12" id="div_prodi" style="display: none;">
                    <label class="col-form-label" for="ProdiID">Program Studi *</label>
                    <div class="controls">
                        <select class="form-control" id="ProdiID" name="ProdiID">
                            <option value="">-- Pilih -- </option>
                            @php
                                $prodis = DB::table('programstudi')->get();
                            @endphp
                            @foreach($prodis as $v)
                                <option value="{{ $v->ID }}" {{ (($row->ProdiID ?? '') == $v->ID ? 'selected' : '') }}>{{ $v->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="jenis">Jenis Quiz *</label>
                    <div class="controls">
                        <select class="form-control" id="jenis" name="jenis" required>
                            @foreach($jenis as $key => $value)
                                <option value="{{ $key }}" {{ (($row->TipeQuis ?? '') == $value ? 'selected' : '') }}>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>		
            </div>	
            
            <div class="mt-3">
                <button onClick="btnEdit({{ $save }}, 1)" type="button" class="btn btn-bordered-success waves-effect width-md waves-light btnEdit">{{ ($save == 1 ? 'Tambah' : 'Ubah') }} Data</button>
                <button onClick="cekKondisi(1);" type="submit" class="btn btn-bordered-primary waves-effect width-md waves-light btnSave">Simpan Data</button>
                @if ($save == 1)
                    <button onClick="cekKondisi(2);" type="submit" class="btn btn-bordered-success waves-effect width-md waves-light btnSave2">Simpan Data Dan Lanjutkan</button>
                @endif
                <button type="button" onClick="back()" class="btn btn-bordered-danger waves-effect width-md waves-light">{{ __('header_lang.back') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
var kondisi;

    $(document).ready(function()
    {
        changeKategori();
        toggleProdi();
        btnEdit({{ $save }});
    });

    function toggleProdi() {
        var p = $('.groupKategori').val();
        if(p == 'visi misi'){
            $('#div_prodi').show();
            $('#ProdiID').attr('required', true);
        }else{
            $('#div_prodi').hide();
            $('#ProdiID').removeAttr('required');
        }
    }
    
    function cekKondisi(tipe) {
        kondisi = tipe;
    }

    $("#f_kuisioner").submit(function(e){
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(form[0]);
                
        $.ajax({
            type:'POST',
            dataType: 'JSON',
            url: form.attr('action'),
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $('.btnSave, .btnSave2').attr('disabled', true);
                $('input, select, textarea').attr('disabled', true);
            },
            success:function(data){
                if (data.status) {
                    if({{ $save }} == 1) {
                        if (kondisi == 1) {
                            window.location = "{{ url('kuisioner') }}";
                        } else {
                            form[0].reset();
                            changeKategori();
                        }
                    } else {
                        // Jika update, load kembali datanya atau back
                        window.location = "{{ url('kuisioner') }}";
                    }
                    
                    $(".alert-success").show();
                    $(".alert-success-content").html(data.message);
                    window.setTimeout(function() { $(".alert-success").slideUp(); }, 5000);
                } else {
                    $(".alert-error").show();
                    $(".alert-error-content").html(data.message);
                }
                
                $('.btnSave, .btnSave2').removeAttr('disabled');
                $('input, select, textarea').removeAttr('disabled');
            },
            error: function(){
                $(".alert-error").show();
                $(".alert-error-content").html("Terjadi kesalahan sistem.");
                $('.btnSave, .btnSave2').removeAttr('disabled');
                $('input, select, textarea').removeAttr('disabled');
            }
        });
    });

    function btnEdit(type, checkid) {
        // Matikan semua input secara default
        $("input").attr('disabled', true);
        $("select").attr('disabled', true);
        $("textarea").attr('disabled', true);
        $("button[type='submit']").attr('disabled', true);
        $(".btnSave, .btnSave2").hide();
        $(".btnEdit").show();

        // HANYA jika checkid == 1 (tombol diklik), form diaktifkan
        if (checkid == 1) {
            $("input").removeAttr('disabled');
            $("select").removeAttr('disabled');
            $("textarea").removeAttr('disabled');
            $("button[type='submit']").removeAttr('disabled');
            $(".btnEdit").hide();
            $(".btnSave, .btnSave2").show();
        }
    }

    function changeKategori() 
    {
        var tipe        = $('.groupKategori').val();
        var id          = $('#idkategori').val();
        var konten      = '';
        
        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: "{{ url('kuisioner/changeKategori') }}",
            data: {
                _token: "{{ csrf_token() }}",
                grupKategori    : tipe
            },
            success: function(data) {
                if (data != null) {
                    $.each(data, function(index, value){
                        var selected = (id == value.id) ? 'selected' : '';
                        konten  += '<option value="' + value.id + '" ' + selected + '>' + value.nama + '</option>';
                    });
                } else {
                    konten  += '<option value="">Data Tidak Ditemukan</option>';
                }
                $('.kategori').html(konten);
            }
        });
    }

    function back() {
        window.location = "{{ url('kuisioner') }}";
    }
</script>
@endpush
@endsection
