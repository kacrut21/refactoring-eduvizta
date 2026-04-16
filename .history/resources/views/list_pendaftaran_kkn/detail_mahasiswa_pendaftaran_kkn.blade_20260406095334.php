<div class="table-responsive">
    <table class="table table-hover table-bordered tablesorter">
        <thead class="bg-info text-white">
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Program</th>
                <th>HP</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 0; @endphp
            @foreach($mahasiswa_kkn as $row)
                <tr>
                    <td>{{ ++$no }}</td>
                    <td>{{ $row->NIM }}</td>
                    <td>{{ $row->NamaLengkap }}</td>
                    <td>{{ get_field($row->JenjangID, 'jenjang') }} | {{ get_field($row->ProdiID, 'programstudi') }}</td>
                    <td>{{ get_field($row->ProgramID, 'program') }}</td>
                    <td>{{ $row->HP }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
