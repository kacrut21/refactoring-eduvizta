<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>NPM</th>
            <th>Nama</th>
            <th>Tempat Tanggal Lahir</th>
            <th>Alamat</th>
            <th>HP</th>
            <th>Tanggal Mulai Bimbingan</th>
            <th>Tanggal Selesai Bimbingan</th>
            <th>Ukuran Toga</th>
            <th>Judul Skripsi</th>
            <th>NIDN Pembimbing</th>
            <th>Nama Pembimbing</th>
            <th>IPK</th>
            <th>Tanggal Lulus</th>
        </tr>
    </thead>
    <tbody>
        @foreach($query as $index => $q)
            @php $ipk = view_ipk($q->ID); @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $q->NPM }}</td>
                <td>{{ $q->Nama }}</td>
                <td>{{ $q->TempatLahir }}, {{ tgl($q->TanggalLahir, '02') }}</td>
                <td>{{ $q->Alamat }}</td>
                <td>{{ $q->HP }}</td>
                <td>{{ tgl($q->BulanAwalBimbingan, '02') }}</td>
                <td>{{ tgl($q->BulanAkhirBimbingan, '02') }}</td>
                <td>{{ $q->UkuranToga }}</td>
                <td>{{ $q->JudulSkripsi }}</td>
                <td>{{ $q->NIDN_Pem }}</td>
                <td>{{ trim(($q->Title_Pem ?? '') . ' ' . ($q->Nama_Pem ?? '') . ' ' . ($q->Gelar_Pem ?? '')) }}</td>
                <td>{{ $ipk->IPK ?? '' }}</td>
                <td>{{ tgl($q->TanggalYudisium, '02') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>