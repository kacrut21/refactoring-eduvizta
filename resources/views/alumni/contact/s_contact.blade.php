<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? 'Tidak') == 'YA')
                <th width="2%">
                    <div class="checkbox checkbox-info">
                        <input type="checkbox" name="checkAll" id="checkAll" onclick="checkall(this,document.forms.item('checkID[]')); show_btnDelete();">
                        <label for="checkAll"></label>
                    </div>
                </th>
                @endif
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="30%">Nama</th>
                <th class="text-center" width="20%">Email</th>
                <th class="text-center" width="15%">Action</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset ?? 0; @endphp
        @foreach($query as $i => $row)
            <tr class="contact_{{ $row->id }}">
                @if(($Delete ?? 'Tidak') == 'YA')
                <td>
                    <div class="checkbox checkbox-info">
                        <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->id }}" >
                        <label for="checkID{{ $i }}"></label>
                    </div>
                </td>
                @endif
                <td class="text-center">{{ ++$no }}.</td>
                <td class="left">{{ $row->nama ?? '' }}</td>
                <td class="text-center">{{ $row->email ?? '' }}</td>
                <td class="text-center">
                    <a class="btn btn-sm btn-info" href="#modal-detail{{ $no }}" data-toggle="modal" role="button">
                        <i class="mdi mdi-magnify"></i> Detail
                    </a>
                    <div id="modal-detail{{ $no }}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-detail{{ $no }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-left">
                                <div class="modal-header">
                                    <h4 class="modal-title">Detail Isi Contact Pengunjung</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                </div>
                                <div class="modal-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <tr>
                                                <th width="30%">Nama</th>
                                                <td>{{ $row->nama ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td>{{ $row->email ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal</th>
                                                <td>{{ $row->tanggal ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Isi</th>
                                                <td>{!! nl2br(e($row->isi ?? '')) !!}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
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
                <button type="button" onclick="hapuscontact()" class="btn btn-danger waves-effect" >{{ __('header_lang.delete') }}</button>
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
        url : "{{ url('alumni_contact/getJudul') }}",
        type: "POST",
        data: $("input:checkbox[name='checkID[]']:checked").serialize() + "&_token={{ csrf_token() }}",
        success: function(data){
            $('.data_name').html(data);
        }
    });
});

function hapuscontact(){
    $.ajax({
        type: "POST",
        url : "{{ url('alumni_contact/delete') }}",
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
