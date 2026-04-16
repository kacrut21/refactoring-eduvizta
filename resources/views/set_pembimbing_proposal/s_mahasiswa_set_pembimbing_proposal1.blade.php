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
                <th width="15%">NPM</th>
                <th width="35%">Nama</th>
                <th width="15%">Tahun Masuk</th>
                <th width="25%">Program / Prodi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; $i = 0; @endphp
            @foreach($query as $row)
                <tr class="mahasiswa_{{ $row->MahasiswaID }}">
                    <td>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkID{{ $tipe }}[]" id="checkID{{ $tipe }}{{ $i }}" value="{{ $row->ID_krs }}_{{ $row->ID }}">
                            <label for="checkID{{ $tipe }}{{ $i }}"></label>
                        </div>
                    </td>
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>{{ $row->NPM }}</td>
                    <td>{{ $row->Nama }}</td>
                    <td class="text-center">{{ $row->TahunMasuk }}</td>
                    <td>{{ get_field($row->ProgramID, 'program') }} / {{ get_field($row->ProdiID, 'programstudi') }}</td>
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
