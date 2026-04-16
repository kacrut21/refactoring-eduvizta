@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <div id="konten"></div>
    </div>
</div>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->
<script type="text/javascript">
    function aaa(MhswID, tipe) {
        var url = "{{ url('reset_password/save') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                ID: MhswID,
                Jenis: tipe
            },
            success: function (data) {
                $(".alert-success").animate({ backgroundColor: "#dff0d8" }, 1000);
                $(".alert-success").animate({ backgroundColor: "#b6ef9e" }, 1000);
                $(".alert-success").animate({ backgroundColor: "#dff0d8" }, 1000);
                $(".alert-success").animate({ backgroundColor: "#b6ef9e" }, 1000);
                $(".alert-success").show();
                $(".alert-success-content").html("Password Dikembalikan ke Default NPM.");
                window.setTimeout(function () { $(".alert-success").slideUp(); }, 10000);
            },
            error: function (data) { alert("Kesalahan data"); }
        });
        return false;
    }

    function filter(url) {
        if (!url) url = "{{ url('reset_password/searchreq') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: { _token: "{{ csrf_token() }}" },
            success: function (data) { $("#konten").html(data); }
        });
        return false;
    }

    filter();
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
@endsection
