@php
    $identitas = DB::table('identitas')->first();
    $newVal = 0;
    $newNilai = 0;
    $newNilai2 = 0;
    $jumlah = 0;
    $no = 0;
    $no2 = 1;
@endphp
<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />
<page backtop="40mm" backright="5mm" backleft="5mm">
    <page_header>
        {!! cetak_header() !!}
        <hr style="border:1px solid #000;margin-top:-20px;">
    </page_header>
    <h3 align="center">Hasil Kuisioner</h3>
    <br>
    <table class="table table-bordered table-hover">
        <tbody>
            <tr>
                <td style='border:none;'><strong>Nama Dosen</strong></td>
                <td style='border:none;'><strong> : </strong></td>
                <td style='border:none;'>{{ $dosen->NIDN ?? '' }} - {{ ($dosen->Title ?? '') . ' ' . ($dosen->Nama ?? '') . ' ' . ($dosen->Gelar ?? '') }}</td>
            </tr>
            <tr>
                <td style='border:none;'><strong>Tahun Semester</strong></td>
                <td style='border:none;'><strong> : </strong></td>
                <td style='border:none;'>{{ $tahunSemester->Nama ?? '' }}</td>
            </tr>
            <tr>
                <td style='border:none;'><strong>Mata Kuliah</strong></td>
                <td style='border:none;'><strong> : </strong></td>
                <td style='border:none;'>{{ ($mk->MKKode ?? '') . ' - ' . ($mk->Nama ?? '') }}</td>
            </tr>
            <tr>
                <td style='border:none;'><strong>Jumlah Mahasiswa</strong></td>
                <td style='border:none;'><strong> : </strong></td>
                <td style='border:none;'>{{ $mahasiswa ?? 0 }} Peserta</td>
            </tr>
            <tr>
                <td style='border:none;width:18%'><strong>Jumlah Mahasiswa Mengisi Edom</strong></td>
                <td style='border:none;'><strong> : </strong></td>
                <td style='border:none;'>{{ count($mahasiswaIsi ?? []) }} Peserta</td>
            </tr>
        </tbody>
    </table>
    <br>
    <table>
        <thead>
            <tr>
                <th style="background-color:#dedede;height:20px;width:5%;text-align:center;">No.</th>
                <th style="background-color:#dedede;width:59%;text-align:center;">Kuisioner</th>
                <th style="background-color:#dedede;width:7%;text-align:center;">Jumlah</th>
                <th style="background-color:#dedede;width:11%;text-align:center;vertical-align:middle">Nilai<br><small>(Skala 100)</small></th>
                <th style="background-color:#dedede;width:9%;text-align:center;vertical-align:middle">Nilai<br><small>(Skala {{ $skala ?? 5 }})</small></th>
                <th style="background-color:#dedede;width:11%;text-align:center;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kuisioner as $key => $row)
                @php $no++; @endphp
                <tr style="background-color:#eee">
                    <td colspan="6" style="font-size:18px">{{ $no }}. {{ get_field($key, 'kategori_kuisioner') }}</td>
                </tr>
                @foreach ($row as $keys => $val)
                    @php $kuisioner_row = get_id($keys, 'm_kuisioner'); @endphp
                    <tr>
                        <td style="width:5%;text-align:center;">{{ $no2++ }}</td>
                        <td style="width:59%;vertical-align:middle;">{!! $kuisioner_row->Pernyataan ?? '' !!}<br><em><b>{{ $kuisioner_row->Statement ?? '' }}</b></em></td>
                        <td style="width:7%;text-align:center;">{{ $val['nilai'] ?? 0 }}</td>
                        @php
                            $nilai = number_format((($val['nilai'] ?? 0) / ($val['total'] ?: 1)) * 100, 2);
                            $nilai2 = number_format(($val['nilai'] ?? 0) / (count($mahasiswaIsi ?: [1])), 2);
                            $newVal += $val['nilai'] ?? 0;
                            $newNilai += $nilai;
                            $newNilai2 += $nilai2;
                            $jumlah++;
                        @endphp
                        <td style="width:10%;text-align:center;">{{ $nilai }}</td>
                        <td style="width:8%;text-align:center;">{{ $nilai2 }}</td>
                        <td style="width:10%;text-align:center;">{{ getKriteriaKuisioner($nilai) }}</td>
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <th style="text-align:center" colspan="2">Jumlah</th>
                <th style="text-align:center">{{ $newVal }}</th>
                @php
                    $jumlahnilai = number_format($newNilai / ($jumlah ?: 1), 2);
                    $jumlahnilai2 = number_format($newNilai2 / ($jumlah ?: 1), 2);
                @endphp
                <th style="text-align:center">{{ $jumlahnilai }}</th>
                <th style="text-align:center">{{ $jumlahnilai2 }}</th>
                <th style="text-align:center">{{ getKriteriaKuisioner($jumlahnilai) }}</th>
            </tr>
        </tbody>
    </table>
    <br>
    <div style="margin-left: 0px;">
        <table class="table table-bordered" align="left" style="width: 100%;border:none">
            <thead>
                <tr><th style="border:none;padding-top:0px;padding-bottom:0px">Ket.</th></tr>
            </thead>
            <tbody>
                <tr><td style="border:none;padding-top:0px;padding-bottom:0px"> 90 - 100 = SANGAT BAIK </td></tr>
                <tr><td style="border:none;padding-top:0px;padding-bottom:0px"> 80 - 89,9 = BAIK </td></tr>
                <tr><td style="border:none;padding-top:0px;padding-bottom:0px"> 70 - 79,9 = CUKUP </td></tr>
                <tr><td style="border:none;padding-top:0px;padding-bottom:0px"> 60 - 69,9 = KURANG </td></tr>
                <tr><td style="border:none;padding-top:0px;padding-bottom:0px"> &lt; 59,9 = SANGAT KURANG </td></tr>
            </tbody>
        </table>
    </div>
    <br><br><br><br>
    <table>
        <tr>
            <td style="width:55%;border:none;text-align:center"></td>
            <td style="width:45%;border:none;text-align:center">
                @php
                    $kotaPT = get_field(1, 'identitas', 'KotaPT');
                    $namaKota = substr(get_wilayah($kotaPT, 'Kota')->Kota ?? '', 5);
                @endphp
                {{ $namaKota }}, {{ tgl(date('Y-m-d'), '02') }}
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td style="width:55%;border:none;text-align:center">
                {{ $ttd_1 }}
                <br><br><br><br><br><br>
                @php
                    $ketua = DB::table('karyawan')->where('Jabatan1', 1)->first();
                    $titleKetua = ($ketua->Title ?? '') ? $ketua->Title . '. ' : '';
                    $gelarKetua = ($ketua->Gelar ?? '') ? ', ' . $ketua->Gelar : '';
                @endphp
                ({{ $titleKetua . ($ketua->Nama ?? '') . $gelarKetua }})
            </td>
            <td style="width:45%;border:none;text-align:center">
                {{ $ttd_2 }}
                <br><br><br><br><br><br>
                @php
                    $spmi = DB::table('karyawan')->where('Jabatan1', 29)->first();
                    $titleSPMI = ($spmi->Title ?? '') ? $spmi->Title . '. ' : '';
                    $gelarSPMI = ($spmi->Gelar ?? '') ? ', ' . $spmi->Gelar : '';
                @endphp
                ({{ $titleSPMI . ($spmi->Nama ?? '') . $gelarSPMI }})
            </td>
        </tr>
    </table>
</page>
