@php
    $logoBasePath = defined('CLIENT_PATH') ? constant('CLIENT_PATH') : public_path();
    $logoPath = !empty($identitas?->Gambar) ? $logoBasePath . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $identitas->Gambar : null;
    $singkatanPT = preg_split('/\s+/', trim((string) ($identitas->SingkatanPT ?? '')));
    $wilayah = !empty($identitas?->KotaPT) ? get_wilayah($identitas->KotaPT) : null;
    $kota = !empty($wilayah?->Kota) ? substr($wilayah->Kota, 4) : '';
    $ketuaNama = trim((($ketua->Title ?? '') ? $ketua->Title . ' ' : '') . ($ketua->Nama ?? '') . (($ketua->Gelar ?? '') ? ',' . $ketua->Gelar : ''));
    $wakilKetuaNama = trim((($wakilKetua->Title ?? '') ? $wakilKetua->Title . ' ' : '') . ($wakilKetua->Nama ?? '') . (($wakilKetua->Gelar ?? '') ? ',' . $wakilKetua->Gelar : ''));
@endphp

<style>
body {
    font-family: Times, 'Times New Roman', serif;
    font-size: 14px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

td {
    border: none;
    vertical-align: top;
}

.page-break {
    page-break-after: always;
}
</style>

<div style="padding: 10mm 8mm 5mm 8mm;">
    <table style="font-size: 15px;">
        <tr>
            <td style="width: 50%; text-align: left; font-size: 20px;">
                <i>No Seri Ijazah : <span style="color: black;"><b><u>{{ $NoIjazah }}</u></b></span></i>
            </td>
            <td style="width: 47%; vertical-align: top; text-align: left;">
                @if ($logoPath && file_exists($logoPath))
                    <div style="margin-left: -60px; margin-top: -20px;">
                        <img src="{{ $logoPath }}" width="105" height="95" alt="logo institusi">
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <b>
        <p style="width: 100%; font-size: 30px; text-align: center; margin-top: -20px; margin-bottom: 0;">
            {{ strtoupper($identitas->NamaPT ?? '') }}<br>
            @if (count($singkatanPT) >= 2)
                ( {{ $singkatanPT[0] }} ) {{ $singkatanPT[1] }}
            @else
                {{ $identitas->SingkatanPT ?? '' }}
            @endif
        </p>
    </b>

    <table style="font-size: 18px; margin-left: 70px; margin-top: -10px;">
        <tr>
            <td style="width: 25%; text-align: left;">Memberikan Ijazah kepada</td>
            <td style="width: 1%; text-align: left;">:</td>
            <td style="width: 70%; text-align: left;"><b>{{ $Nama }}</b></td>
        </tr>
        <tr>
            <td style="text-align: left;">Tempat dan Tanggal Lahir</td>
            <td style="text-align: left;">:</td>
            <td style="text-align: left;"><b>{{ $TempatLahir }}, {{ tgl($TanggalLahir, '02') }}</b></td>
        </tr>
        <tr>
            <td style="text-align: left;">NPM</td>
            <td style="text-align: left;">:</td>
            <td style="text-align: left;"><b>{{ $NPM }}</b></td>
        </tr>
        <tr>
            <td style="text-align: left;">Program Pendidikan</td>
            <td style="text-align: left;">:</td>
            <td style="text-align: left;"><b>{{ get_field($JenjangID, 'jenjang', 'NamaPanjang2') }}</b></td>
        </tr>
        <tr>
            <td style="text-align: left;">Program Studi</td>
            <td style="text-align: left;">:</td>
            <td style="text-align: left;"><b>{{ get_field($ProdiID, 'programstudi', 'Nama') }}</b></td>
        </tr>
        <tr>
            <td style="text-align: left;">Status</td>
            <td style="text-align: left;">:</td>
            <td style="text-align: left; font-size: 15px;">
                <b>Terakreditasi BAN PT No. {{ get_field($ProdiID, 'programstudi', 'NoSKBAN') }} tanggal <i>{{ tgl(get_field($ProdiID, 'programstudi', 'TglSKBAN'), '02') }}</i></b>
            </td>
        </tr>
    </table>

    <p style="width: 100%; font-size: 18px; text-align: left; margin-top: -2px; margin-left: 70px; line-height: 1.4;">
        Ijazah ini diserahkan setelah yang bersangkutan memenuhi segala persyaratan yang ditentukan, dan kepadanya <br>
        dilimpahkan segala wewenang dan hak yang berhubungan dengan ijazah yang dimilikinya, serta berhak memakai gelar :<br><br>
        <b style="font-size: 19px;">{{ get_field($ProdiID, 'programstudi', 'Gelar') }} ({{ get_field($ProdiID, 'programstudi', 'SingkatanGelar') }})</b>
    </p>

    <table style="font-size: 18px; text-align: center; margin-left: 70px;">
        <tr>
            <td colspan="3" style="text-align: left;">
                Diberikan di {{ $kota }} pada tanggal : <b style="font-size: 19px;">{{ tgl($TanggalLulus, '02') }}</b>
            </td>
        </tr>
        <tr>
            <td style="width: 32%;">&nbsp;</td>
            <td>&nbsp;</td>
            <td style="width: 40%; text-align: center;"><b>{{ tgl($TanggalCetak, '02') }}</b></td>
        </tr>
        <tr>
            <td style="width: 32%;">Wakil Ketua I,</td>
            <td rowspan="2" style="width: 10%; vertical-align: top; text-align: left;">
                <div style="border: 0.5px solid black; height: 173px; width: 130px; margin-top: -25px;">&nbsp;</div>
            </td>
            <td style="width: 40%; text-align: center;">Ketua,</td>
        </tr>
        <tr>
            <td style="width: 32%; padding-top: 110px; font-weight: bold; font-size: 14px;">{{ $wakilKetuaNama }}</td>
            <td style="width: 40%; padding-top: 110px; font-weight: bold; font-size: 14px;">{{ $ketuaNama }}</td>
        </tr>
    </table>
</div>

@if (!empty($showPageBreak))
    <div class="page-break"></div>
@endif
