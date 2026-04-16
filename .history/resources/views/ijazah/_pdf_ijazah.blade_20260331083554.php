<style>
body { font-family: 'Times New Roman', Times, serif; font-size: 14px; }
.page-break { page-break-after: always; }
table { width: 100%; border-collapse: collapse; }
td { border: none; vertical-align: top; }
</style>
<div style="padding: 16px 24px;">
    <table>
        <tr>
            <td style="width:50%; text-align:left; font-size:20px;">
                <i>No Seri Ijazah : <span style="color:black"><b><u>{{ $NoIjazah }}</u></b></span></i>
            </td>
            <td style="width:50%; text-align:right;">
                @if(!empty($identitas?->Gambar))
                    <img src="{{ public_path('images/' . $identitas->Gambar) }}" width="105" height="95" alt="logo" />
                @endif
            </td>
        </tr>
    </table>

    <p style="font-size:30px; text-align:center; margin:0;"><b>{{ strtoupper($identitas->NamaPT ?? '') }}</b></p>
    <p style="font-size:22px; text-align:center; margin-top:6px;">
        @php $singkatanPT = explode(' ', (string) ($identitas->SingkatanPT ?? '')); @endphp
        {{ count($singkatanPT) >= 2 ? '( ' . $singkatanPT[0] . ' ) ' . $singkatanPT[1] : ($identitas->SingkatanPT ?? '') }}
    </p>

    <table style="font-size:18px; margin-top:18px; margin-left:40px;">
        <tr>
            <td style="width:28%;">Memberikan Ijazah kepada</td>
            <td style="width:2%;">:</td>
            <td><b>{{ $Nama }}</b></td>
        </tr>
        <tr>
            <td>Tempat dan Tanggal Lahir</td>
            <td>:</td>
            <td><b>{{ $TempatLahir }}, {{ tgl($TanggalLahir, '02') }}</b></td>
        </tr>
        <tr>
            <td>NPM</td>
            <td>:</td>
            <td><b>{{ $NPM }}</b></td>
        </tr>
        <tr>
            <td>Program Pendidikan</td>
            <td>:</td>
            <td><b>{{ get_field($JenjangID, 'jenjang', 'NamaPanjang2') }}</b></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>:</td>
            <td><b>{{ get_field($ProdiID, 'programstudi', 'Nama') }}</b></td>
        </tr>
        <tr>
            <td>Status</td>
            <td>:</td>
            <td><b>Terakreditasi BAN PT No. {{ get_field($ProdiID, 'programstudi', 'NoSKBAN') }} tanggal <i>{{ tgl(get_field($ProdiID, 'programstudi', 'TglSKBAN'), '02') }}</i></b></td>
        </tr>
    </table>

    <p style="font-size:18px; margin-top:24px; margin-left:40px; line-height:1.5;">
        Ijazah ini diserahkan setelah yang bersangkutan memenuhi segala persyaratan yang ditentukan, dan kepadanya
        dilimpahkan segala wewenang dan hak yang berhubungan dengan ijazah yang dimilikinya, serta berhak memakai gelar :
        <br><br>
        <b style="font-size:19px;">{{ get_field($ProdiID, 'programstudi', 'Gelar') }} ({{ get_field($ProdiID, 'programstudi', 'SingkatanGelar') }})</b>
    </p>

    @php
        $ketua = \Illuminate\Support\Facades\DB::table('karyawan')->where('Jabatan1', 1)->first();
        $wk = \Illuminate\Support\Facades\DB::table('karyawan')->where('Jabatan1', 2)->first();
        $wilayah = !empty($identitas?->KotaPT) ? get_wilayah($identitas->KotaPT) : null;
        $kota = $wilayah->Kota ?? '';
    @endphp
    <table style="font-size:18px; margin-top:18px; margin-left:40px; text-align:center;">
        <tr>
            <td colspan="3" style="text-align:left;">
                Diberikan di {{ $kota ? substr($kota, 4) : '' }} pada tanggal : <b style="font-size:19px;">{{ tgl($TanggalLulus, '02') }}</b>
            </td>
        </tr>
        <tr>
            <td style="width:32%;"></td>
            <td style="width:18%;"></td>
            <td style="width:40%;"><b>{{ tgl($TanggalCetak, '02') }}</b></td>
        </tr>
        <tr>
            <td>Wakil Ketua I,</td>
            <td rowspan="2"><div style="border:0.5px solid black; height:173px; width:130px; margin:0 auto;"></div></td>
            <td>Ketua,</td>
        </tr>
        <tr>
            <td style="padding-top:110px; font-weight:bold; font-size:14px;">{{ trim(($wk->Title ?? '') . ' ' . ($wk->Nama ?? '') . ',' . ($wk->Gelar ?? '')) }}</td>
            <td style="padding-top:110px; font-weight:bold; font-size:14px;">{{ trim(($ketua->Title ?? '') . ' ' . ($ketua->Nama ?? '') . ',' . ($ketua->Gelar ?? '')) }}</td>
        </tr>
    </table>
</div>
<div class="page-break"></div>