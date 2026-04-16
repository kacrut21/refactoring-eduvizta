<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Serif, Times, serif; font-size: 11px; }
        .page-break { page-break-after: always; }
        .card { margin-bottom: 18px; }
        .title { text-align: right; font-weight: bold; font-size: 12px; }
        .row { width: 100%; }
        .photo { width: 85px; height: 110px; border: 1px solid #000; text-align: center; vertical-align: middle; }
        .meta { width: calc(100% - 95px); }
        table.meta-table { width: 100%; border-collapse: collapse; }
        table.meta-table td { padding: 2px 0; vertical-align: top; }
        .entry { margin-top: 12px; }
    </style>
</head>
<body>
    <div class="title">WISUDAWAN</div>
    <div class="title">{{ strtoupper($fakultas) }}</div>
    <div class="title">{{ strtoupper($programstudi) }}</div>

    @foreach($query as $index => $data_user)
        <div class="entry">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="photo">
                        @php
                            $fotoPath = !empty($data_user->Foto) ? CLIENT_PATH . DIRECTORY_SEPARATOR . 'mahasiswa' . DIRECTORY_SEPARATOR . $data_user->NPM . DIRECTORY_SEPARATOR . 'foto' . DIRECTORY_SEPARATOR . $data_user->Foto : null;
                        @endphp
                        @if($fotoPath && file_exists($fotoPath))
                            <img src="{{ $fotoPath }}" style="width: 85px; height: 110px; object-fit: cover;">
                        @endif
                    </td>
                    <td style="width: 10px;"></td>
                    <td class="meta">
                        <table class="meta-table">
                            <tr><td style="width: 120px;">Nomor</td><td style="width: 15px;">:</td><td><strong>{{ $loop->iteration }}</strong></td></tr>
                            <tr><td>Nama</td><td>:</td><td><strong>{{ strtoupper($data_user->Nama) }}</strong></td></tr>
                            <tr><td>NIM</td><td>:</td><td>{{ ucwords(strtolower($data_user->NPM)) }}</td></tr>
                            <tr><td>Tempat / Tanggal Lahir</td><td>:</td><td>{{ ucwords(strtolower(($data_user->TempatLahir ?? '') . ', ' . tgl($data_user->TanggalLahir ?? '', 2))) }}</td></tr>
                            <tr><td>Alamat / Telp.</td><td>:</td><td>{{ trim(preg_replace('/\s+/', ' ', ucwords(strtolower(($data_user->Alamat ?? '') . ' ' . ($data_user->Telepon ?? ''))))) }}</td></tr>
                            <tr><td>Judul Skripsi</td><td>:</td><td>{{ $data_user->JudulSkripsi }}</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        @if($loop->iteration % 3 === 0 && !$loop->last)
            <div class="page-break"></div>
            <div class="title">WISUDAWAN</div>
            <div class="title">{{ strtoupper($fakultas) }}</div>
            <div class="title">{{ strtoupper($programstudi) }}</div>
        @endif
    @endforeach
</body>
</html>