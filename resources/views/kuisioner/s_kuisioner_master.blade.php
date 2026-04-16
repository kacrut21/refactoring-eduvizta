<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <input type="hidden" value="{{ $limit }}" id="limit" name="limit" />
    <input type="hidden" value="{{ $jumlah }}" id="jumlah" name="jumlah" />
    <input type="hidden" value="{{ $keyword }}" id="keyword" name="keyword" />
    <table class="table table-hover table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                @if(($Delete ?? '') == 'YA')
                    <th width="2%">
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this, 'checkID[]')">
                            <label for="checkAll"></label>
                        </div>
                    </th>
                @endif
                <th class="text-center" width="2%">No.</th>
                <th width="30%">Pertanyaan</th>
                <th width="30%">Pertanyaan Dalam Bahasa Inggris</th>
                <th width="25%">Kategori</th>
                <th width="8%">Tipe Quiz</th>
                <th width="5%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 0;
                $i = 0;
            @endphp
            @if(count($query) > 0)
                @foreach($query as $row)
                    @php
                        $row = (object) $row;
                        $hasRelation = app(App\Services\KuisionerService::class)->cekRelasiMahasiswa($row->ID);
                    @endphp
                    <tr class="kuisioner_{{ $row->ID }}">
                        @if(($Delete ?? '') == 'YA')
                            <td>
                                @if(!$hasRelation)
                                    <div class="checkbox checkbox-info">
                                        <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                        <label for="checkID{{ $i }}"></label>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            @php $i++; @endphp
                        @endif
                        <td class="text-center">{{ ++$no }}.</td>
                        <td>
                            @if(($Update ?? '') == 'YA')
                                <a href="{{ url('kuisioner/viewDataMaster/'.$row->ID.'/'.urlencode($row->Tipe)) }}">{{ $row->Pernyataan }}</a>
                            @else
                                {{ $row->Pernyataan }}
                            @endif
                        </td>
                        <td>{{ $row->Statement ?? '-' }}</td>
                        <td>{{ $row->Kategori ?? '-' }}</td>
                        <td class="text-center">{{ $row->TipeQuis ?? '-' }}</td>
                        <td class="text-center">
                            <div style="padding-right: 5px; padding-left: 5px;">
                                <button type="button" class="btn btn-success kontrol" id="up" title="Up"> <i class="fa fa-sort-up" aria-hidden="true"></i> </button> 
                                <button type="button" class="btn btn-success mt-2 kontrol" id="down" title="Down"> <i class="fa fa-sort-down" aria-hidden="true"></i> </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
                </tr>
            @endif
        </tbody>
    </table>
    
    <div class="row mt-3">
        <div class="col-md-12 text-center">
            <button type="button" class="btn btn-primary" onClick="filter(null, $('#limit').val());" id="btnLoad" name="btnLoad">
                <i class="fa fa-eye" aria-hidden="true"></i> Muat Data Selanjutnya
            </button>
            <div id="pesan"></div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    if ($('#jumlah').val() == 1 || $('#keyword').val() != '') {
        $('.kontrol').attr('disabled', true);
    } else {
        $('.kontrol').removeAttr('disabled');
    }
    
    if (parseInt($('#limit').val()) < parseInt($('#jumlah').val())) {
        $('#btnLoad').show();
    } else {
        $('#btnLoad').hide();
    }
    
    $("#up, #down").click(function(){
        var row = $(this).parents("tr:first");
        if ($(this).is("#up")) {
            row.insertBefore(row.prev());
        } else {
            row.insertAfter(row.next());
        }
    });

    $(document).on('change', "input:checkbox[name='checkID[]']", function(){
        if(this.checked == true){
            $(this).parents('tr').addClass('table-danger');
        }
        else
        {
            $(this).parents('tr').removeClass('table-danger');
        }
        show_btnDelete();
    });
});
</script>
