<p>{!! $total_row !!}</p>
<form id="f_delete_mastermodul" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_mastermodul')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="align-middle text-center" width="2%">No.</th>
                <th class="align-middle text-center">{{ __('mastermodul.Urut') }}</th>
                <th class="align-middle" width="93%">{{ __('mastermodul.Nama') }}</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; $i = 0; @endphp
        @foreach($query as $row)
            <tr class="mastermodul_{{ $row->ID }}">
                @if(($Delete ?? '') == 'YA')
                    <td>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                            <label for="checkID{{ $i }}"></label>
                        </div>
                        @php $i++; @endphp
                    </td>
                @endif
                <td class="align-middle text-center">{{ ++$no }}.</td>
                <td class="align-middle text-center">{{ $row->Urut ?? '' }}</td>
                <td class="align-middle">
                    @if(($Update ?? '') == 'YA')
                        <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->Nama ?? '' }}</a>
                    @else
                        {{ $row->Nama ?? '' }}
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="hapus">{{ __('mastermodul.confirm_header') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <p>{{ __('mastermodul.confirm_message') }}</p>
                    <p class="data_name"></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect">{{ __('mastermodul.delete') }}</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('mastermodul.close') }}</button>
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

<div id="mastermodul-texts"
    data-success-delete="{{ __('mastermodul.alert_success_delete') }}"
    data-error-delete="{{ __('mastermodul.alert_error_delete') }}"
    data-delete-title="{{ __('mastermodul.delete_title') }}"
    data-selected-data="{{ __('mastermodul.selected_data') }}"></div>

<script>
var mastermodulText = document.getElementById('mastermodul-texts').dataset;

tablesorter();

$('#f_delete_mastermodul').submit(function(e){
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
            alertsuccess(mastermodulText.successDelete);
            filter();
        },
        error: function(){
            $('#hapus').modal('hide');
            $('body').removeClass('modal-open');
            $('.modal-backdrop').remove();
            alertfail(mastermodulText.errorDelete);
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
        $('#btnDelete').attr('title', mastermodulText.deleteTitle);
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
        selectedNames.push($(this).closest('tr').find('td:last').text().trim());
    });

    if (selectedNames.length > 0) {
        $('.data_name').html('<strong>' + mastermodulText.selectedData + '</strong><br>' + selectedNames.join('<br>'));
    } else {
        $('.data_name').html('');
    }
});
</script>
