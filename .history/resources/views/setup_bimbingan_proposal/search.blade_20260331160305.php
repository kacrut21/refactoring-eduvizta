<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th width="45%">Program Studi</th>
                <th width="20%">Minimal Bimbingan</th>
                <th width="20%">Jumlah Pembimbing</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @foreach ($query as $row)
                <tr>
                    <td class="text-center align-middle">{{ ++$no }}.</td>
                    <td class="align-middle">
                        @if ($Update == 'YA')
                            <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ get_field($row->JenjangID, 'jenjang', 'Nama') }} {{ $row->Nama }}</a>
                        @else
                            {{ get_field($row->JenjangID, 'jenjang', 'Nama') }} {{ $row->Nama }}
                        @endif
                    </td>
                    <td class="align-middle">{{ $row->MinBimbingan ?? 0 }}</td>
                    <td class="align-middle">{{ $row->JumlahPembimbing ?? 0 }}</td>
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

<script>
tablesorter();
</script>

<script src="{{ url('assets/theme/scripts/responsive-table.js') }}"></script>
