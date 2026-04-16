<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        table, td, th { border: none; }
        .form_body td { padding: 6px 10px; vertical-align: top; }
        .footer { margin-top: 30px; }
    </style>
</head>
<body>
    {!! cetak_header('85%') !!}

    <h3 style="text-align:center;">FORMULIR PENDAFTARAN WISUDA</h3>

    <table cellpadding="2" cellspacing="0" style="width: 100%;" class="form_body">
        <tr>
            <td style="padding-left: 0;" colspan="6"><h4>Data Akademik</h4></td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">NIM</td>
            <td style="width: 2%;">:</td>
            <td style="width: 25%;">{{ $mhs->NPM ?? '' }}</td>
            <td style="padding-left: 20px;">AGAMA</td>
            <td style="width: 2%;">:</td>
            <td style="width: 20%;">{{ get_field($mhs->AgamaID ?? '', 'agama') }}</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">NAMA</td>
            <td style="width: 2%;">:</td>
            <td style="width: 25%;">{{ $mhs->Nama ?? '' }}</td>
            @php $prodi = isset($mhs->ProdiID) ? get_id($mhs->ProdiID, 'programstudi') : null; @endphp
            <td style="padding-left: 20px;">JURUSAN</td>
            <td style="width: 2%;">:</td>
            <td style="width: 20%;">{{ $prodi ? get_field($prodi->JenjangID, 'jenjang') . ' - ' . $prodi->Nama : '' }}</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">TEMPAT LAHIR</td>
            <td style="width: 2%;">:</td>
            <td style="width: 25%;">{{ $mhs->TempatLahir ?? '' }}</td>
            <td style="padding-left: 20px;">ANGKATAN</td>
            <td style="width: 2%;">:</td>
            <td style="width: 20%;">{{ $mhs->TahunMasuk ?? '' }}</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">TANGGAL LAHIR</td>
            <td style="width: 2%;">:</td>
            <td style="width: 25%;">{{ tgl($mhs->TanggalLahir ?? '') }}</td>
            <td style="padding-left: 20px;">PENDIDIKAN(EDUCATION)</td>
            <td style="width: 2%;">:</td>
            <td style="width: 20%;">{{ get_field($mhs->JenisSekolahID ?? '', 'jenissekolah') }}</td>
        </tr>
    </table>

    <table cellpadding="2" cellspacing="0" style="width: 100%;" class="form_body">
        <tr>
            <td style="padding-left: 0;" colspan="3"><h4>PENGALAMAN &amp; KEAHLIAN</h4></td>
        </tr>
        <tr><td style="width: 65%;">PENGALAMAN ORGANISASI (ORGANIZATION EXPERIENCE)</td><td style="width: 2%;"></td><td style="width: 25%;"></td></tr>
        <tr><td colspan="3" style="border-bottom: 1px dotted black;">&nbsp;&nbsp;{{ $wisuda->PengalamanOrganisasi ?? '' }}</td></tr>
        <tr><td style="width: 65%;">KEAHLIAN (SKILLS)</td><td style="width: 2%;"></td><td style="width: 25%;"></td></tr>
        <tr><td colspan="3" style="border-bottom: 1px dotted black;">&nbsp;&nbsp;{{ $wisuda->Keahlian ?? '' }}</td></tr>
        <tr><td style="width: 65%;">PENGALAMAN BEKERJA (WORKING EXPERIENCE)</td><td style="width: 2%;"></td><td style="width: 25%;"></td></tr>
        <tr><td colspan="3" style="border-bottom: 1px dotted black;">&nbsp;&nbsp;{{ $wisuda->PengalamanBekerja ?? '' }}</td></tr>
        <tr><td style="width: 65%;">PRESTASI (ACHIEVEMENT)</td><td style="width: 2%;"></td><td style="width: 25%;"></td></tr>
        <tr><td colspan="3" style="border-bottom: 1px dotted black;">&nbsp;&nbsp;{{ $wisuda->Prestasi ?? '' }}</td></tr>
        <tr><td style="width: 65%;">TRAINING</td><td style="width: 2%;"></td><td style="width: 25%;"></td></tr>
        <tr><td colspan="3" style="border-bottom: 1px dotted black;">&nbsp;&nbsp;{{ $wisuda->Training ?? '' }}</td></tr>
    </table>

    <table cellpadding="2" cellspacing="0" style="width: 100%;" class="form_body">
        <tr>
            <td style="padding-left: 0;" colspan="3"><h4>KONTAK</h4></td>
        </tr>
        <tr>
            <td style="padding-left: 20px; width: 15%;">EMAIL</td>
            <td style="width: 2%;">:</td>
            <td style="width: 20%;">{{ $mhs->Email ?? '' }}</td>
        </tr>
        <tr>
            <td style="padding-left: 20px;">HP</td>
            <td style="width: 2%;">:</td>
            <td style="width: 35%;">{{ $mhs->HP ?? '' }}</td>
        </tr>
    </table>

    <div class="footer">
        @php
            $wilayah = isset($identitas->KotaPT) ? get_wilayah($identitas->KotaPT) : null;
        @endphp
        <table style="width:100%">
            <tbody>
                <tr>
                    <td style="width:25%">&nbsp;</td>
                    <td style="width:15%">&nbsp;</td>
                    <td style="width:35%">&nbsp;</td>
                    <td style="text-align:center; width:25%">{{ substr($wilayah->Kota ?? '', 5, 8) }}, {{ tgl($d, 2) }}</td>
                </tr>
                <tr><td align="center" colspan="4" style="height:80px;"></td></tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td style="text-align:center;">(__________________)</td>
                </tr>
            </tbody>
        </table>
        <p><small>Print Date {{ date('d/m/Y') }}</small></p>
    </div>
</body>
</html>