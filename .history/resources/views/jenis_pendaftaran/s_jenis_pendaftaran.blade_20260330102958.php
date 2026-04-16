<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th width="20%">Kode</th>
                <th width="40%">Nama</th>
                <th width="40%">Status</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; @endphp
        @foreach($query as $row)
            <tr class="jenis_pendaftaran_{{ $row->ID }}">
                <td class="text-center">{{ ++$no }}.</td>
                <td>{{ $row->Kode ?? '' }}</td>
                <td>{{ $row->Nama ?? '' }}</td>
                <td>
                    @php $disabled = (($row->ProsesBuka ?? 0) == 1) ? 'disabled' : ''; @endphp
                    <div class="radio radio-primary mb-1">
                        <input {{ $disabled }} onchange="changestatus({{ $row->ID }})" type="radio" name="Status_{{ $row->ID }}" class="Status_{{ $row->ID }}" value="ya" id="radioon{{ $row->ID }}" {{ (($row->Aktif ?? '') == 'ya') ? 'checked=checked' : '' }}>
                        <label for="radioon{{ $row->ID }}">
                            ON
                        </label>
                    </div>
                    <div class="radio radio-primary">
                        <input {{ $disabled }} onchange="changestatus({{ $row->ID }})" type="radio" name="Status_{{ $row->ID }}" class="Status_{{ $row->ID }}" value="tidak" id="radiooff{{ $row->ID }}" {{ (($row->Aktif ?? '') == 'tidak') ? 'checked=checked' : '' }}>
                        <label for="radiooff{{ $row->ID }}">
                            OFF
                        </label>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="hapus">{{ __('header_lang.confirm_header') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <p>{{ __('header_lang.confirm_message') }}</p>
                    <p class="data_name"></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect">{{ __('header_lang.delete') }}</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

<script>
function changestatus(ID){
    var val = $('input[name=Status_' + ID + ']:checked').val();
    $.ajax({
        url: "{{ url(request()->segment(1) . '/changestatus') }}",
        data: {
            _token: "{{ csrf_token() }}",
            ID: ID,
            Aktif: val
        },
        type: 'POST',
        success:function(data){
            if(data == 1){
                swal('Berhasil!', 'Perubahan Status Aktif Sukses', 'success');
                filter();
            }
            else{
                swal('Gagal!', 'Perubahan Status Aktif Gagal', 'error');
            }
        }
    });
}

tablesorter();
</script>
