@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="button-list">
                    <a href="javascript:;" onclick="pdf()" class="btn btn-outline-danger waves-effect waves-light btn-md"><i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}</a>
                    <a href="javascript:;" onclick="excel()" class="btn btn-outline-success waves-effect waves-light btn-md"><i class="mdi mdi-printer"></i> {{ __('header_lang.excel') }}</a>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <label class="col-form-label"><h4 class="m-0">{{ __('mahasiswa.ProgramID') }}</h4></label>
                <select class="form-control ProgramID" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach(get_all('program') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProgramID }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h4 class="m-0">{{ __('mahasiswa.ProdiID') }}</h4></label>
                <select class="form-control ProdiID" onchange="filter()">
                    <option value="">-- {{ __('header_lang.view_all') }} --</option>
                    @foreach(get_all('programstudi') as $row)
                        <option value="{{ $row->ID }}">{{ $row->ProdiID }} || {{ get_field($row->JenjangID,'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h4 class="m-0">{{ __('mahasiswa.StatusMhswID') }}</h4></label>
                <select class="form-control StatusMhswID" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach(get_all('statusmahasiswa') as $row)
                        <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label class="col-form-label"><h4 class="m-0">{{ __('mahasiswa.TahunMasuk') }}</h4></label>
                <select class="form-control TahunMasuk" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach($tahun as $row)
                        <option value="{{ $row->TahunMasuk }}">{{ $row->TahunMasuk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-12">
                <label class="col-form-label"><h4 class="m-0">{{ __('header_lang.keyword_legend') }}</h4></label>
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

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->
<script type="text/javascript">
    function reset_password(UserID, tipe) {
        var url = "{{ url('reset_password/save') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                ID: UserID,
                Jenis: tipe
            },
            success: function (data) {
                $(".alert-success").animate({ backgroundColor: "#dff0d8" }, 1000);
                $(".alert-success").animate({ backgroundColor: "#b6ef9e" }, 1000);
                $(".alert-success").animate({ backgroundColor: "#dff0d8" }, 1000);
                $(".alert-success").animate({ backgroundColor: "#b6ef9e" }, 1000);
                $(".alert-success").show();
                $(".alert-success-content").html("Password Dikembalikan menjadi Username.");
                window.setTimeout(function () { $(".alert-success").slideUp(); }, 10000);
            },
            error: function (data) { alert("Kesalahan data"); }
        });
        return false;
    }

    function reset_password_moodle(UserID, tipe) {
        var url = "{{ url('reset_password/save_moodle') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                ID: UserID,
                Jenis: tipe
            },
            success: function (data) {
                var res = (typeof data === 'string') ? JSON.parse(data) : data;
                swal({ title: "Informasi!", text: res.message, type: res.status });
            },
            error: function (data) { alert("Kesalahan data"); }
        });
        return false;
    }

    function filter(url) {
        if (!url) url = "{{ url('reset_password/search') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                ProgramID: $(".ProgramID").val(),
                ProdiID: $(".ProdiID").val(),
                TahunMasuk: $(".TahunMasuk").val(),
                StatusMhswID: $(".StatusMhswID").val(),
                keyword: $(".keyword").val()
            },
            success: function (data) { $("#konten").html(data); }
        });
        return false;
    }

    function pdf() {
        window.open("{{ url(request()->segment(1) . '/pdf') }}?ProgramID=" + $(".ProgramID").val() + "&ProdiID=" + $(".ProdiID").val() + "&TahunMasuk=" + $(".TahunMasuk").val() + "&StatusMhswID=" + $(".StatusMhswID").val() + "&keyword=" + $(".keyword").val(), "_Blank");
    }

    function excel() {
        window.open("{{ url(request()->segment(1) . '/excel') }}?ProgramID=" + $(".ProgramID").val() + "&ProdiID=" + $(".ProdiID").val() + "&TahunMasuk=" + $(".TahunMasuk").val() + "&StatusMhswID=" + $(".StatusMhswID").val() + "&keyword=" + $(".keyword").val(), "_Blank");
    }

    function checkall(chkAll, checkid) {
        if (checkid != null) {
            if (checkid.length == null) checkid.checked = chkAll.checked;
            else for (var i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;
            $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
            $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
        }
    }

    filter();
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
@endsection
</invoke>
