@php
    $moduleSegment = request()->segment(1) ?: 'c_tempat_kkn';
@endphp

<p>{!! $total_row !!}</p>

<form id="f_delete_tempat_kkn" action="{{ url($moduleSegment . '/delete') }}">
<div class="row">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered tablesorter">
            <thead class="bg-info text-white">
                <tr>
                @if ($Delete == 'YA')
                    <th class="text-center sorterfalse" width="2%">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_tempat_kkn')); show_btnDelete();" />
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                    <th class="text-center" width="2%">No.</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Dosen</th>
                    <th>Tahun Akademik</th>
                    <th>Kuota Mahasiswa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
                <tr class="tempat_kkn_{{ $row->ID }}">
                    @if ($Delete == 'YA')
                        <td>
                            @if ($row->StatusPublish == 0)
                                <div class="checkbox checkbox-info">
                                    <input type="checkbox" onClick="show_btnDelete()" value="{{ $row->ID }}" id="checkID{{ $i }}" name="checkID[]" />
                                    <label for="checkID{{ $i }}"></label>
                                </div>
                                @php $i++; @endphp
                            @else
                                -
                            @endif
                        </td>
                    @endif
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        @if ($Update == 'YA')
                            <a href="{{ url($moduleSegment . '/view/' . $row->ID) }}">{{ $row->Nama }}</a>
                        @else
                            {{ $row->Nama }}
                        @endif
                    </td>
                    <td>{{ $row->Alamat }}</td>
                    <td><b>{{ $row->NIDN }}</b> <br> {{ $row->NamaDosen }}</td>
                    <td>{{ get_field($row->TahunID, 'tahun') }}</td>
                    <td>{{ $row->Kuota }} Org</td>
                    <td class="text-center">
                        @if ($row->StatusPublish == 0)
                            <label class="badge badge-danger">Belum Aktif</label>
                        @elseif ($row->StatusPublish == 1)
                            <label class="badge badge-success">Aktif</label>
                        @elseif ($row->StatusPublish == 2)
                            <label class="badge badge-info">Selesai</label>
                        @endif
                    </td>
                    <td>
                        @if ($row->StatusPublish == 0)
                            <button onclick="bukatutup(Number(this.dataset.id),1)" data-id="{{ $row->ID }}" type="button" class="btn btn-primary waves-effect waves-light">Set Aktif</button>
                        @elseif ($row->StatusPublish == 1)
                            <button onclick="bukatutup(Number(this.dataset.id),2)" data-id="{{ $row->ID }}" type="button" class="btn btn-danger waves-effect waves-light">Set Non-Aktif</button>
                        @elseif ($row->StatusPublish == 2)
                            <button onclick="bukatutup(Number(this.dataset.id),1)" data-id="{{ $row->ID }}" type="button" class="btn btn-success waves-effect waves-light">Set Aktif</button>
                        @endif
                    </td>
                </tr>
            @endforeach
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4>{{ __('header_lang.confirm_header') }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                {{ __('header_lang.confirm_message') }}
                <p class="data_name"></p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger"><icon class="fa fa-trash"></icon> {{ __('header_lang.delete') }}</button>
                <a href="javascript:void(0);" class="btn btn-info" data-dismiss="modal"><icon class="mdi mdi-close"></icon> {{ __('header_lang.close') }}</a>
            </div>
        </div>
    </div>
</div>

</form>

<script>
tablesorter();
$('#f_delete_tempat_kkn').submit(function(){
    $.ajax({
        type: 'POST',
        url: $('#f_delete_tempat_kkn').attr('action'),
        data: $('#f_delete_tempat_kkn').serialize() + '&_token={{ csrf_token() }}',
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
