<p>{!! $total_row !!}</p>
<form id="f_delete_fakultas" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th class="sorterfalse">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_fakultas')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="text-center align-middle" width="2%">No.</th>
                <th class="align-middle text-center" style="width:10%;">{{ __('fakultas.FakultasID') }}</th>
                <th class="align-middle text-center" style="width:60%;">{{ __('fakultas.Nama') }}</th>
                <th class="text-center" style="width:30%;">Ketua</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; $i = 0; @endphp
        @foreach($query as $row)
            <tr class="fakultas_{{ $row->ID }}">
                @if(($Delete ?? '') == 'YA')
                    <td class="align-middle sorterfalse">
                        <div class="checkbox checkbox-info">
                            @if(empty($row->ProdiID))
                                <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                <label for="checkID{{ $i }}"></label>
                                @php $i++; @endphp
                            @else
                                -
                            @endif
                        </div>
                    </td>
                @endif
                <td class="text-center align-middle">{{ ++$no }}.</td>
                <td class="text-center align-middle">{{ $row->FakultasID ?? '' }}</td>
                <td class="align-middle">
                    @if(($Update ?? '') == 'YA')
                        <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->Nama ?? '' }}</a>&nbsp;<small>(
                        <a class="text-dark" href="{{ url(request()->segment(1) . '/program_studi/' . $row->ID) }}">{{ __('fakultas.look_study_program') }}</a> )</small>
                    @else
                        {{ $row->Nama ?? '' }}
                    @endif
                </td>
                <td class="text-center">{{ $row->DekanLabel ?? '' }}</td>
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
</form>

<script>
tablesorter();

function closeDeleteModalFakultas(){
    $('#hapus').modal('hide');
    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
}

$('#f_delete_fakultas').submit(function(e){
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: $('#f_delete_fakultas').attr('action'),
        data: $('#f_delete_fakultas').serialize(),
        success:function(){
            closeDeleteModalFakultas();
            alertsuccess("{{ __('header_lang.alert-success-delete') }}");
            filter();
        },
        error: function(){
            closeDeleteModalFakultas();
            alertfail("{{ __('header_lang.alert-error-delete') }}");
        }
    });
    return false;
});

function show_btnDelete(){
    i = 0; hasil = false;
    while(document.getElementsByName('checkID[]').length > i)
    {
        var checkname = document.getElementById('checkID' + i).checked;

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
