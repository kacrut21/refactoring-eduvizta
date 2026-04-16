<p>{!! $total_row !!}</p>

<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="30%">Nama</th>
                <th class="text-center" width="8%">NIP</th>
                <th class="text-center" width="8%">Jenis Kelamin</th>
                <th class="text-center" width="15%">Jabatan Struktural</th>
                <th class="text-center" width="10%">Last Activity</th>
                <th width="5%">Option</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @forelse($query as $row)
                @php $lastLogin = $lastActivities->get($row->NIP); @endphp
                <tr class="karyawan_{{ $row->ID }}">
                    <td class="text-center align-middle">{{ ++$no }}.</td>
                    <td>{{ trim($row->Title . ' ' . $row->Nama . ($row->Gelar ? ', ' . $row->Gelar : '')) }}</td>
                    <td>{{ $row->NIP }}</td>
                    <td>{{ $row->Kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ get_field($row->Jabatan1, 'jabatanstruktural') }}</td>
                    <td class="text-center">{{ $lastLogin->CreatedAt ?? '' }}</td>
                    <td class="text-center">
                        <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','karyawan');">Reset Password</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="row mt-3">
    <div class="col-md-12">{!! $link !!}</div>
</div>

<script>
tablesorter();
</script>
