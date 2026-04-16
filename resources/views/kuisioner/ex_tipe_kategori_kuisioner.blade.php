<h5><center>{{ strtoupper('Daftar Data Tipe Kategori Kuisioner') }}</center></h5>
{!! cetak_header_excel() !!}
<table border="1">
    <thead>
        <tr>
            <th width="10%">No.</th>
            <th width="30%">Kode</th>
            <th width="40%">Nama</th>
            <th width="20%">Skala</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @foreach($query as $row)
            @php $row = (object) $row; @endphp
            <tr>
                <td align="center">{{ ++$no }}.</td>
                <td>{{ $row->Kode ?? '-' }}</td>
                <td>{{ $row->Nama ?? '-' }}</td>
                <td align="center">{{ $row->Skala ?? '0' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
