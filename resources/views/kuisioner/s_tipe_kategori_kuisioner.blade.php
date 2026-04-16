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
                <th width="30%">Kode</th>
                <th width="35%">Nama</th>
                <th width="25%">Skala</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 0;
                $i = 0;
                $service = app(App\Services\KuisionerService::class);
            @endphp
            @if(count($query) > 0)
                @foreach($query as $row)
                    @php
                        $row = (object) $row;
                        $hasRelation = $service->cekRelasiTipeKategori($row->Kode);
                    @endphp
                    <tr class="tipe_kategori_{{ $row->ID }}">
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
                                <a href="{{ url('kuisioner/viewDataTipeKategori/'.$row->ID) }}">{{ $row->Kode ?? '-' }}</a>
                            @else
                                {{ $row->Kode ?? '-' }}
                            @endif
                        </td>
                        <td>{{ $row->Nama ?? '-' }}</td>
                        <td class="text-center">{{ $row->Skala ?? '0' }}</td>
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
    $(document).on('change', "input:checkbox[name='checkID[]']", function(){
        if(this.checked == true){
            $(this).parents('tr').addClass('table-danger');
        } else {
            $(this).parents('tr').removeClass('table-danger');
        }
        show_btnDelete();
    });
});
</script>
