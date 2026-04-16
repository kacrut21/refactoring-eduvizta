@php
    $no = 0;
    $i = 0;
    $title = ($dosen->Title ?? '') ? $dosen->Title . ' ' : '';
    $gelar = ($dosen->Gelar ?? '') ? ', ' . $dosen->Gelar : '';
@endphp
<table border="1">
    <tr>
        <td colspan="{{ $jumlah_pertanyaan_all + 8 }}" style="text-align:center">
            <h3>Laporan Evaluasi Dosen Oleh Mahasiswa</h3>
        </td>
    </tr>
    <tr>
        <td colspan="{{ $jumlah_pertanyaan_all + 8 }}" style="text-align:center">
            <h3>Tahun Akademik {{ get_field($tahunID, 'tahun') }}</h3>
        </td>
    </tr>
    <tr>
        <td colspan="{{ $jumlah_pertanyaan_all + 8 }}" style="text-align:left">Nama : {{ $title . ($dosen->Nama ?? '') . $gelar }}</td>
    </tr>
    <tr>
        <td colspan="{{ $jumlah_pertanyaan_all + 8 }}" style="text-align:left">Mata Kuliah : {{ get_field($DetKurID, 'detailkurikulum', 'MKKode') }} - {{ get_field($DetKurID, 'detailkurikulum') }}</td>
    </tr>
    <tr style="border: none;"></tr>
    <tr style="border: none;"></tr>
    <tr style="border: none;"></tr>
    <tr>
        <th rowspan="2" class="center" width="2%">No.</th>
        <th rowspan="2" class="center" width="8%">NPM</th>
        <th rowspan="2" class="center" width="15%">Nama</th>
        <th rowspan="2" class="center" width="15%">Prodi</th>
        <th rowspan="2" class="center" width="15%">Kelas</th>
        @foreach ($NamaKategori as $keyNama => $Nama)
            <th style="font-family:Arial, Helvetica, sans-serif" colspan="{{ $jumlah_pertanyaan[$keyNama] ?? 0 }}" class="center">{{ $Nama }}</th>
        @endforeach
        <th rowspan="2" style="text-align:center;width: 8%;">Total</th>
        <th rowspan="2" style="text-align:center;width: 8%;">Nilai EDOM</th>
        <th rowspan="2" style="text-align:center;width: 8%;">Kriteria</th>
    </tr>
    <tr>
        @foreach ($kuisioner as $KategoriEdomID => $pertanyaan)
            @foreach ($pertanyaan as $PertanyaanID => $NamaPertanyaan)
                <th class="center">{{ $NamaPertanyaan }}</th>
            @endforeach
        @endforeach
    </tr>

    @if (count($data) > 0)
        @foreach ($data as $MhswID => $row)
            @php $no++; @endphp
            <tr>
                <td style="text-align:center;">{{ $no }}.</td>
                <td style="text-align:center;">{{ get_field($MhswID, 'mahasiswa', 'NPM') }}</td>
                <td>{{ get_field($MhswID, 'mahasiswa') }}</td>
                <td style="text-align:center;">{{ get_field(get_field($MhswID, 'mahasiswa', 'ProdiID'), 'programstudi') }}</td>
                <td style="text-align:center;">{{ get_field($kelas[$MhswID] ?? '', 'kelas') }}</td>

                @foreach ($TipeKuisioner[$MhswID] ?? [] as $KuisionerID => $TipeQuis)
                    @foreach ($TipeQuis as $PertanyaanID => $Tipe)
                        @if ($Tipe == 'Pilih')
                            @php $rate = $jawaban_kuisioner[$MhswID][$KuisionerID][$PertanyaanID] ?? 0; @endphp
                            <td style="text-align:center;">{{ $rate }}</td>
                        @else
                            @php $rate = $jawaban_kuisioner_essay[$MhswID][$KuisionerID][$PertanyaanID] ?? ''; @endphp
                            <td style="text-align:center;">{{ $rate }}</td>
                        @endif
                    @endforeach
                @endforeach

                <td style="text-align:center;">{{ $sumEdom[$MhswID] ?? 0 }}</td>
                <td style="text-align:center;">
                    @php
                        $nilaiEdom = number_format((($sumEdom[$MhswID] ?? 0) / ($sumTotal[$MhswID] ?: 1)) * 100, 1, '.', '.');
                        echo $nilaiEdom;
                        $i += $nilaiEdom;
                    @endphp
                </td>
                <td style="text-align:center;">{{ getKriteriaKuisioner($nilaiEdom) }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan='{{ $jumlah_pertanyaan_all + 5 }}' style="text-align:right">Jumlah</th>
            <th style="text-align:right">{{ array_sum($sumEdom) }}</th>
            <th colspan="2" style="background-color:#ddd"></th>
        </tr>
        <tr>
            <th style="text-align: center;" colspan="{{ $jumlah_pertanyaan_all + 6 }}"> RATA-RATA</th>
            <th style="text-align: center;">
                @php
                    $nilaiTotalEdom = number_format(($i / ($no ?: 1)), 1, '.', '.');
                    echo $nilaiTotalEdom;
                @endphp
            </th>
            <th style="text-align: center;">{{ getKriteriaKuisioner($nilaiTotalEdom) }}</th>
        </tr>
    @else
        <tr>
            <td colspan="{{ $jumlah_pertanyaan_all + 8 }}" class="center"><b>Maaf Data Tidak Ditemukan !</b></td>
        </tr>
    @endif
</table>
