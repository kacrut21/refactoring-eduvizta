@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    @if(($Create ?? '') == 'YA')
                        <a href="{{ url('kuisioner/addDataMaster') }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('header_lang.add') }} Data</a>
                    @endif
                    <button class="btn btn-bordered-danger waves-effect waves-light" id="btnDelete" data-toggle="modal" data-target="#hapus" disabled><i class="mdi mdi-delete"></i> {{ __('header_lang.delete') }}</button> 
                    <div class="btn-group">
                        <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false"><i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i></button>
                        <div class="dropdown-menu">
                            <a onclick="pdf()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}</a>
                            <a onclick="excel()" href="javascript:void(0);" class="dropdown-item"><i class="mdi mdi-printer"></i> {{ __('header_lang.excel') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ul class="nav nav-tabs mt-3">
            <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link active">
                    <span class="d-sm-block">Master Kuisioner</span>            
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('kuisioner/kategori') }}" class="nav-link">
                    <span class="d-sm-block">Kategori Kusioner</span> 
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('kuisioner/tipe_kategori') }}" class="nav-link">
                    <span class="d-sm-block">Tipe Kuisioner</span>    
                </a>
            </li>
        </ul>
        <div class="tab-content border-none">
            <div role="tabpanel" class="tab-pane fade show active">
                <div class="form-row">
                    <div class="form-group col-md-9">
                        <label class="col-form-label"><h5 class="mb-0">Kategori</h5></label>
                        <div class="row">
                            <div class="col-md-4">
                                <select class="groupKategori form-control" onchange="filter(); changeKategori();">
                                    @foreach($tipe as $kode => $nama)
                                        <option value="{{ $kode }}"> {{ $nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <select class="kategori form-control" id="kategori" onchange="filter();"></select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-3">
                        <label class="col-form-label"><h5 class="mb-0">Jenis</h5></label>
                        <select class="jenis form-control" onchange="filter()">
                            <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                            @foreach($jenis as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>	
                    <div class="form-group col-md-12">
                        <label class="col-form-label"><h5 class="mb-0">{{ __('header_lang.keyword_legend') }}</h5></label>
                        <input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('header_lang.keyword') }} .." />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

<!-- Modal Hapus ditaruh di sini agar tidak kena replace AJAX -->
<div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapusLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="f_delete_kuis" action="{{ url('kuisioner/deleteDataMaster') }}">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title" id="hapusLabel">{{ __('header_lang.confirm_header') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <p>{{ __('header_lang.confirm_message') }}</p>
                    <div id="selected_ids"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect">{{ __('header_lang.delete') }}</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">	
    $(document).ready(function() 
    {
        filter();
        changeKategori();
    });
    
    function filter(url, limit) 
    {
        if(url == null)
            url = "{{ url('kuisioner/searchDataMaster') }}";
        
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                jenis           : $(".jenis").val(),
                groupKategori   : $(".groupKategori").val(),
                kategori        : $(".kategori").val(),
                keyword         : $(".keyword").val(),
                limit           : limit
            },
            beforeSend      : function(){
                $('#btnLoad').attr('disabled', true);
                $('#konten').html('<center><i class="fa fa-spin fa-spinner"></i> Silahkan Tunggu... </center>');
            },
            success: function(data) {
                $("#konten").html(data);
                $('#btnLoad').removeAttr('disabled');
                $('#btnDelete').attr('disabled', 'disabled');
            }
        });
        return false;
    }

    $("#f_delete_kuis").submit(function(e){
        e.preventDefault();
        
        // Ambil semua checkbox yang dicentang di dalam #konten
        var formData = $(this).serialize();
        $("input[name='checkID[]']:checked").each(function(){
            formData += "&checkID[]=" + $(this).val();
        });

        $.ajax({
            type: "POST",
            dataType: "JSON",
            url: $(this).attr('action'),
            data: formData,
            success:function(data){
                $("#hapus").modal("hide");
                filter();
                
                $(".alert-success").show();
                $(".alert-success-content").html("Data Berhasil Dihapus!");
                window.setTimeout(function() { $(".alert-success").slideUp(); }, 10000);
            },
            error: function(data){
                $("#hapus").modal("hide");
                $(".alert-error").show();
                $(".alert-error-content").html("Maaf, Data Gagal Dihapus !");
                window.setTimeout(function() { $(".alert-error").slideUp("slow"); }, 6000);
            }
        });
    });

    function pdf()
    {
        var jenis           = $(".jenis").val();
        var kategori        = $(".kategori").val();
        var groupKategori   = $(".groupKategori").val();
        var keyword         = $(".keyword").val();
        window.open("{{ url('kuisioner/cetakDataMasterPdf') }}?jenis=" + jenis + "&kategori=" + kategori + "&groupKategori=" + groupKategori + "&keyword=" + keyword, "_Blank");
    }
        
    function excel()
    {
        var jenis           = $(".jenis").val();
        var kategori        = $(".kategori").val();
        var keyword         = $(".keyword").val();
        var groupKategori   = $(".groupKategori").val();
        
        window.open("{{ url('kuisioner/cetakDataMasterExcel') }}?jenis=" + jenis + "&kategori=" + kategori + "&groupKategori=" + groupKategori + "&keyword=" + keyword, "_Blank");
    }
    
    function changeKategori() 
    {
        var tipe    = $('.groupKategori').val();
        var konten  = '';
        $('.kategori').html('');
        
        $.ajax({
            type: "POST",
            dataType: 'JSON',
            url: "{{ url('kuisioner/changeKategori') }}",
            data: {
                _token: "{{ csrf_token() }}",
                grupKategori    : tipe
            },
            success: function(data) {
                konten      += '<option value="">-- Lihat Semua --</option>';
                
                if (data != null) {
                    $.each(data, function(index, value){
                        konten  += '<option value="' + value.id + '">' + value.nama + '</option>';
                    });
                }
                
                $('.kategori').html(konten);
            }
        });
        return false;
    }

    function checkall(chkAll, checkName) 
    {
        var checkboxes = $("input[name='" + checkName + "']");
        checkboxes.prop('checked', chkAll.checked);
        
        if(chkAll.checked){
            checkboxes.parents('tr').addClass('table-danger');
        } else {
            checkboxes.parents('tr').removeClass('table-danger');
        }
        show_btnDelete();
    }

    function show_btnDelete(){
        var hasil = ($("input[name='checkID[]']:checked").length > 0);
        if(hasil) {
            $('#btnDelete').removeAttr('disabled');
        } else {
            $('#btnDelete').attr('disabled','disabled');
        }
    }
</script>
@endpush

@endsection
