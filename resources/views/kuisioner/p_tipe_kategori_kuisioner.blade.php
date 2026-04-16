<link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
{!! cetak_header() !!}
<h4 align="center">LAPORAN TIPE KATEGORI KUISIONER</h4>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th width="10%" style="text-align: center;">No.</th>
            <th width="30%">Kode</th>
            <th width="40%">Nama</th>
            <th width="20%" style="text-align: center;">Skala</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @forelse($query as $row)
            @php $row = (object) $row; @endphp
            <tr>
                <td align="center" style="text-align: center;">{{ ++$no }}.</td>
                <td>{{ $row->Kode ?? '-' }}</td>
                <td>{{ $row->Nama ?? '-' }}</td>
                <td align="center" style="text-align: center;">{{ $row->Skala ?? '0' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" align="center" style="text-align: center;"><b>Belum ada data</b></td>
            </tr>
        @endforelse
    </tbody>
</table>
