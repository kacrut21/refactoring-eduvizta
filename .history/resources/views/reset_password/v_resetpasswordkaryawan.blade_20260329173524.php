@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label class="col-form-label"><h4 class="m-0">Jabatan Struktural</h4></label>
                <select class="Jabatan1 form-control" onchange="filterkaryawan()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach(get_all('jabatanstruktural') as $row)
                        <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-8">
                <label class="col-form-label"><h4 class="m-0">{{ __('header_lang.keyword_legend') }}</h4></label>
                <input type="text" class="form-control keyword" placeholder="{{ __('header_lang.keyword') }} ..">
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div id="konten">
            @include('reset_password.s_resetpasswordkaryawan', [
                'query' => $query,
                'offset' => $offset,
                'link' => $link,
                'total_row' => $total_row,
                'Update' => $Update,
                'Delete' => $Delete,
            ])
        </div>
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

    function filterkaryawan(url) {
        if (!url) url = "{{ url('reset_password/filterkaryawan') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                keyword: $(".keyword").val(),
                Jabatan1: $(".Jabatan1").val()
            },
            success: function (data) { $("#konten").html(data); }
        });
        return false;
    }

    $('.keyword').keyup(fncDelay(function (e) { filterkaryawan(); }, 500));

    function checkall(chkAll, checkid) {
        if (checkid != null) {
            if (checkid.length == null) checkid.checked = chkAll.checked;
            else for (var i = 0; i < checkid.length; i++) checkid[i].checked = chkAll.checked;
            $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
            $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
        }
    }
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
@endsection
