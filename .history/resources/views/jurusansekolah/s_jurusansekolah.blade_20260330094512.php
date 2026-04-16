<p>{!! $total_row !!}</p>
<form id="f_delete_jurusansekolah" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_jurusansekolah')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="8%">Kode</th>
                <th class="text-center" width="43%">Nama</th>
                <th class="text-center" width="40%">Program Studi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; $i = 0; $arrProdi = []; @endphp
            @foreach($query as $row)
                <tr class="jurusansekolah_{{ $row->ID }}">
                    @if(($Delete ?? '') == 'YA')
                        <td class="align-middle">
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                <label for="checkID{{ $i }}"></label>
                            </div>
                        </td>
                    @endif
                    <td class="text-center align-middle">{{ ++$no }}.</td>
                    <td class="text-center align-middle">
                        @if(($Update ?? '') == 'YA')
                            <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->Kode ?? '' }}</a>
                        @else
                            {{ $row->Kode ?? '' }}
                        @endif
                    </td>
                    <td class="align-middle">{{ $row->Nama ?? '' }}</td>
                    <td>
                        @if(!empty($row->ProdiID))
                            @foreach(explode(',', $row->ProdiID) as $value)
                                @php
                                    if (!isset($arrProdi[$value])) {
                                        $getprodi = get_id($value, 'programstudi');
                                        $arrProdi[$value] = get_field($getprodi->JenjangID, 'jenjang') . ' | ' . $getprodi->Nama;
                                    }
                                @endphp
                                {{ '• ' . $arrProdi[$value] }}<br>
                            @endforeach
                        @endif
                    </td>
                </tr>
                @php $i++; @endphp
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

$('#f_delete_jurusansekolah').submit(function(e){
    e.preventDefault();

    $.ajax({
        type: 'POST',
        url: $('#f_delete_jurusansekolah').attr('action'),
        data: $('#f_delete_jurusansekolah').serialize(),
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
