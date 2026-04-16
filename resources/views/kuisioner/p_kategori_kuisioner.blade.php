<link rel="stylesheet" type="text/css" href="{{ public_path('assets/theme/css/pdf.css') }}" />
{!! cetak_header() !!}
<h4 align="center">LAPORAN KATEGORI KUISIONER</h4>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th width="5%" style="text-align: center;">No.</th>
            <th width="65%">Nama</th>
            <th width="30%">Tipe</th>
        </tr>
    </thead>
    <tbody>
        @php 
            $no = 0; 
            $service = app(App\Services\KuisionerService::class);
            $tipe_list = $service->getTipeKategori();
        @endphp
        @forelse($query as $row)
            @php $row = (object) $row; @endphp
            <tr>
                <td align="center" style="text-align: center;">{{ ++$no }}.</td>
                <td>{{ $row->Nama ?? '-' }}</td>
                <td>{{ $tipe_list[$row->Tipe] ?? $row->Tipe ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" align="center" style="text-align: center;"><b>Belum ada data</b></td>
            </tr>
        @endforelse
    </tbody>
</table>
