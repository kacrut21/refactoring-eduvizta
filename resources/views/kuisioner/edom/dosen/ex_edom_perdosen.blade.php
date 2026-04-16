@php
    $identitas = DB::table('identitas')->first();
    $i = 0;
    $no = 0;
@endphp
<h4 align="center">
    EDOM DOSEN {{ $identitas->SingkatanPT ?? '' }} <br>
    {{ strtoupper(get_wilayah($identitas->KotaPT ?? '')->Kota ?? '') }}
</h4>
<br>
<table>
    <tbody>
        <tr>
            <td style='border:none;'><strong>Nama Dosen</strong></td>
            <td style='border:none;'><strong> : </strong></td>
            <td style='border:none;'>{{ ($dosen->Title ?? '') . ' ' . ($dosen->Nama ?? '') . ' ' . ($dosen->Gelar ?? '') }}</td>
        </tr>
        <tr>
            <td style='border:none;'><strong>Tahun Semester</strong></td>
            <td style='border:none;'><strong> : </strong></td>
            <td style='border:none;'>{{ $tahunSemester->Nama ?? '' }}</td>
        </tr>
        @if ($prodi ?? false)
            <tr>
                <td style='border:none;'><strong>Programstudi</strong></td>
                <td style='border:none;'><strong> : </strong></td>
                <td style='border:none;'>{{ $prodi }}</td>
            </tr>
        @endif
    </tbody>
</table>
<br>
<table border="1">
    <thead>
        <tr bgcolor="yellow">
            <th style="text-align:center;width: 3%;" rowspan="2">NO.</th>
            <th style="text-align:center;width:72%" colspan="{{ intval($JmlKategoriKuisionerNama + 3) }}">NILAI</th>
        </tr>
        <tr bgcolor="yellow">
            @foreach ($KategoriKuisionerNama as $key_kat => $value)
                <th style="text-align:center;width:10%">{{ $value }}</th>
            @endforeach
            <th style="text-align:center;width: 5%;">TOTAL</th>
            <th style="text-align:center;width: 5%;">NILAI EDOM</th>
            <th style="text-align:center;width: 8%;">KRITERIA</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($query as $key => $row)
            @php $no++; @endphp
            <tr>
                <td style="text-align:center;width: 3%;">{{ $no }}.</td>
                @foreach ($row as $key2 => $row2)
                    <td style="text-align:center;width:10%">{{ $row2 }}</td>
                @endforeach
                <td style="text-align:center;background-color: yellow;width: 5%;">{{ $totalisi[$key] ?? 0 }}</td>
                <td style="text-align:center;background-color: red;width: 5%;">
                    @php
                        $nilaiEdom = number_format((($totalisi[$key] ?? 0) / ($total[$key] ?: 1)) * 100, 1, '.', '.');
                        echo $nilaiEdom;
                        $i += $nilaiEdom;
                    @endphp
                </td>
                <td style="text-align:center;">{{ getKriteriaKuisioner($nilaiEdom) }}</td>
            </tr>
        @endforeach
        <tr style="background-color:green;color:white">
            <td style="text-align: center;" colspan="{{ intval($JmlKategoriKuisionerNama + 1) }}"> RATA-RATA</td>
            <td style="text-align: center;">
                @php
                    $nilaiTotalEdom = number_format(($i / ($no ?: 1)), 1, '.', '.');
                    echo $nilaiTotalEdom;
                @endphp
            </td>
            <td style="text-align: center;">{{ getKriteriaKuisioner($nilaiTotalEdom) }}</td>
        </tr>
    </tbody>
</table>
<br>
<br>
<div style="margin-left: 500px;">
    <table class="table table-bordered" align="right" style="width: 100%;">
        <thead>
            <tr>
                <td style="border:none" colspan="{{ intval($JmlKategoriKuisionerNama + 4) }}"></td>
                <td colspan="2" style="background-color:yellow;border: 1px solid black;">Ket.</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="{{ intval($JmlKategoriKuisionerNama + 4) }}"></td>
                <td colspan="2"> 90 - 100 = SANGAT BAIK </td>
            </tr>
            <tr>
                <td colspan="{{ intval($JmlKategoriKuisionerNama + 4) }}"></td>
                <td colspan="2"> 80 - 89,9 = BAIK </td>
            </tr>
            <tr>
                <td colspan="{{ intval($JmlKategoriKuisionerNama + 4) }}"></td>
                <td colspan="2"> 70 - 79,9 = CUKUP </td>
            </tr>
            <tr>
                <td colspan="{{ intval($JmlKategoriKuisionerNama + 4) }}"></td>
                <td colspan="2"> 60 - 69,9 = KURANG </td>
            </tr>
            <tr>
                <td colspan="{{ intval($JmlKategoriKuisionerNama + 4) }}"></td>
                <td colspan="2"> &lt; 59,9 = SANGAT KURANG </td>
            </tr>
        </tbody>
    </table>
</div>
