<p>{!! $total_row !!}</p>
<form id="f_delete_wisuda" action="{{ url(request()->segment(1) . '/delete') }}">
@csrf
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_wisuda')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="text-center" width="2%">No.</th>
                <th>{{ __('wisuda.NamaPeriode') }}</th>
                <th>{{ __('wisuda.TanggalMulai') }}</th>
                <th>{{ __('wisuda.TanggalSelesai') }}</th>
                <th>{{ __('wisuda.TanggalWisuda') }}</th>
                <th>{{ __('wisuda.Tempat') }}</th>
                <th>Kuota (terisi)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
                @php
                    $onClick = '';
                @endphp
                <tr class="wisuda_{{ $row->ID }}">
                    @if(($Delete ?? '') == 'YA')
                        @if((string) ($row->status ?? 0) === '0')
                            <td class="align-middle">
                                <div class="checkbox checkbox-info">
                                    <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                    <label for="checkID{{ $i }}"></label>
                                </div>
                            </td>
                            @php $i++; @endphp
                        @else
                            <td></td>
                        @endif
                    @endif
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        @if(($Update ?? '') == 'YA')
                            <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ $row->NamaPeriode }}</a>
                        @else
                            {{ $row->NamaPeriode }}
                        @endif
                    </td>
                    <td class="text-center">{{ tgl($row->TanggalMulai, '02') }}</td>
                    <td class="text-center">{{ tgl($row->TanggalSelesai, '02') }}</td>
                    <td class="text-center">{{ tgl($row->TanggalWisuda, '02') }}</td>
                    <td class="text-center">{{ $row->Tempat }}</td>
                    <td class="text-center">{{ $row->Kuota . ' (' . ($row->KuotaTerisi ?? 0) . ')' }}</td>
                    <td class="text-center">
                        @if((string) ($row->status ?? 0) === '0')
                            <span class='badge badge-danger'>Belum Aktif</span>
                        @elseif((string) ($row->status ?? 0) === '1')
                            <span class='badge badge-success'>Aktif</span>
                        @elseif((string) ($row->status ?? 0) === '2')
                            <span class='badge badge-info'>Selesai</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if((string) ($row->status ?? 0) === '0')
                            @if(empty($activePeriod?->ID))
                                @php $onClick = 'bukatutup(' . $row->ID . ',1)'; @endphp
                            @else
                                @php $onClick = "swal('Peringatan','Anda Harus Menutup Periode Aktif untuk Membuka Periode Wisuda Baru','error')"; @endphp
                            @endif
                            <button onclick="{!! $onClick !!}" type="button" class="btn btn-primary block">Buka</button>
                        @elseif((string) ($row->status ?? 0) === '1')
                            <button onclick="bukatutup({{ $row->ID }},2)" type="button" class="btn btn-danger block">Tutup</button>
                        @elseif((string) ($row->status ?? 0) === '2')
                            <button onclick="bukatutup({{ $row->ID }},1)" type="button" class="btn btn-warning block">Buka</button>
                        @endif
                    </td>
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
</form>

<script>
tablesorter();

function closeDeleteModalWisuda(){
    $('#hapus').modal('hide');
    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
}

$('#f_delete_wisuda').submit(function(e){
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: $('#f_delete_wisuda').attr('action'),
        data: $('#f_delete_wisuda').serialize(),
        success:function(){
            closeDeleteModalWisuda();
            alertsuccess("{{ __('header_lang.alert-success-delete') }}");
            filter();
        },
        error: function(){
            closeDeleteModalWisuda();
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
        url : "{{ url('welcome/test') }}?table={{ request()->segment(1) }}&field=NamaPeriode",
        type: 'POST',
        data: $("input:checkbox[name='checkID[]']:checked").serialize() + '&_token={{ csrf_token() }}',
        success: function(data){
            $('.data_name').html(data);
        }
    });
});

function bukatutup(id,status){
    $.ajax({
        url : "{{ url(request()->segment(1) . '/bukatutup') }}",
        type: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            id: id,
            status: status,
        },
        beforeSend: function(){
            $('.loading').fadeIn('fast');
        },
        success: function(){
            $('.loading').fadeOut('fast');
            if(status == 1){
                swal('Berhasil','Membuka periode wisuda berhasil','success');
            }else if(status == 2){
                swal('Berhasil','Menutup periode wisuda berhasil','success');
            }
            filter();
        },
        error : function(){
            $('.loading').fadeOut('fast');
            alert('error');
            filter();
        }
    });
}
</script>