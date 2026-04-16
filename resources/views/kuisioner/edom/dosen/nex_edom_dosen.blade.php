@php
    $no = 0;
    $sumr = [];
    $jumr = [];
    $title = ($dosen->Title ?? '') ? $dosen->Title . ' ' : '';
    $gelar = ($dosen->Gelar ?? '') ? ', ' . $dosen->Gelar : '';
@endphp
<table>
    <tr>
        <td colspan="30" style="text-align:center"><h3>Laporan Evaluasi Dosen Oleh Mahasiswa</h3></td>
    </tr>
    <tr>
        <td colspan="30" style="text-align:center"><h3>Tahun Akademik {{ $Tahun->Nama ?? '' }}</h3></td>
    </tr>
    <tr>
        <td></td>
    </tr>
    <tr>
        <td colspan="30" style="text-align:left">Nama : {{ $title . ($dosen->Nama ?? '') . $gelar }}</td>
    </tr>
    <tr>
        <td colspan="30" style="text-align:left">Mata Kuliah : {{ $jadwal->MKKode ?? '' }} - {{ get_field($jadwal->DetailKurikulumID ?? '', 'detailkurikulum') }}</td>
    </tr>
</table>
<table border="1">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">No Resp</th>
            @foreach ($KategoriKuisionerNama as $keyKK => $valKK)
                <th rowspan="{{ ($keyKK == '6') ? '2' : '' }}" colspan="{{ ($keyKK != '6') ? count($kuisioner[$keyKK] ?? []) : '' }}">{{ $valKK }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach ($KategoriKuisionerNama as $keyKK2 => $valKK2)
                @if ($keyKK2 != '6')
                    @foreach ($kuisioner[$keyKK2] ?? [] as $PertanyaanID => $ur)
                        <th>&nbsp;{{ get_field($PertanyaanID, 'm_kuisioner', 'Pernyataan') }}&nbsp;</th>
                    @endforeach
                @endif
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($mhsw as $keyM => $valM)
            @php $no++; @endphp
            <tr>
                <td>{{ $no }}</td>
                <td>{{ get_field($keyM, 'mahasiswa', 'NPM') }}</td>
                @foreach ($kuisioner as $kev => $val)
                    @foreach ($val as $valk => $ku)
                        @php
                            $nilai = $valM[$valk] ?? 0;
                            $sumr[$valk] = ($sumr[$valk] ?? 0) + (is_numeric($nilai) ? $nilai : 0);
                            $jumr[$valk] = ($jumr[$valk] ?? 0) + 1;
                        @endphp
                        <td>{{ $nilai }}</td>
                    @endforeach
                @endforeach
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="2">Rata - Rata</th>
            @foreach ($kuisioner as $kev => $val)
                @if ($kev != '6')
                    @foreach ($val as $valk => $ku)
                        <th>{{ number_format(($sumr[$valk] ?? 0) / ($jumr[$valk] ?: 1), 1) }}</th>
                    @endforeach
                @endif
            @endforeach
        </tr>
    </tfoot>
</table>
