@extends('layouts.template1')
@section('content')

<div class="card-box">
    <div class="row">
        <div class="col-md-12">
            <div class="button-list">
                <a href="{{ url(request()->segment(1) . '/add') }}" class="btn btn-bordered-primary waves-effect width-md waves-light"><i class="mdi mdi-plus"></i> {{ __('submodul.add') }} Data</a>
                <button class="btn btn-bordered-danger waves-effect width-md waves-light" id="btnDelete" data-placement="top" title="{{ __('submodul.delete_title') }}" data-toggle="modal"><i class="mdi mdi-delete"></i> {{ __('submodul.delete') }}</button>
            </div>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-5">
            <label class="col-form-label mt-2"><h4 class="m-0">{{ __('submodul.ModulID') }}</h4></label>
            <select class="form-control ModulID" onchange="filter()">
                <option value="">-- {{ __('submodul.view_all') }} --</option>
                @foreach($modulOptions as $option)
                    <option value="{{ $option->ID }}">{{ $option->NamaMasterModul }} - {{ $option->NamaModulGrup }} - {{ $option->NamaModul }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-7">
            <label class="col-form-label mt-2"><h4 class="m-0">{{ __('submodul.keyword_legend') }}</h4></label>
            <input type="text" class="form-control keyword" onkeyup="filter()" placeholder="{{ __('submodul.keyword') }} ..">
        </div>
    </div>
</div>
<div class="card-box">
    <div id="konten"></div>
</div>

@push('scripts')
<script type="text/javascript">
function filter(url) {
    if (url == null) {
        url = "{{ url(request()->segment(1) . '/search') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: "{{ csrf_token() }}",
            ModulID: $('.ModulID').val(),
            keyword: $('.keyword').val()
        },
        success: function(data) {
            $('#konten').html(data);
        }
    });
    return false;
}

function checkall(chkAll, checkid) {
    if (checkid != null) {
        if (checkid.length == null) {
            checkid.checked = chkAll.checked;
        } else {
            for (i = 0; i < checkid.length; i++) {
                checkid[i].checked = chkAll.checked;
            }
        }

        $("input:checkbox[name='checkID[]']").parents('tr').removeClass('table-danger');
        $("input:checkbox[name='checkID[]']:checked").parents('tr').addClass('table-danger');
    }
}

filter();
</script>
@endpush

@endsection
