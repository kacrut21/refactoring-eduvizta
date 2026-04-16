@php
    $moduleSegment = request()->segment(1) ?: 'setup_jumlah_penguji';
@endphp

<p>{!! $total_row !!}</p>
<form id="f_delete_setup_jumlah_penguji" action="{{ url($moduleSegment . '/delete') }}">
    <div class="table-responsive">
        <table class="table table-bordered mb-0 table-hover tablesorter">
            <thead class="bg-primary text-white">
                <tr>
                    @if ($Delete == 'YA')
                        <th width="2%">
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_setup_jumlah_penguji')); show_btnDelete();">
                                <label for="checkAll"></label>
                            </div>
                        </th>
                    @endif
                    <th class="text-center" width="2%">No.</th>
                    <th width="15%">Jenjang</th>
                    <th width="15%">Jumlah Penguji</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; $i = 0; @endphp
                @foreach ($query as $row)
                    @php $pengujiSidang = get_field($row->JenjangID, 'penguji_sidang', 'ID', 'JenjangID'); @endphp
                    <tr class="setup_jumlah_penguji_{{ $row->ID }}">
                        @if ($Delete == 'YA')
                            <td class="align-middle">
                                @if (empty($pengujiSidang))
                                    <div class="checkbox checkbox-info">
                                        <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                        <label for="checkID{{ $i }}"></label>
                                    </div>
                                    @php $i++; @endphp
                                @else
                                    -
                                @endif
                            </td>
                        @endif

                        <td class="text-center align-middle">{{ ++$no }}.</td>
                        <td class="align-middle">
                            @if ($Update == 'YA')
                                <a href="{{ url($moduleSegment . '/view/' . $row->ID) }}">{{ get_field($row->JenjangID, 'jenjang', 'Nama') }}</a>
                            @else
                                {{ get_field($row->JenjangID, 'jenjang', 'Nama') }}
                            @endif
                        </td>
                        <td class="align-middle">{{ $row->JumlahPenguji }}</td>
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
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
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
$('#f_delete_setup_jumlah_penguji').submit(function(){
    $.ajax({
        type: 'POST',
        url: $('#f_delete_setup_jumlah_penguji').attr('action'),
        data: $('#f_delete_setup_jumlah_penguji').serialize() + '&_token={{ csrf_token() }}',
        success:function(data){
            $('#isi_load').html(data);
            $('#hapus').modal('hide');

            $( '.alert-success' ).animate({
                backgroundColor: '#dff0d8'
            }, 1000 );
            $( '.alert-success' ).animate({
                backgroundColor: '#b6ef9e'
            }, 1000 );
            $( '.alert-success' ).animate({
                backgroundColor: '#dff0d8'
            }, 1000 );
            $( '.alert-success' ).animate({
                backgroundColor: '#b6ef9e'
            }, 1000 );

            $('.alert-success').show();
            $('.alert-success-content').html("{{ __('header_lang.alert-success-delete') }}");
            window.setTimeout(function() { $('.alert-success').slideUp(); }, 10000);
        },
        error: function(){
            $( '.alert-error' ).animate({
                backgroundColor: '#ec9b9b'
            }, 1000 );
            $( '.alert-error' ).animate({
                backgroundColor: '#df3d3d'
            }, 1000 );
            $( '.alert-error' ).animate({
                backgroundColor: '#ec9b9b'
            }, 1000 );
            $( '.alert-error' ).animate({
                backgroundColor: '#df3d3d'
            }, 1000 );

            $('.alert-error').show();
            $('.alert-error-content').html("{{ __('header_lang.alert-error-delete') }}");
            window.setTimeout(function() { $('.alert-error').slideUp('slow'); }, 6000);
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
        url : "{{ url('welcome/test') }}?table={{ $moduleSegment }}&field=Nama",
        type: 'POST',
        data: $("input:checkbox[name='checkID[]']:checked").serialize() + '&_token={{ csrf_token() }}',
        success: function(data){
            $('.data_name').html(data);
        }
    });
});
</script>

<script src="{{ url('assets/theme/scripts/responsive-table.js') }}"></script>
