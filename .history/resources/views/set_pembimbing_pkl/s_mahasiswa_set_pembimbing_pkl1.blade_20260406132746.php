<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-hover table-bordered tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th width="2%">
                    <div class="checkbox checkbox-info">
                        <input type="checkbox" name="checkAll{{ $tipe }}" id="checkAll{{ $tipe }}" onclick="window['checkall' + '{{ $tipe }}'](this)">
                        <label for="checkAll{{ $tipe }}"></label>
                    </div>
                </th>
                <th class="text-center" width="2%">No.</th>
                <th width="21%">Tempat PKL</th>
                <th width="55%">Mahasiswa yang Mengajukan</th>
                <th width="10%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $mhsw = []; $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
                @php
                    if (!isset($mhsw[$row->mhsw_yang_mengajukan])) {
                        $mhsw[$row->mhsw_yang_mengajukan] = get_id($row->mhsw_yang_mengajukan, 'mahasiswa');
                    }
                @endphp
                <tr class="mahasiswa_{{ $row->ID }}">
                    <td>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkID{{ $tipe }}[]" id="checkID{{ $tipe }}{{ $i }}" value="{{ $row->ID }}">
                            <label for="checkID{{ $tipe }}{{ $i }}"></label>
                        </div>
                    </td>
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>{{ $row->NamaIndustri }}</td>
                    <td>{!! !empty($mhsw[$row->mhsw_yang_mengajukan]) ? '<b>' . $mhsw[$row->mhsw_yang_mengajukan]->NPM . '</b><br>' . $mhsw[$row->mhsw_yang_mengajukan]->Nama : '' !!}</td>
                    <td>{{ $row->jumlah }} Org</td>
                </tr>
                @php $i++; @endphp
            @endforeach
        </tbody>
    </table>
</div>
<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

<script>
tablesorter();
</script>