<p>{!! $total_row !!}</p>
<form id="f_delete_pengumuman" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th width="2%">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_pengumuman')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="text-center" width="2%">No.</th>
                <th>{{ __('pengumuman.perihal') }}</th>
                <th>{{ __('pengumuman.Nama') }}</th>
                <th>{{ __('pengumuman.keterangan') }}</th>
                <th>{{ __('pengumuman.TabelUserID') }}</th>
                <th>{{ __('pengumuman.Tanggal') }}</th>
                <th>{{ __('pengumuman.TanggalExpire') }}</th>
                <th>{{ __('pengumuman.File') }}</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; $i = 0; @endphp
        @foreach($query as $row)
            <tr class="pengumuman_{{ $row->ID }}">
                @if(($Delete ?? '') == 'YA')
                    <td class="align-middle">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                            <label for="checkID{{ $i }}"></label>
                        </div>
                    </td>
                    @php $i++; @endphp
                @endif
                <td class="text-center align-middle">{{ ++$no }}.</td>
                <td class="align-middle">
                    @if(($Update ?? '') == 'YA')
                        <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->perihal ?? '' }}</a>
                    @else
                        {{ $row->perihal ?? '' }}
                    @endif
                </td>
                <td>{{ $row->Nama ?? '' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($row->keterangan ?? '', 100) }}</td>
                <td>{{ get_field($row->TabelUserID, 'tipeuser') }}</td>
                <td>{{ $row->Tanggal ?? '' }}</td>
                <td>{{ $row->TanggalExpire ?? '' }}</td>
                <td>
                    @if(!empty($row->File))
                        <a target="_blank" href="{{ asset('pengumuman/' . $row->File) }}">{{ $row->File }}</a>
                    @else
                        Tidak Ada
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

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
</form>

<script>
tablesorter();

function closeDeleteModalPengumuman(){
    $('#hapus').modal('hide');
    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
}

$('#f_delete_pengumuman').submit(function(e){
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: $('#f_delete_pengumuman').attr('action'),
        data: $('#f_delete_pengumuman').serialize(),
        success:function(){
            closeDeleteModalPengumuman();
            alertsuccess("{{ __('header_lang.alert-success-delete') }}");
            filter();
        },
        error: function(){
            closeDeleteModalPengumuman();
            alertfail("{{ __('header_lang.alert-error-delete') }}");
        }
    });
    return false;
});

function show_btnDelete(){
    i=0; hasil = false;
    while(document.getElementsByName('checkID[]').length > i)
    {
        var checkname = document.getElementById('checkID'+i).checked;

        if(checkname == true)
        {
            hasil = true;
        }
        i++;
    }
    if(hasil == true) {
        $('#btnDelete').removeAttr('disabled');
        $('#btnDelete').removeAttr('href');
        $('#btnDelete').removeAttr('title');
        $('#btnDelete').attr('href', '#hapus');
    }
    else
    {
        $('#btnDelete').attr('disabled','disabled');
        $('#btnDelete').attr('href','#');
        $('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
    }
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function(){
    if(this.checked == true){
        $(this).parents('tr').addClass('table-danger');
    }
    else
    {
        $(this).parents('tr').removeClass('table-danger');
    }
});

$('#btnDelete').click(function(){
    $.ajax({
        url : "{{ url('welcome/test') }}?table={{ request()->segment(1) }}&field=Nama",
        type: 'POST',
        data: $("input:checkbox[name='checkID[]']:checked").serialize(),
        success: function(data){
            $('.data_name').html(data);
        }
    });
});
</script>
