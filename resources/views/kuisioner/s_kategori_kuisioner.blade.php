<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <input type="hidden" value="{{ $limit }}" id="limit" name="limit" />
    <input type="hidden" value="{{ $jumlah }}" id="jumlah" name="jumlah" />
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
                <th width="45%">Nama</th>
                <th width="35%">Tipe</th>
                <th width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 0;
                $i = 0;
                $service = app(App\Services\KuisionerService::class);
                $tipe_list = $service->getTipeKategori();
            @endphp
            @if(count($query) > 0)
                @foreach($query as $row)
                    @php
                        $row = (object) $row;
                        $hasRelation = $service->cekRelasiKategori($row->ID);
                    @endphp
                    <tr class="kategori_{{ $row->ID }}">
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
                                <a href="{{ url('kuisioner/viewDataKategori/'.$row->ID) }}">{{ $row->Nama ?? '-' }}</a>
                            @else
                                {{ $row->Nama ?? '-' }}
                            @endif
                        </td>
                        <td>{{ $tipe_list[$row->Tipe] ?? $row->Tipe ?? '-' }}</td>
                        <td class="text-center">
                            <div style="padding-right: 5px; padding-left: 5px;">
                                <button type="button" class="btn btn-success kontrol" id="up" title="Up"> <i class="fa fa-sort-up" aria-hidden="true"></i> </button> 
                                <button type="button" class="btn btn-success mt-2 kontrol" id="down" title="Down"> <i class="fa fa-sort-down" aria-hidden="true"></i> </button>
                            </div>
                            <input type="hidden" name="checkID2[]" value="{{ $row->ID }}">
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<script>
$(document).ready(function(){
    $("#up, #down").click(function(){
        var row = $(this).parents("tr:first");
        if ($(this).is("#up")) {
            row.insertBefore(row.prev());
            updateUrut();
        } else {
            row.insertAfter(row.next());
            updateUrut();
        }
    });

    $(document).on('change', "input:checkbox[name='checkID[]']", function(){
        if(this.checked == true){
            $(this).parents('tr').addClass('table-danger');
        } else {
            $(this).parents('tr').removeClass('table-danger');
        }
        show_btnDelete();
    });
});

function updateUrut()
{
    // Logika update urut AJAX bisa ditambahkan di sini
}
</script>
