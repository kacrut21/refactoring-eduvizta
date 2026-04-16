@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <form id="f_kategori" action="{{ url('kuisioner/saveDataKategori/'.$save) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="id" value="{{ $row->ID ?? '' }}">
            <h3>Kategori Kuisioner</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="nama">Nama *</label>
                    <div class="controls">
                        <textarea id="nama" name="nama" class="form-control" required>{{ $row->Nama ?? '' }}</textarea>
                    </div>
                </div>
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="tipe">Tipe Kategori *</label>
                    <div class="controls">
                        <select class="form-control" id="tipe" name="tipe" required>
                            @foreach($tipe as $key => $value)
                                <option value="{{ $key }}" {{ (($row->Tipe ?? '') == $key ? 'selected' : '') }}>{{ $value }}</option>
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
        btnEdit({{ $save }});
    });

    function cekKondisi(tipe) {
        kondisi = tipe;
    }

    $("#f_kategori").submit(function(e){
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
                            window.location = "{{ url('kuisioner/kategori') }}";
                        } else {
                            form[0].reset();
                        }
                    } else {
                        window.location = "{{ url('kuisioner/kategori') }}";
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
        $("input").attr('disabled', true);
        $("select").attr('disabled', true);
        $("textarea").attr('disabled', true);
        $("button[type='submit']").attr('disabled', true);
        $(".btnSave, .btnSave2").hide();
        $(".btnEdit").show();

        if (checkid == 1) {
            $("input").removeAttr('disabled');
            $("select").removeAttr('disabled');
            $("textarea").removeAttr('disabled');
            $("button[type='submit']").removeAttr('disabled');
            $(".btnEdit").hide();
            $(".btnSave, .btnSave2").show();
        }
    }

    function back() {
        window.location = "{{ url('kuisioner/kategori') }}";
    }
</script>
@endpush
@endsection
