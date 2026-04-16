@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <form id="f_tipe_kategori" action="{{ url('kuisioner/saveDataTipeKategori/'.$save) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="id" value="{{ $row->ID ?? '' }}">
            <h3>Tipe Kategori Kuisioner</h3>
            <div class="form-row mt-3">
                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Kode">Kode *</label>
                    <div class="controls">
                        <input type="text" id="Kode" name="Kode" class="form-control" value="{{ $row->Kode ?? '' }}" {{ (($row->kategori ?? false) ? 'readonly' : '') }} required />
                        <br><small>* Tidak Boleh Menggunakan Kode yang sudah digunakan</small>
                    </div>
                </div>

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Nama">Nama *</label>
                    <div class="controls">
                        <input type="text" id="Nama" name="Nama" class="form-control" value="{{ $row->Nama ?? '' }}" required />
                    </div>
                </div>	

                <div class="form-group col-md-12">
                    <label class="col-form-label" for="Skala">Skala Per Pertanyaan</label>
                    <div class="controls">
                        <input type="number" id="Skala" name="Skala" class="form-control" onchange="generateInputs()" value="{{ $row->Skala ?? '' }}" />
                    </div>
                </div>	

                <div class="form-group col-md-12">
                    <div class="checkbox checkbox-info">
                        <input type="checkbox" id="dynamicCheckbox" value="3" onclick="generateInputs()" {{ (($checkbox_on ?? 0) == 1 ? 'checked' : '') }}>
                        <label for="dynamicCheckbox"> Ada tambahan keterangan skala </label>
                    </div>
                </div>	
                <div class="form-group col-md-12">
                    <div id="inputContainer"></div>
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
var jsonData = {!! !empty($row->Keterangan) ? $row->Keterangan : "[]" !!};
var checkbox_stat = {{ $checkbox_on ?? 0 }};

    $(document).ready(function()
    {
        if (checkbox_stat == 1) {
            generateInputs(); 
        }
        btnEdit({{ $save }});
    });

    function generateInputs() {
        var checkbox = document.getElementById('dynamicCheckbox');
        var inputContainer = document.getElementById('inputContainer');

        inputContainer.innerHTML = ''; // Clear existing inputs

        if (checkbox.checked) {
            const numberOfInputs = $("#Skala").val();

            if (!isNaN(numberOfInputs) && numberOfInputs > 0) {
                var counter = 1;
                for (let i = 1; i <= numberOfInputs; i++) {
                    var rowDiv = document.createElement('div');
                    rowDiv.className = 'row mb-2';

                    var colLabel = document.createElement('div');
                    colLabel.className = 'col-md-1';
                    colLabel.innerHTML = `<label>Skala ${i} : </label>`;

                    var colInput = document.createElement('div');
                    colInput.className = 'col-md-11';

                    var inputField = document.createElement('input');
                    inputField.type = 'text';
                    inputField.placeholder = `Input ${i}`;
                    inputField.name = `KeteranganSkala[]`;
                    inputField.className = 'form-control';
                    
                    // Laravel JSON/Array handling: jsonData might be an object {1: "xxx", 2: "yyy"}
                    if (jsonData && jsonData[counter]) {
                        inputField.value = jsonData[counter];
                    }
                    counter++;
                    
                    colInput.appendChild(inputField);
                    rowDiv.appendChild(colLabel);
                    rowDiv.appendChild(colInput);
                    inputContainer.appendChild(rowDiv);
                }
            }
        }
    }

    function cekKondisi(tipe) {
        kondisi = tipe;
    }

    $("#f_tipe_kategori").submit(function(e){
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
                            window.location = "{{ url('kuisioner/tipe_kategori') }}";
                        } else {
                            form[0].reset();
                            $("#inputContainer").html("");
                        }
                    } else {
                        window.location = "{{ url('kuisioner/tipe_kategori') }}";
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
        window.location = "{{ url('kuisioner/tipe_kategori') }}";
    }
</script>
@endpush
@endsection
