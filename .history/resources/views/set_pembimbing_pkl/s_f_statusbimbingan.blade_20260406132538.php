<h3>Daftar Mahasiswa PKL Yang Dibimbing</h3>
<div class="table-responsive">
    <table class="table table-bordered" id="dataTable1">
        <thead class="bg-primary text-white">
            <tr>
                <th width="1%" class="text-center">No.</th>
                <th width="10%" class="text-center">NIM</th>
                <th width="27%" class="text-center">Nama</th>
                <th width="10%" class="text-center">Angkatan</th>
                <th width="10%" class="text-center">Tempat PKL</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 0; @endphp
            @foreach($query as $row)
                <tr>
                    <td class="text-center">{{ ++$no }}</td>
                    <td class="text-center">{{ $row->NPM }}</td>
                    <td>{{ $row->Nama }}</td>
                    <td>{{ $row->TahunMasuk }}</td>
                    <td>{{ $row->NamaIndustri }}</td>
                </tr>
            @endforeach
            @if(count($query) === 0)
                <tr>
                    <td colspan="5" class="text-center">Maaf anda tidak memiliki mahasiswa yang di bimbing</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>