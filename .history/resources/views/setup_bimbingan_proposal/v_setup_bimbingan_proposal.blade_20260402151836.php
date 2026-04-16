@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h4 class="m-0">Fakultas</h4></label>
                <select class="FakultasID form-control" onchange="filter()">
                    <option value=""> -- {{ __('header_lang.view_all') }} -- </option>
                    @foreach ($fakultasOptions as $row)
                        <option value="{{ $row->ID }}">{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label class="col-form-label mt-2"><h4 class="m-0">{{ __('header_lang.keyword_legend') }}</h4></label>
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

@push('scripts')
<script>
function filter(url) {
    if (url == null) {
        url = "{{ url(request()->segment(1) . '/search') }}";
    }

    $.ajax({
        type: 'POST',
        url: url,
        data: {
            _token: '{{ csrf_token() }}',
            FakultasID: $('.FakultasID').val(),
            keyword: $('.keyword').val()
        },
        success: function (data) {
            $('#konten').html(data);
        }
    });

    return false;
}

filter();
</script>
@endpush
@endsection
