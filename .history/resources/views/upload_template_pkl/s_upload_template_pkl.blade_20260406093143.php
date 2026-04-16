@php
    $moduleSegment = request()->segment(1) ?: 'c_upload_template_pkl';
@endphp

<p>{!! $total_row !!}</p>

<form id="f_delete_upload_template" action="{{ url($moduleSegment . '/delete') }}">
<div class="row">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered tablesorter">
            <thead class="bg-info text-white">
                <tr>
                @if ($Delete == 'YA')
                    <th class="text-center" width="2%">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_upload_template')); show_btnDelete();" />
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                    <th class="text-center" width="2%">No.</th>
                    <th>File</th>
                    <th>Deskripsi</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @php
                $no = $offset;
                $i = 0;
            @endphp
            @if (count($query) > 0)
                @foreach ($query as $row)
                    <tr class="upload_template_{{ $row->ID }}">
                        @if ($Delete == 'YA')
                            <td class="center hidden-phone">
                                @if ($row->status == 0)
                                    <div class="checkbox checkbox-info">
                                        <input type="checkbox" onClick="show_btnDelete()" value="{{ $row->ID }}" id="checkID{{ $i }}" name="checkID[]" />
                                        <label for="checkID{{ $i }}"></label>
                                    </div>
                                    @php $i++; @endphp
                                @endif
                            </td>
                        @endif
                        <td class="text-center">{{ ++$no }}.</td>
                        <td>
                            {!! $row->File != '' ? '<a target="_blank" href="' . CLIENT_HOST . '/upload_template_pkl/' . $row->File . '">' . $row->File . '</a>' : 'Tidak Ada' !!}
                            @if ($Update == 'YA')
                                <br>
                                <a href="{{ url($moduleSegment . '/view/' . $row->ID) }}">(<i class="fa fa-edit"></i> Edit Data)</a>
                            @endif
                        </td>
                        <td>{{ $row->DeskripsiFile }}</td>
                        <td class="text-center">
                            @if ($row->status == 0)
                                <button onclick="bukatutup(Number(this.dataset.id),1)" data-id="{{ $row->ID }}" type="button" class="btn btn-primary waves-effect waves-light">Aktif</button>
                            @elseif ($row->status == 1)
                                <button onclick="bukatutup(Number(this.dataset.id),2)" data-id="{{ $row->ID }}" type="button" class="btn btn-danger waves-effect waves-light">Non-Aktif</button>
                            @elseif ($row->status == 2)
                                <button onclick="bukatutup(Number(this.dataset.id),1)" data-id="{{ $row->ID }}" type="button" class="btn btn-success waves-effect waves-light">Aktif</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5"><center><b>Maaf Data Tidak Ditemukan !</b></center></td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>

    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<div class="modal" id="hapus">
    <div class="modal-header">
        <h4>{{ __('header_lang.confirm_header') }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    </div>
    <div class="modal-body">
        {{ __('header_lang.confirm_message') }}
        <p class="data_name"></p>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-danger waves-effect waves-light"><icon class="fa fa-trash"></icon> {{ __('header_lang.delete') }}</button>
        <a href="javascript:void(0);" class="btn btn-info waves-effect waves-light" data-dismiss="modal"><icon class="mdi mdi-close"></icon> {{ __('header_lang.close') }}</a>
    </div>
</div>
</form>

<script>
tablesorter();
$('#f_delete_upload_template').submit(function(){
    $.ajax({
        type: 'POST',
        url: $('#f_delete_upload_template').attr('action'),
        data: $('#f_delete_upload_template').serialize() + '&_token={{ csrf_token() }}',
        success:function(data){
            $('#isi_load').html(data);
            $('#hapus').modal('hide');

            $( '.alert-success' ).animate({ backgroundColor: '#dff0d8' }, 1000 );
            $( '.alert-success' ).animate({ backgroundColor: '#b6ef9e' }, 1000 );
            $( '.alert-success' ).animate({ backgroundColor: '#dff0d8' }, 1000 );
            $( '.alert-success' ).animate({ backgroundColor: '#b6ef9e' }, 1000 );

            $('.alert-success').show();
            $('.alert-success-content').html("{{ __('header_lang.alert-success-delete') }}");
            window.setTimeout(function() { $('.alert-success').slideUp(); }, 10000);
        },
        error: function(){
            $( '.alert-error' ).animate({ backgroundColor: '#ec9b9b' }, 1000 );
            $( '.alert-error' ).animate({ backgroundColor: '#df3d3d' }, 1000 );
            $( '.alert-error' ).animate({ backgroundColor: '#ec9b9b' }, 1000 );
            $( '.alert-error' ).animate({ backgroundColor: '#df3d3d' }, 1000 );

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
        var checkname = document.getElementById('checkID'+i).checked;

        if(checkname == true)
        {
            hasil = true;
        }
        i++;
    }
    if(hasil == true) {
        $('#btnDelete').removeClass('disabled');
    }
    else
    {
        $('#btnDelete').addClass('disabled');
    }
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function(){
    if(this.checked == true){
        $(this).parents('tr').addClass('checked_tabel');
    }
    else
    {
        $(this).parents('tr').removeClass('checked_tabel');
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

function bukatutup(id,status){
    $.ajax({
        url : "{{ url($moduleSegment . '/bukatutup') }}",
        type: 'POST',
        data: {
            id:id,
            status:status,
            _token:'{{ csrf_token() }}'
        },
        success: function(){
            filter();
        },
        error : function(){
            alert('error');
        }
    });
}
</script>
