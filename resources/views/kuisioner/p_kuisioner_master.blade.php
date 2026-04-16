<link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
{!! cetak_header() !!}
<h4 align="center">LAPORAN MASTER KUISIONER</h4>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th width="5%" style="text-align: center;">No.</th>
            <th width="35%">Pernyataan</th>
            <th width="30%">Statement</th>
            <th width="20%">Kategori</th>
            <th width="10%" style="text-align: center;">Tipe Quiz</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @forelse($query as $row)
            @php $row = (object) $row; @endphp
            <tr>
                <td align="center" style="text-align: center;">{{ ++$no }}.</td>
                <td>{{ $row->Pernyataan ?? '' }}</td>
                <td>{{ $row->Statement ?? '-' }}</td>
                <td>{{ $row->Kategori ?? '' }}</td>
                <td align="center" style="text-align: center;">{{ $row->TipeQuis ?? '' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" align="center" style="text-align: center;"><b>Maaf Data Tidak Ditemukan !</b></td>
            </tr>
        @endforelse
    </tbody>
</table>
