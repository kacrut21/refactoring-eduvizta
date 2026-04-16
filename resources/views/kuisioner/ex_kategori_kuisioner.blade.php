<h5><center>{{ strtoupper('Daftar Data Kategori Kuisioner') }}</center></h5>
{!! cetak_header_excel() !!}
<table border="1">
    <thead>
        <tr>
            <th width="5%">No.</th>
            <th width="50%">Nama</th>
            <th width="30%">Tipe</th>
            <th width="15%">Urut</th>
        </tr>
    </thead>
    <tbody>
        @php 
            $no = 0; 
            $service = app(App\Services\KuisionerService::class);
            $tipe_list = $service->getTipeKategori();
        @endphp
        @foreach($query as $row)
            @php $row = (object) $row; @endphp
            <tr>
                <td align="center">{{ ++$no }}.</td>
                <td>{{ $row->Nama ?? '-' }}</td>
                <td>{{ $tipe_list[$row->Tipe] ?? $row->Tipe ?? '-' }}</td>
                <td align="center">{{ $row->Urut ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
