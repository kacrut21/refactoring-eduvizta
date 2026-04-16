@php
    $identitas = DB::table('identitas')->first();
    $tahunSemester = get_id($tahunID, 'tahun');
    $no = 0;
    $i = 0;
@endphp
<h4 align="center">
    EDOM PRODI {{ $identitas->SingkatanPT ?? '' }} <br>
    {{ strtoupper(get_wilayah($identitas->KotaPT ?? '')->Kota ?? '') }}
</h4>
<br>
<table>
    <tbody>
        <tr>
            <td colspan="2" style='border:none;'><strong>Programstudi</strong></td>
            <td style='border:none;'><strong> : </strong>{{ get_field($prodiID, 'programstudi') }}</td>
        </tr>
        <tr>
            <td colspan="2" style='border:none;'><strong>Tahun Semester</strong></td>
            <td style='border:none;'><strong> : </strong>{{ $tahunSemester->Nama ?? '' }}</td>
        </tr>
    </tbody>
</table>
<br>
<table border="1">
    <thead>
        <tr bgcolor="yellow">
            <th style="text-align:center;vertical-align:middle;width:3%" rowspan="2">No.</th>
            <th style="text-align:center;vertical-align:middle;width:8%" rowspan="2">Kode</th>
            <th style="text-align:center;vertical-align:middle;width:15%" rowspan="2">Nama Mata Kuliah</th>
            <th style="text-align:center;vertical-align:middle;width:15%" rowspan="2">Kelas</th>
            <th style="text-align:center;width:73%" colspan="{{ intval($JmlNamaKategori + 3) }}">NILAI</th>
        </tr>
        <tr bgcolor="yellow">
            @foreach ($NamaKategori as $keyNama => $Nama)
                <th style="width:5%;text-align:center">{{ $Nama }}</th>
            @endforeach
            <th style="text-align:center;width: 5%;">TOTAL</th>
            <th style="text-align:center;width: 5%;">NILAI EDOM</th>
            <th style="text-align:center;width: 5%;">KRITERIA</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data) > 0)
            @foreach ($data as $key => $row)
                @php $no++; @endphp
                <tr>
                    <td style="text-align:center;">{{ $no }}.</td>
                    <td style="text-align:center;">{{ get_field($key, 'jadwal', 'MKKode') }}</td>
                    <td>{{ get_field(get_field($key, 'jadwal', 'DetailKurikulumID'), 'detailkurikulum') }}</td>
                    <td>{{ get_field(get_field($key, 'jadwal', 'KelasID'), 'kelas') }}</td>
                    @foreach ($row as $key2 => $row2)
                        <td style="text-align:center;">{{ $row2 }}</td>
                    @endforeach
                    <td style="text-align:center;">{{ $sumEdom[$key] ?? 0 }}</td>
                    <td style="text-align:center;">
                        @php
                            $nilaiEdom = number_format((($sumEdom[$key] ?? 0) / ($sumTotal[$key] ?: 1)) * 100, 1);
                            echo $nilaiEdom;
                            $i += $nilaiEdom;
                        @endphp
                    </td>
                    <td style="text-align:center;">{{ getKriteriaKuisioner($nilaiEdom) }}</td>
                </tr>
            @endforeach
            <tr bgcolor="green">
                <th style="text-align: center;" colspan="{{ intval($JmlNamaKategori + 4) }}"> RATA-RATA</th>
                <th style="text-align: center;">
                    @php
                        $nilaiTotalEdom = number_format((array_sum($sumEdom) / (array_sum($sumTotal) ?: 1)) * 100, 1, '.', '.');
                        echo $nilaiTotalEdom;
                    @endphp
                </th>
                <th style="text-align: center;">{{ getKriteriaKuisioner($nilaiTotalEdom) }}</th>
            </tr>
        @else
            <tr>
                <td colspan="{{ intval($JmlNamaKategori + 7) }}" class="center"><b>Maaf Data Tidak Ditemukan !</b></td>
            </tr>
        @endif
    </tbody>
</table>
<br><br>
<div style="margin-left: 500px;">
    <table>
        <thead>
            <tr style="border: 1px solid black;">
                <td colspan="{{ intval($JmlNamaKategori + 4) }}" style="border:none"></td>
                <td colspan="2" style="background:yellow">Ket.</td>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="{{ intval($JmlNamaKategori + 4) }}" style="border:none"></td><td colspan="2" style="border: 1px solid #000"> 90 - 100 = SANGAT BAIK </td></tr>
            <tr><td colspan="{{ intval($JmlNamaKategori + 4) }}" style="border:none"></td><td colspan="2" style="border: 1px solid #000"> 80 - 89,9 = BAIK </td></tr>
            <tr><td colspan="{{ intval($JmlNamaKategori + 4) }}" style="border:none"></td><td colspan="2" style="border: 1px solid #000"> 70 - 79,9 = CUKUP </td></tr>
            <tr><td colspan="{{ intval($JmlNamaKategori + 4) }}" style="border:none"></td><td colspan="2" style="border: 1px solid #000"> 60 - 69,9 = KURANG </td></tr>
            <tr><td colspan="{{ intval($JmlNamaKategori + 4) }}" style="border:none"></td><td colspan="2" style="border: 1px solid #000"> &lt; 59,9 = SANGAT KURANG </td></tr>
        </tbody>
    </table>
</div>
