<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? 'Tidak') == 'YA')
                <th>
                    <div class="checkbox checkbox-info">
                        <input type="checkbox" name="checkAll" id="checkAll" onclick="checkall(this,document.forms.item('checkID[]')); show_btnDelete();">
                        <label for="checkAll"></label>
                    </div>
                </th>
                @endif
                <th class="center" width="2%">No.</th>
                <th class="center" width="40%">Judul</th>
                <th class="center" width="40%">URL Video</th>
                <th class="center" width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset ?? 0; @endphp
        @foreach($query as $i => $row)
            <tr class="video_{{ $row->id }}">
                @if(($Delete ?? 'Tidak') == 'YA')
                <td>
                    <div class="checkbox checkbox-info">
                        <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->id }}" >
                        <label for="checkID{{ $i }}"></label>
                    </div>
                </td>
                @endif
                <td class="center">{{ ++$no }}.</td>
                <td class="center">
                    @if(($Update ?? 'Tidak') == 'YA')
                        <a href="javascript:void(0)" onclick="window.location.href='{{ url('alumni_video/view/'.$row->id) }}'">{{ $row->judul ?? '' }}</a>
                    @else
                        {{ $row->judul ?? '' }}
                    @endif
                </td>
                <td class="center">{{ $row->urlvideo ?? '' }}</td>
                <td class="center">
                    @if(($row->status ?? 0) == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Tidak Aktif</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="hapus" class="modal" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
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
                <button type="button" onclick="hapusvideo()" class="btn btn-danger waves-effect" >{{ __('header_lang.delete') }}</button>
                <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        {!! $link ?? '' !!}
    </div>
</div>

<script type="text/javascript">
function show_btnDelete(){
    var i = 0;
    var hasil = false;
    var checkboxes = document.getElementsByName('checkID[]');
    while(checkboxes.length > i)
    {
        if($('#checkID'+i).is(':checked'))
        {
            hasil = true;
            break;
        }
        i++;
    }
    
    if(hasil == true) {
        $('#btnDelete').removeAttr('disabled');
        $('#btnDelete').removeAttr('title');
        $('#btnDelete').attr('data-target','#hapus');
        $('#btnDelete').attr('data-toggle','modal');
    }
    else
    {
        $('#btnDelete').attr('disabled','disabled');
        $('#btnDelete').removeAttr('data-target');
        $('#btnDelete').removeAttr('data-toggle');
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
        url : "{{ url('alumni_video/getJudul') }}",
        type: "POST",
        data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
        success: function(data){
            $('.data_name').html(data);
        }
    });
});

function hapusvideo(){
    $.ajax({
        type: "POST",
        url : "{{ url('alumni_video/delete') }}",
        data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
        success: function(data){
            $('#hapus').modal('hide');
            filter();
            berhasil();
            alertsuccess();
        }
    });
}
</script>
