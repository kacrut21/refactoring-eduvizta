<p>{!! $total_row !!}</p>
<form id="f_delete_modulgrup" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_modulgrup')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="text-center align-middle" width="2%">No.</th>
                <th class="align-middle" width="82%">{{ __('modulgrup.Nama') }}</th>
                <th class="text-center align-middle" width="11%">{{ __('modulgrup.Urut') }}</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; $i = 0; @endphp
        @foreach($query as $row)
            <tr class="modulgrup_{{ $row->ID }}">
                @if(($Delete ?? '') == 'YA')
                    <td>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                            <label for="checkID{{ $i }}"></label>
                        </div>
                    </td>
                @endif
                <td class="text-center align-middle">{{ ++$no }}.</td>
                <td class="align-middle">
                    @if(($Update ?? '') == 'YA')
                        <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->Nama ?? '' }}</a>
                    @else
                        {{ $row->Nama ?? '' }}
                    @endif
                </td>
                <td class="text-center align-middle">{{ $row->Urut ?? '' }}</td>
            </tr>
            @php $i++; @endphp
        @endforeach
        </tbody>
    </table>
    <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="hapus">{{ __('modulgrup.confirm_header') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <p>{{ __('modulgrup.confirm_message') }}</p>
                    <p class="data_name"></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect">{{ __('modulgrup.delete') }}</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('modulgrup.close') }}</button>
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

<div id="modulgrup-texts"
    data-success-delete="{{ __('modulgrup.alert_success_delete') }}"
    data-error-delete="{{ __('modulgrup.alert_error_delete') }}"
    data-delete-title="{{ __('modulgrup.delete_title') }}"
    data-selected-data="{{ __('modulgrup.selected_data') }}"></div>

<script>
var modulgrupText = document.getElementById('modulgrup-texts').dataset;

tablesorter();

$('#f_delete_modulgrup').submit(function(e){
    e.preventDefault();

    $.ajax({
        type: 'POST',
        url: $(this).attr('action'),
        data: $(this).serialize(),
        success: function(data){
            $('#isi_load').html(data);
            $('#hapus').modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            alertsuccess(modulgrupText.successDelete);
            filter();
        },
        error: function(){
            $('#hapus').modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            alertfail(modulgrupText.errorDelete);
        }
    });
    return false;
});

function show_btnDelete(){
    var i = 0;
    var hasil = false;
    while (document.getElementsByName('checkID[]').length > i) {
        var checkname = document.getElementById('checkID' + i).checked;
        if (checkname == true) {
            hasil = true;
        }
        i++;
    }
    if (hasil == true) {
        $('#btnDelete').removeAttr('disabled');
        $('#btnDelete').removeAttr('href');
        $('#btnDelete').removeAttr('title');
        $('#btnDelete').attr('href', '#hapus');
    } else {
        $('#btnDelete').attr('disabled', 'disabled');
        $('#btnDelete').attr('href', '#');
        $('#btnDelete').attr('title', modulgrupText.deleteTitle);
    }
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function(){
    if (this.checked == true) {
        $(this).parents('tr').addClass('table-danger');
    } else {
        $(this).parents('tr').removeClass('table-danger');
    }
});

$('#btnDelete').click(function(){
    var selectedNames = [];

    $("input:checkbox[name='checkID[]']:checked").each(function() {
        selectedNames.push($(this).closest('tr').find('td:nth-last-child(2)').text().trim());
    });

    if (selectedNames.length > 0) {
        $('.data_name').html('<strong>' + modulgrupText.selectedData + '</strong><br>' + selectedNames.join('<br>'));
    } else {
        $('.data_name').html('');
    }
});
</script>
