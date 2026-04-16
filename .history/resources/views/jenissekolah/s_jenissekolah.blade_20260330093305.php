<p>{!! $total_row !!}</p>
<form id="f_delete_jenissekolah" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="8%">{{ __('jenissekolah.KdJenSekolah') }}</th>
                <th class="text-center" width="43%">{{ __('jenissekolah.Nama') }}</th>
                <th class="text-center" width="40%">Jurusan Sekolah</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; @endphp
        @foreach($query as $row)
            <tr class="jenissekolah_{{ $row->ID }}">
                <td class="text-center align-middle">{{ ++$no }}.</td>
                <td class="text-center align-middle">
                    @if(($Update ?? '') == 'YA')
                        <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->KdJenSekolah ?? '' }}</a>
                    @else
                        {{ $row->KdJenSekolah ?? '' }}
                    @endif
                </td>
                <td class="align-middle">{{ $row->Nama ?? '' }}</td>
                <td>
                    @if(!empty($row->JurusanSekolahID))
                        @foreach(explode(',', $row->JurusanSekolahID) as $value)
                            {{ get_field($value, 'jurusansekolah') }}<br>
                        @endforeach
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

$('#f_delete_jenissekolah').submit(function(e){
    e.preventDefault();

    $.ajax({
        type: 'POST',
        url: $('#f_delete_jenissekolah').attr('action'),
        data: $('#f_delete_jenissekolah').serialize(),
        success: function(data){
            $('#isi_load').html(data);
            $('#hapus').modal('hide');
            alertsuccess("{{ __('header_lang.alert-success-delete') }}");
        },
        error: function(){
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
