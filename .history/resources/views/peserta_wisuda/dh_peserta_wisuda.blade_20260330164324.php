<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        .border, .border td, .border th { border: 1px solid black; font-size: 15px; padding: 10px; border-collapse: collapse; }
    </style>
</head>
<body>
    {!! cetak_header() !!}
    <div>
        <h5 style="text-align: center; font-size: 18px;">
            DAFTAR HADIR <br>
            PESERTA WISUDA {{ strtoupper($periode_wisuda->NamaPeriode ?? '') }}<br>
            {{ $identitas->NamaPT ?? '' }}
        </h5>
        <table class="border" style="width: 100%; border-collapse: collapse;">
            <tr>
                <th style="text-align: center; width: 5%;">No.</th>
                <th style="text-align: center; width:25%">NIM</th>
                <th style="text-align: center; width:50%">Nama</th>
                <th style="text-align: center; width: 20%;">Tanda Tangan</th>
            </tr>
            <tbody>
                @php $no = 0; @endphp
                @foreach($query as $row)
                    <tr>
                        <td style="text-align: center; width: 5%;">{{ ++$no }}</td>
                        <td style="width:25%">{{ $row->NPM }}</td>
                        <td style="width:50%">{{ $row->Nama }}</td>
                        <td style="width: 20%;">&nbsp;</td>
                    </tr>
                @endforeach
                @if(count($query) == 0)
                    <tr>
                        <th colspan="4" style="text-align:center">Belum ada data</th>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>